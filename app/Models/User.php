<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Catatan;
use App\Models\Matakuliah;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'npm',
        'program_studi',
        'semester',
        'is_admin'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 1 User punya banyak Mata Kuliah
    public function mataKuliah()
    {
        return $this->hasMany(Matakuliah::class);
    }

    // 1 User punya banyak Catatan
    public function catatan()
    {
        return $this->hasMany(Catatan::class);
    }
}
