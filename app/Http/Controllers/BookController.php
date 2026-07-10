<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book; // Memastikan model Book terhubung

class ApiBookController extends Controller
{
    // 1. Menampilkan semua buku dalam bentuk JSON untuk React SPA
    public function index()
    {
        // Mengambil semua data dari tabel books di MySQL
        $books = Book::all();

        // Mengembalikan data berformat JSON langsung ke React
        return response()->json($books);
    }

    // 2. Menyimpan data buku baru (Fitur Create untuk bab berikutnya)
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|numeric',
        ]);

        $book = Book::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully',
            'data' => $book
        ], 201);
    }

    // 3. Menampilkan detail satu buku (Fitur Edit untuk bab berikutnya)
    public function show($id)
    {
        $book = Book::findOrFail($id);
        return response()->json($book);
    }

    // 4. Mengupdate data buku (Fitur Update untuk bab berikutnya)
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|numeric',
        ]);

        $book = Book::findOrFail($id);
        $book->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully',
            'data' => $book
        ]);
    }

    // 5. Menghapus buku (Fitur Delete untuk bab berikutnya)
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully'
        ]);
    }
}
