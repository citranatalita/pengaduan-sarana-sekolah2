<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasi'; // nama tabel

    protected $fillable = [
        'title',
        'desc',
        'photo',
        'kategori_id',
        'user_id',
        'status'
    ];

        // Relasi ke user
        public function user(){
            return $this->belongsTo(User::class);
        }

        public function responses(){
        return $this->hasMany(Response::class);
    }

}
