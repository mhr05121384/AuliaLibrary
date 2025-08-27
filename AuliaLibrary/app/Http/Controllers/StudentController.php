<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $categories = Category::with('books')->get();
        return view('student.dashboard', compact('categories'));
    }

    public function books(Category $category)
    {
        return view('student.books', ['category' => $category]);
    }

    public function borrow(Book $book)
    {
        if ($book->stock > 0) {
            Borrowing::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'borrowed_at' => now(),
                'due_at' => now()->addDays(7),
            ]);

            $book->decrement('stock');
        }

        return back();
    }

    public function history()
    {
        $borrowings = auth()->user()->borrowings()->with('book')->get();
        return view('student.history', compact('borrowings'));
    }
}
