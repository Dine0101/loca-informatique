<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PaymentAndPhotoTest extends TestCase
{
    use RefreshDatabase;

    private function rental(User $u): Rental
    {
        $c = Category::create(['name' => 'X', 'slug' => 'x']);
        $e = Equipment::create(['category_id' => $c->id, 'name' => 'PC', 'price_per_day' => 10, 'stock' => 3]);
        return Rental::create(['user_id' => $u->id, 'equipment_id' => $e->id, 'start_date' => now()->addDay(), 'end_date' => now()->addDays(2), 'quantity' => 1, 'total_price' => 20]);
    }

    private function card(string $n = '4242424242424242'): array
    {
        return ['method' => 'card_demo', 'card_number' => $n, 'expiry' => now()->addYear()->format('m/y'), 'cvc' => '123'];
    }

    public function test_carte_demo_valide_confirme_la_location_sans_stocker_le_numero(): void
    {
        $u = User::factory()->create(); $r = $this->rental($u); Sanctum::actingAs($u);
        $this->postJson("/api/rentals/{$r->id}/pay", $this->card())
            ->assertCreated()->assertJsonPath('status', 'paid')->assertJsonPath('card_last4', '4242');
        $this->assertSame('confirmed', $r->fresh()->status);
        $this->assertStringNotContainsString('4242424242424242', json_encode(\DB::table('payments')->get()));
    }

    public function test_carte_invalide_ou_expiree_refusee(): void
    {
        $u = User::factory()->create(); $r = $this->rental($u); Sanctum::actingAs($u);
        $this->postJson("/api/rentals/{$r->id}/pay", $this->card('4242424242424241'))->assertStatus(422);
        $this->postJson("/api/rentals/{$r->id}/pay", ['expiry' => '01/20'] + $this->card())->assertStatus(422);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_virement_reste_en_attente_puis_admin_valide(): void
    {
        $u = User::factory()->create(); $r = $this->rental($u); Sanctum::actingAs($u);
        $p = $this->postJson("/api/rentals/{$r->id}/pay", ['method' => 'transfer'])->assertCreated()
            ->assertJsonPath('status', 'pending')->assertJsonPath('reference', 'LOC-' . str_pad((string) $r->id, 6, '0', STR_PAD_LEFT))->json();
        $this->assertSame('pending', $r->fresh()->status);

        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $this->patchJson("/api/admin/payments/{$p['id']}/paid")->assertOk();
        $this->assertSame('confirmed', $r->fresh()->status);
    }

    public function test_paiement_dune_location_dautrui_et_double_paiement_refuses(): void
    {
        $owner = User::factory()->create(); $r = $this->rental($owner);
        Sanctum::actingAs(User::factory()->create());
        $this->postJson("/api/rentals/{$r->id}/pay", ['method' => 'transfer'])->assertForbidden();
        Sanctum::actingAs($owner);
        $this->postJson("/api/rentals/{$r->id}/pay", $this->card())->assertCreated();
        $this->postJson("/api/rentals/{$r->id}/pay", $this->card())->assertStatus(422);
    }

    public function test_admin_televerse_une_photo(): void
    {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $c = Category::create(['name' => 'T', 'slug' => 't']);
        $res = $this->post('/api/admin/equipment', [
            'category_id' => $c->id, 'name' => 'Photo', 'price_per_day' => 5, 'stock' => 1,
            'photo' => UploadedFile::fake()->image('p.jpg', 600, 400),
        ], ['Accept' => 'application/json'])->assertCreated();
        Storage::disk('public')->assertExists($res->json('image'));
        $this->assertNotNull($res->json('image_url'));
    }

    public function test_fichier_non_image_refuse(): void
    {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $c = Category::create(['name' => 'T', 'slug' => 't']);
        $this->post('/api/admin/equipment', [
            'category_id' => $c->id, 'name' => 'X', 'price_per_day' => 5, 'stock' => 1,
            'photo' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors('photo');
    }
}
