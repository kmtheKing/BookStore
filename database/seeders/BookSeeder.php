<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seller = \App\Models\User::where('email', 'seller@example.com')->first();
        if (! $seller) {
            return;
        }

        $categories = \App\Models\Category::all();
        if ($categories->isEmpty()) {
            return;
        }

        $books = [
            [
                'title' => 'The Laravel Way',
                'author' => 'Jane Developer',
                'description' => 'A practical guide to building applications with Laravel.',
                'price' => 29.99,
                'stock_quantity' => 12,
            ],
            [
                'title' => 'PHP for Everyone',
                'author' => 'John Coder',
                'description' => 'Beginner to advanced topics in PHP programming.',
                'price' => 24.50,
                'stock_quantity' => 8,
            ],
            [
                'title' => 'Science Facts',
                'author' => 'Dr. Know',
                'description' => 'Interesting science facts and discoveries.',
                'price' => 15.00,
                'stock_quantity' => 20,
            ],
        ];

        foreach ($books as $i => $data) {
            $data['user_id'] = $seller->id;
            $data['category_id'] = $categories->get($i % $categories->count())->id;

            if (! isset($data['description']) || $data['description'] === null) {
                $data['description'] = '';
            }

            // assign sample cover paths (expect files to be in storage/app/public/covers/)
            $sampleFiles = [
                'covers/sample-laravel.jpg',
                'covers/sample-php.jpg',
                'covers/sample-science.jpg',
            ];

            $data['cover_image'] = $sampleFiles[$i % count($sampleFiles)];

            \App\Models\Book::create($data);
        }
    }
}
