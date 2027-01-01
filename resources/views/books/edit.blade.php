
@extends('layouts.app')

@section('title', 'Edit Book | BookShelf')

@section('content')
<div class="card">
    <h1>Edit Book</h1>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Book Title</label>
        <input name="title" value="{{ old('title', $book->title) }}" required>
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label>Author</label>
        <input name="author" value="{{ old('author', $book->author) }}" required>
        @error('author') <p class="error">{{ $message }}</p> @enderror

        <label>Publication Year</label>
        <input type="number" name="publication_year"
               value="{{ old('publication_year', $book->publication_year) }}">

        <label>Category</label>
        <select name="category_id">
            <option value="">Uncategorised</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $book->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Reading Status</label>
        <select name="reading_status">
            @foreach(['want_to_read' => 'Want to Read', 'currently_reading' => 'Currently Reading', 'completed' => 'Completed'] as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('reading_status', $book->reading_status) == $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <label>Notes</label>
        <textarea name="notes" rows="4">{{ old('notes', $book->notes) }}</textarea>

        <button class="btn" type="submit">Update Book</button>
        <a href="{{ route('books.index') }}" class="btn btn-danger">Cancel</a>
    </form>
</div>
@endsection
