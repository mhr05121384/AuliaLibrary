@extends('layouts.app')

@section('content')
    <h2>Available Books by Category</h2>
    @foreach($categories as $category)
        <h3>{{ $category->name }}</h3>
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
    @endforeach
@endsection
