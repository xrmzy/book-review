<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rating;
use App\Models\Book;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bookIds = Book::pluck('id')->toArray();
        $batchSize = 1000;
        $total = 500000;
        for ($i = 0; $i < $total; $i += $batchSize) {
            $ratings = [];
            for ($j = 0; $j < $batchSize && ($i + $j) < $total; $j++) {
                $ratings[] = [
                    'book_id' => $bookIds[array_rand($bookIds)],
                    'rating' => fake()->numberBetween(1, 10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Rating::insert($ratings);
        }
    }
}
