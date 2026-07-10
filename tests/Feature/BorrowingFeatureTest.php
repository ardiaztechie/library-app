<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrower;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_borrowing()
    {
        // 1. Buat data dummy untuk Buku dan Peminjam
        $book = Book::create([
            'title' => 'Laravel Mastery',
            'author' => 'Prawito Hudoro',
            'year' => 2024,
            'stock' => 10
        ]);

        $borrower = Borrower::create([
            'name' => 'Budi Robot',
            'email' => 'budi@test.com',
            'phone' => '08999999'
        ]);

        // 2. Data yang akan dikirim ke API
        $borrowingData = [
            'book_id' => $book->id,
            'borrower_id' => $borrower->id,
            'borrow_date' => '2026-05-04',
        ];

        // 3. JALANKAN REQUEST (Kirim data ke API)
        $response = $this->post('/api/borrowings', $borrowingData);

        // 4. ASSERTION (Bagian terpenting agar tidak "Risky")
        $response->assertStatus(201); // Memastikan statusnya 201 Created
        $this->assertDatabaseHas('borrowings', $borrowingData); // Memastikan data masuk ke database
    }
}
