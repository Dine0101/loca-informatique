<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_inscription_puis_connexion(): void
    {
        $d = ['name' => 'Jean', 'email' => 'jean@test.fr', 'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1'];
        $this->postJson('/api/register', $d)->assertOk()->assertJsonStructure(['token', 'user']);
        $this->postJson('/api/login', ['email' => 'jean@test.fr', 'password' => 'motdepasse1'])->assertOk()->assertJsonStructure(['token']);
        $this->postJson('/api/login', ['email' => 'jean@test.fr', 'password' => 'faux'])->assertStatus(422);
    }

    public function test_client_ne_peut_pas_acceder_a_ladmin(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'client']));
        $this->getJson('/api/admin/equipment')->assertForbidden();
        $this->getJson('/api/admin/rentals')->assertForbidden();
    }

    public function test_admin_cree_modifie_supprime_un_equipement(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $c = Category::create(['name' => 'Tablettes', 'slug' => 'tablettes']);
        $p = ['category_id' => $c->id, 'name' => 'iPad', 'price_per_day' => 12.5, 'stock' => 4, 'is_popular' => true];

        $id = $this->postJson('/api/admin/equipment', $p)->assertCreated()->json('id');
        $this->putJson("/api/admin/equipment/$id", ['name' => 'iPad Pro'] + $p)->assertOk()->assertJsonPath('name', 'iPad Pro');
        $this->deleteJson("/api/admin/equipment/$id")->assertNoContent();
        $this->assertDatabaseMissing('equipment', ['id' => $id]);
    }

    public function test_admin_valide_une_location(): void
    {
        $c = Category::create(['name' => 'X', 'slug' => 'x']);
        $e = Equipment::create(['category_id' => $c->id, 'name' => 'PC', 'price_per_day' => 10, 'stock' => 1]);
        $r = Rental::create(['user_id' => User::factory()->create()->id, 'equipment_id' => $e->id, 'start_date' => now()->addDay(), 'end_date' => now()->addDays(2), 'quantity' => 1, 'total_price' => 20]);

        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $this->patchJson("/api/admin/rentals/{$r->id}", ['status' => 'confirmed'])->assertOk()->assertJsonPath('status', 'confirmed');
        $this->patchJson("/api/admin/rentals/{$r->id}", ['status' => 'nimporte'])->assertStatus(422);
        $this->getJson('/api/admin/rentals?status=confirmed')->assertOk()->assertJsonCount(1, 'data');
    }
}
