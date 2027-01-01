
@extends('layouts.app')

@section('title', 'Add Book | BookShelf')

@section('content')
    <div class="card">
        <h1>Add a Book</h1>
        <p class="muted">Add a new book to your personal collection.</p>

        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <label>Book Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
            @error('title') <p class="error">{{ $message }}</p> @enderror

            <label>Author</label>
            <input type="text" name="author" value="{{ old('author') }}" required>
            @error('author') <p class="error">{{ $message }}</p> @enderror

            <label>Publication Year</label>
            <input type="number" name="publication_year" value="{{ old('publication_year') }}">
            @error('publication_year') <p class="error">{{ $message }}</p> @enderror

            <label>Category</label>
            <select name="category_id">
                <option value="">Uncategorised</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label>Reading Status</label>
            <select name="reading_status" required>
                <option value="want_to_read">Want to Read</option>
                <option value="currently_reading">Currently Reading</option>
                <option value="completed">Completed</option>
            </select>

            <label>Notes</label>
            <textarea name="notes" rows="4">{{ old('notes') }}</textarea>

            <button type="submit" class="btn">Save Book</button>
            <a href="{{ route('books.index') }}" class="btn btn-danger">Cancel</a>
        </form>
    </div>
@endsection
