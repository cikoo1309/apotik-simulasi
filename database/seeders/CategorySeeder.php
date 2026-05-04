<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Antibiotic'],
            ['name' => 'Antifungal'],
            ['name' => 'Antiviral'],
            ['name' => 'Antiseptic'],
            ['name' => 'Pain Relief'],
            ['name' => 'Cold & Flu'],
            ['name' => 'Cough Syrup'],
            ['name' => 'Digestive'],
            ['name' => 'Vitamins'],
            ['name' => 'Supplements'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
