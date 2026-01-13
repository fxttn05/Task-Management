<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'mata_kuliah_id',
        'judul',
        'status',
        'deadline',
        'file'
    ];

    // Tugas milik 1 Mata Kuliah
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }
}
