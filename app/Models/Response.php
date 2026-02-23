<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    use HasFactory;

    protected $fillable = ['aspirasi_id', 'user_id', 'pesan'];

    // Relasi ke user
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke aspirasi
    public function aspirasi() {
        return $this->belongsTo(Aspirasi::class);
    }
}
