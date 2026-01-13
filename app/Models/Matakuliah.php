<?php

namespace App\Models;

use App\Models\User;
use App\Models\Tugas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Matakuliah extends Model
{
    use HasFactory;

    protected $table = 'matakuliahs';

    protected $fillable = [
        'user_id',
        'nama_mata_kuliah',
        'nama_dosen',
        'semester'
    ];

    // Mata kuliah milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1 Mata Kuliah punya banyak Tugas
    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }
}
