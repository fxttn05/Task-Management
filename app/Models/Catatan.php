<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Catatan extends Model
{
    use HasFactory;

    protected $table = 'catatans';

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'isi_catatan',
        'file'
    ];

    // Catatan milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
