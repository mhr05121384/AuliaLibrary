@extends('layouts.app')

@section('content')
    <h2>Books in {{ $category->name }}</h2>
    <ul>
        @foreach($category->books as $book)
            <li>
                {{ $book->title }} ({{ $book->stock }} available)
                <form method="POST" action="{{ route('student.borrow', $book) }}">
                    @csrf
                    <button type="submit">Borrow</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
