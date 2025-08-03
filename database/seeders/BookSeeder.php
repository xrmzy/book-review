<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authorIds = Author::pluck('id')->toArray();
        $categoryIds = Category::pluck('id')->toArray();
        $batchSize = 1000;
        $total = 100000;
        for ($i = 0; $i < $total; $i += $batchSize) {
            $books = [];
            for ($j = 0; $j < $batchSize && ($i + $j) < $total; $j++) {
                $books[] = [
                    'title' => fake()->sentence(3),
                    'author_id' => $authorIds[array_rand($authorIds)],
                    'category_id' => $categoryIds[array_rand($categoryIds)],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Book::insert($books);
        }
    }
}
