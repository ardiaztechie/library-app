<?php

namespace Tests\Feature;

use App\Models\Borrower;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowerFeatureTest extends TestCase
{
    // BARIS INI WAJIB ADA AGAR TABEL DIBUAT OTOMATIS SAAT TEST
    use RefreshDatabase;

    public function test_index_borrower()
    {
        $response = $this->get('/api/borrowers');
        $response->assertStatus(200);
    }

    public function test_store_borrower()
    {
        $borrowerData = [
            'name' => 'Budi Robot',
            'email' => 'budi@test.com',
            'phone' => '08999999'
        ];

        $response = $this->post('/api/borrowers', $borrowerData);
        $response->assertStatus(201);

        $this->assertDatabaseHas('borrowers', $borrowerData);
    }
}
