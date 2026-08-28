<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $branch = Branch::create(['name' => 'La Buena Mesa - Centro', 'address' => 'Centro de la ciudad']);

        $categories = collect([
            ['name' => 'Entradas', 'slug' => 'entradas', 'description' => 'Opciones para iniciar.'],
            ['name' => 'Platos fuertes', 'slug' => 'platos-fuertes', 'description' => 'Especialidades de cocina fusión.'],
            ['name' => 'Postres', 'slug' => 'postres', 'description' => 'El cierre dulce de la experiencia.'],
            ['name' => 'Bebidas', 'slug' => 'bebidas', 'description' => 'Bebidas frías y calientes.'],
        ])->mapWithKeys(fn (array $category) => [$category['slug'] => Category::create($category)]);

        MenuItem::insert([
            ['category_id' => $categories['entradas']->id, 'branch_id' => $branch->id, 'name' => 'Ceviche fusión', 'slug' => 'ceviche-fusion', 'description' => 'Pescado fresco, cítricos, mango y leche de tigre.', 'price' => 12.50, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => $categories['platos-fuertes']->id, 'branch_id' => $branch->id, 'name' => 'Salmón en costra de ajonjolí', 'slug' => 'salmon-costra-ajonjoli', 'description' => 'Salmón, vegetales salteados y reducción de soya.', 'price' => 24.90, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => $categories['postres']->id, 'branch_id' => $branch->id, 'name' => 'Volcán de chocolate', 'slug' => 'volcan-chocolate', 'description' => 'Bizcocho tibio con centro líquido y helado de vainilla.', 'price' => 8.75, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
