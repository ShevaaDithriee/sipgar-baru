<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    protected $table = 'tour_guides';

    protected $fillable = [
        'wisatawan_id',
        'nama_guide',
        'bahasa',
        'kontak',
        'harga',
        'pengalaman',
        'gambar',
        'deskripsi',
    ];
}