@extends('layouts.app')

@section('content')
    <h2>Borrowing History</h2>
    <ul>
        @foreach($borrowings as $borrowing)
            <li>
                {{ $borrowing->book->title }} |
                Borrowed: {{ $borrowing->borrowed_at }} |
                Due: {{ $borrowing->due_at }} |
                Returned: {{ $borrowing->returned_at ?? 'Not yet' }}
            </li>
        @endforeach
    </ul>
@endsection
