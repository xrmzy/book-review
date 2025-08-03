@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Top 10 Most Famous Author</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Author</th>
                <th>Jumlah Voter (rating > 5)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($authors as $author)
                <tr>
                    <td>{{ $author->name }}</td>
                    <td>{{ $author->voter_count }}</td>
                </tr>
            @empty
                <tr><td colspan="2">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 