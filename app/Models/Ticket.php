<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // Biar kita bisa isi semua kolom tanpa ribet
    protected $guarded = ['id'];

    // Relasi: Tiket ini milik siapa? (User pelapor)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: Siapa teknisi yang ngerjain?
    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }
}