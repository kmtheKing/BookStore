<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Fiction',
            'Non-Fiction',
            'Science',
            'History',
            'Children',
        ];

        foreach ($categories as $name) {
            $slug = \Illuminate\Support\Str::slug($name);
            \App\Models\Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'slug' => $slug]
            );
        }
    }
}
