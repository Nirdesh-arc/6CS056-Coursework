
@extends('layouts.app')

@section('title', 'My Books | BookShelf')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h1>My Books</h1>
            <p class="muted">Manage your personal reading collection.</p>
        </div>
        <a href="{{ route('books.create') }}" class="btn">+ Add Book</a>
    </div>

    @forelse($books as $book)
        <div class="card">
            <h2>{{ $book->title }}</h2>
            <p>Author: {{ $book->author }}</p>
            <p>Category: {{ $book->category?->name ?? 'Uncategorised' }}</p>
            <p>Status: {{ str_replace('_', ' ', ucfirst($book->reading_status)) }}</p>

            <a href="{{ route('books.show', $book) }}" class="btn">View</a>
            <a href="{{ route('books.edit', $book) }}" class="btn">Edit</a>

            <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('Delete this book?')">
                    Delete
                </button>
            </form>
        </div>
    @empty
        <div class="card">
            <h2>Your collection is empty.</h2>
            <p class="muted">Start building your personal library by adding your first book.</p>
            <a href="{{ route('books.create') }}" class="btn">Add Your First Book</a>
        </div>
    @endforelse
@endsection
