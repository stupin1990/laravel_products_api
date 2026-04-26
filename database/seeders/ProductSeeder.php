<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            if (Category::count() > 0) {
                Product::factory(20)->create([
                    'category_id' => fn () => Category::inRandomOrder()->first()->id,
                ]);
            } else {
                Product::factory(20)->create();
            }
        }
        catch (\Exception) {
            
        }
    }
}
