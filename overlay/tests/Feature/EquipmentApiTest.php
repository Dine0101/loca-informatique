<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentApiTest extends TestCase
{
    use RefreshDatabase;

    private function make(string $name, float $price, bool $popular = false, ?Category $cat = null): Equipment
    {
        $cat ??= Category::firstOrCreate(['slug' => 'ordinateurs'], ['name' => 'Ordinateurs']);
        return Equipment::create(['category_id' => $cat->id, 'name' => $name, 'price_per_day' => $price, 'stock' => 3, 'is_popular' => $popular]);
    }

    public function test_liste_et_filtre_par_nom(): void
    {
        $this->make('Portable Dell', 20);
        $this->make('Écran 27', 10);
        $this->getJson('/api/equipment?q=Dell')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Portable Dell');
    }

    public function test_filtre_budget_et_populaires(): void
    {
        $this->make('Cher', 50, true);
        $this->make('Pas cher', 5, true);
        $this->make('Non populaire', 5, false);
        $this->getJson('/api/equipment?popular=1&max_price=10')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Pas cher');
    }

    public function test_detail_inclut_la_categorie(): void
    {
        $e = $this->make('Tablette', 9);
        $this->getJson("/api/equipment/{$e->id}")->assertOk()->assertJsonPath('category.slug', 'ordinateurs');
    }
}
