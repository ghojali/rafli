<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Tambahkan ini supaya bisa simpan nama & kategori
    protected $fillable = ['nama', 'kategori'];
}
