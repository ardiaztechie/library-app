<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class ApiBorrowerController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Borrower::all()], 200);
    }

    public function store(Request $request)
    {
        $borrower = Borrower::create($request->all());
        return response()->json($borrower, 201);
    }
}
