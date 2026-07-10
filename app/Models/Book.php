<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'title',
        'author',
        'year',
    ];

    // TAMBAHKAN KODE DI BAWAH INI
    public function borrowings()
    {
        // Ini adalah "kabel" penghubung ke tabel borrowings
        return $this->hasMany(Borrowing::class, 'book_id');
    }
}
