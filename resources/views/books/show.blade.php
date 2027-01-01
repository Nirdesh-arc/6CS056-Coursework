@extends('layouts.app')

@section('title', 'Book Details | BookShelf')

@section('content')
<div class="card">
    <h1>{{ $book->title }}</h1>

    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Publication Year:</strong> {{ $book->publication_year ?? 'Unknown' }}</p>
    <p><strong>Category:</strong> {{ $book->category?->name ?? 'Uncategorised' }}</p>
    <p><strong>Reading Status:</strong> {{ str_replace('_', ' ', ucfirst($book->reading_status)) }}</p>

    <h3>Notes</h3>
    <p>{{ $book->notes ?: 'No notes added.' }}</p>

    <a href="{{ route('books.edit', $book) }}" class="btn">Edit Book</a>
    <a href="{{ route('books.index') }}" class="btn btn-danger">Back</a>
</div>
@endsection
