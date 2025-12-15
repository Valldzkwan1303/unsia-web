<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TapingRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mata_kuliah',
        'tanggal',
        'sesi',
        'keterangan',
        'status',
        'semester',
        'tahun_akademik',
        'judul_video',
        'link_video',
        'editor',
        'progress',
        'views'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}