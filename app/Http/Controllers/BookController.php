<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * @OA\Get(
     *     path="/books",
     *     summary="List buku dengan filter dan search",
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Jumlah data per halaman",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Cari berdasarkan judul buku atau nama author",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil ambil data buku"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');

        $ratingSub = DB::table('ratings')
            ->select('book_id', DB::raw('AVG(rating) as avg_rating'), DB::raw('COUNT(id) as voter_count'))
            ->groupBy('book_id');

        $query = DB::table('books')
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->leftJoinSub($ratingSub, 'rating_stats', function($join) {
                $join->on('books.id', '=', 'rating_stats.book_id');
            })
            ->select(
                'books.id',
                'books.title',
                'authors.name as author_name',
                'rating_stats.avg_rating',
                'rating_stats.voter_count'
            );

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('books.title', 'like', "%$search%")
                  ->orWhere('authors.name', 'like', "%$search%" );
            });
        }

        \Log::info('BOOKS QUERY', [$query->toSql(), $query->getBindings()]);

        $books = $query->orderByDesc('avg_rating')
            ->orderBy('books.title')
            ->paginate($perPage)
            ->withQueryString();

        return view('books.index', compact('books'));
    }
}
