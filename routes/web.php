<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Import semua Model yang dibutuhkan
use App\Models\User;
use App\Models\Book;
use App\Models\Borrower;
use App\Models\Borrowing;

// Import Controller
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\BorrowingController;

// 1. Route Dasar & Latihan Awal
Route::get('/', function () {
    return view('welcome');
});

Route::get('/greeting', function () {
    return 'Hello World';
});

Route::get('/book/{id}', function (string $id) {
    return 'Book Id: ' . $id;
});

Route::get('/book-title/{title?}', function (?string $title = 'Bumi Manusia') {
    return 'Book title: ' . $title;
});

Route::get('/book-profile', function () {
    return 'Book Profile Page';
})->name('book-profile');

// 2. Route Group Admin
Route::prefix('admin')->group(function () {
    Route::get('/books', function () {
        return 'Semua buku dari halaman admin';
    });
    Route::get('/authors', function () {
        return 'Semua author dari halaman admin';
    });
});

// 3. Route CRUD Books (Menggunakan Controller)
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
Route::post('/books', [BookController::class, 'store'])->name('books.store');
Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

// 4. Route Resource
Route::resource('borrowers', BorrowerController::class);
Route::resource('borrowings', BorrowingController::class);

// 5. Relasi One to One (Langkah 14)
Route::get('/user-profile/{user_id}', function (string $id) {
    $user = User::find($id);
    if (!$user) return "User tidak ditemukan";

    echo "Nama: " . $user->name;
    echo "<br>";
    echo "Alamat: " . ($user->profile->address ?? 'Alamat tidak diisi');
});

// 6. Relasi One to Many - PERULANGAN (Langkah 16)
Route::get('/borrowing', function () {
    $borrowing = Borrowing::all();

    if ($borrowing->isEmpty()) return "Belum ada data peminjaman.";

    foreach ($borrowing as $key => $value) {
        // Menggunakan optional chaining atau null coalescing untuk menghindari error property on null
        $bookTitle = $value->book->title ?? 'Buku dihapus';
        $userName = $value->user->name ?? 'User dihapus';

        echo "Book: " . $bookTitle . ' | User: ' . $userName;
        echo "<br>";
    }
});

// --- LANGKAH 17 DARI MODUL ---
Route::get('/borrower/{user_id}', function (string $id) {
    $borrower = User::find($id);

    if (!$borrower) return "User dengan ID $id tidak ditemukan.";

    echo "Nama Peminjam: " . $borrower->name;
    echo "<br>";

    // Cek apakah user punya data borrowings
    if ($borrower->borrowings && $borrower->borrowings->count() > 0) {
        foreach ($borrower->borrowings as $key => $value) {
            echo "Book: " . ($value->book->title ?? 'Judul tidak ditemukan');
            echo "<br>";
        }
    } else {
        echo "User ini belum meminjam buku apapun.";
    }
});

// --- LANGKAH 8 DARI MODUL (RELASI BALIKAN) ---
// Perbaikan untuk error di Screenshot 2026-05-04 142548.png
Route::get('/book-borrow/{book_id}', function (string $id) {
    $book = Book::find($id);

    if (!$book) return "Buku dengan ID $id tidak ditemukan.";

    echo "Book: " . $book->title;
    echo "<br>";

    // Proteksi: pastikan $book->borrowings tidak null sebelum di-foreach
    if ($book->borrowings && $book->borrowings->count() > 0) {
        foreach ($book->borrowings as $key => $value) {
            echo "Borrower: " . ($value->user->name ?? 'Nama tidak ditemukan');
            echo "<br>";
        }
    } else {
        echo "Buku ini belum ada yang meminjam.";
    }
});
