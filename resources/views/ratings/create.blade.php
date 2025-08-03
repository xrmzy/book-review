@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Input Rating Buku</h1>
    <form method="POST" action="{{ route('ratings.store') }}">
        @csrf
        <div class="mb-3">
            <label for="author_id" class="form-label">Author</label>
            <select name="author_id" id="author_id" class="form-select" required>
                <option value="">Pilih Author</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="book_id" class="form-label">Buku</label>
            <select name="book_id" id="book_id" class="form-select" required>
                <option value="">Pilih Buku</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" data-author="{{ $book->author_id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>{{ $book->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <select name="rating" id="rating" class="form-select" required>
                <option value="">Pilih Rating</option>
                @foreach($rating_options as $rate)
                    <option value="{{ $rate }}" {{ old('rating') == $rate ? 'selected' : '' }}>{{ $rate }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
<script>
// Filter buku sesuai author
const authorSelect = document.getElementById('author_id');
const bookSelect = document.getElementById('book_id');
const allBookOptions = Array.from(bookSelect.options);

authorSelect.addEventListener('change', function() {
    const authorId = this.value;
    bookSelect.innerHTML = '';
    bookSelect.appendChild(allBookOptions[0]); // option 'Pilih Buku'
    allBookOptions.forEach(opt => {
        if (opt.value && opt.dataset.author === authorId) {
            bookSelect.appendChild(opt.cloneNode(true));
        }
    });
});
</script>
@endsection 