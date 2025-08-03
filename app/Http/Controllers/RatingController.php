<?php

/**
 * @OA\Info(
 *     title="Book Review API",
 *     version="1.0",
 *     description="API untuk Book Review Assessment"
 * )
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    public function create(Request $request)
    {
        $authors = DB::table('authors')->select('id', 'name')->get();
        $books = DB::table('books')->select('id', 'title', 'author_id')->get();
        $rating_options = range(1, 10);
        return view('ratings.create', compact('authors', 'books', 'rating_options'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'author_id' => 'required|exists:authors,id',
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:10',
        ]);
        // Pastikan buku memang milik author yang dipilih
        $book = DB::table('books')->where('id', $request->book_id)->where('author_id', $request->author_id)->first();
        if (!$book) {
            return back()->withErrors(['book_id' => 'Buku tidak valid untuk author terpilih'])->withInput();
        }
        DB::table('ratings')->insert([
            'book_id' => $request->book_id,
            'rating' => $request->rating,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('books.index');
    }
}
