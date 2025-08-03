@extends('layouts.app')

@section('content')
<div class="container">
    <h1>List Buku</h1>
    <form method="GET" action="{{ route('books.index') }}" class="mb-3 d-flex gap-2">
        <select name="per_page" class="form-select w-auto">
            @foreach([10,20,30,40,50,60,70,80,90,100] as $size)
                <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
        </select>
        <input type="text" name="search" class="form-control w-auto" placeholder="Cari judul/author" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Author</th>
                <th>Rata-rata Rating</th>
                <th>Jumlah Voter</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author_name }}</td>
                    <td>{{ number_format($book->avg_rating, 2) }}</td>
                    <td>{{ $book->voter_count }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection 