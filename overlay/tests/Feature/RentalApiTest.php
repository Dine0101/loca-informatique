<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RentalApiTest extends TestCase
{
    use RefreshDatabase;

    private function equipment(int $stock = 2): Equipment
    {
        $c = Category::create(['name' => 'Écrans', 'slug' => 'ecrans']);
        return Equipment::create(['category_id' => $c->id, 'name' => 'Écran', 'price_per_day' => 10, 'stock' => $stock]);
    }

    private function payload(Equipment $e, int $qty = 1): array
    {
        return ['equipment_id' => $e->id, 'start_date' => now()->addDay()->toDateString(), 'end_date' => now()->addDays(3)->toDateString(), 'quantity' => $qty];
    }

    public function test_reservation_requiert_authentification(): void
    {
        $this->postJson('/api/rentals', $this->payload($this->equipment()))->assertUnauthorized();
    }

    public function test_calcule_le_total(): void
    {
        Sanctum::actingAs(User::factory()->create());
        // 3 jours × 10 € × 2 unités = 60 €
        $this->postJson('/api/rentals', $this->payload($this->equipment(5), 2))
            ->assertCreated()->assertJsonPath('total_price', 60)->assertJsonPath('status', 'pending');
    }

    public function test_refuse_si_stock_insuffisant(): void
    {
        $e = $this->equipment(1);
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/rentals', $this->payload($e))->assertCreated();
        $this->postJson('/api/rentals', $this->payload($e))->assertStatus(422)->assertJsonPath('message', 'Stock insuffisant sur cette période.');
    }

    public function test_refuse_dates_incoherentes(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $p = $this->payload($this->equipment());
        $p['end_date'] = now()->toDateString();
        $this->postJson('/api/rentals', $p)->assertStatus(422)->assertJsonValidationErrors('end_date');
    }

    public function test_mes_locations_ne_montre_que_les_miennes_et_annulation(): void
    {
        $e = $this->equipment(5);
        $me = User::factory()->create();
        $other = User::factory()->create();
        Sanctum::actingAs($other);
        $this->postJson('/api/rentals', $this->payload($e))->assertCreated();
        Sanctum::actingAs($me);
        $id = $this->postJson('/api/rentals', $this->payload($e))->json('id');

        $this->getJson('/api/rentals')->assertOk()->assertJsonCount(1);
        $this->patchJson("/api/rentals/$id/cancel")->assertOk()->assertJsonPath('status', 'cancelled');
        $this->patchJson('/api/rentals/' . Rental::where('user_id', $other->id)->value('id') . '/cancel')->assertForbidden();
    }
}
