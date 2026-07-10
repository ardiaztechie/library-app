<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    // Menentukan nama tabel (Langkah 5 di modul)
    protected $table = 'user_profiles';

    // Menentukan primary key karena kita tidak pakai 'id' standar
    public $primaryKey = 'user_id';

    // Mendaftarkan kolom yang boleh diisi (Fillable)
    protected $fillable = [
        'user_id',
        'phone',
        'address',
    ];

    /**
     * Membuat relasi "BelongsTo" (Milik Siapa?)
     * Ini adalah kebalikan dari relasi di model User
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }
}
