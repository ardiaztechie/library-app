<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::all();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::all();
        $borrowers = Borrower::all();
        return view('borrowings.create', compact('books', 'borrowers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'borrower_id' => 'required',
            'book_id' => 'required',
            'borrow_date' => 'required|date',
        ]);
        Borrowing::create($data);
        return redirect()->route('borrowings.index');
    }
}
