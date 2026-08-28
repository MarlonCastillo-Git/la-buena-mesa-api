<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_menu_items(): void
    {
        MenuItem::factory()->count(2)->create();
        $this->getJson('/api/menu-items')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_it_creates_a_menu_item(): void
    {
        $category = Category::factory()->create();

        $this->postJson('/api/menu-items', ['category_id' => $category->id, 'name' => 'Tacos de autor', 'slug' => 'tacos-de-autor', 'description' => 'Tacos de temporada.', 'price' => 14.50, 'is_available' => true])
            ->assertCreated()->assertJsonPath('data.name', 'Tacos de autor');
        $this->assertDatabaseHas('menu_items', ['slug' => 'tacos-de-autor']);
    }

    public function test_it_shows_updates_and_deletes_a_menu_item(): void
    {
        $item = MenuItem::factory()->create();
        $this->getJson("/api/menu-items/{$item->id}")->assertOk()->assertJsonPath('data.id', $item->id);
        $this->patchJson("/api/menu-items/{$item->id}", ['price' => 19.99])->assertOk()->assertJsonPath('data.price', '19.99');
        $this->deleteJson("/api/menu-items/{$item->id}")->assertNoContent();
        $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);
    }

    public function test_it_filters_by_category_slug(): void
    {
        $category = Category::factory()->create(['slug' => 'bebidas']);
        MenuItem::factory()->count(2)->for($category)->create();
        MenuItem::factory()->create();
        $this->getJson('/api/menu-items/category/bebidas')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_it_validates_input(): void
    {
        $this->postJson('/api/menu-items', [])->assertUnprocessable()->assertJsonValidationErrors(['category_id', 'name', 'slug', 'price']);
    }
}
