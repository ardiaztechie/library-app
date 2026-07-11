<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Http\Resources\BorrowingResource;
use App\Http\Resources\BorrowingCollection;
use Illuminate\Http\Request;

class ApiBorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::all();
        return new BorrowingCollection($borrowings);
    }

    public function store(Request $request)
    {
        $borrowing = new Borrowing();
        $borrowing->book_id = $request->input('book_id');
        $borrowing->user_id = $request->input('user_id');
        $borrowing->save();

        // Kembalikan data aslinya, bukan cuma pesan 'message'
        return response()->json($borrowing, 201);
    }
}
