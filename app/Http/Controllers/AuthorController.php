<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthorController extends Controller
{
    //
    public function top(Request $request)
    {
        $authors = DB::table('authors')
            ->join('books', 'authors.id', '=', 'books.author_id')
            ->join('ratings', function($join) {
                $join->on('books.id', '=', 'ratings.book_id')
                    ->where('ratings.rating', '>', 5);
            })
            ->select(
                'authors.id',
                'authors.name',
                DB::raw('COUNT(ratings.id) as voter_count')
            )
            ->groupBy('authors.id', 'authors.name')
            ->orderByDesc('voter_count')
            ->limit(10)
            ->get();

        return view('authors.top', compact('authors'));
    }
}
