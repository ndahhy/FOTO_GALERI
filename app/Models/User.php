<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    
    use HasFactory, Notifiable;

    protected $primaryKey = 'UserID';

    
    protected $fillable = [
        'Username',
        'Password',
        'Email',
        'NamaLengkap',
        'Alamat',
        'role',
    ];

    
    protected $hidden = [
        'Password',
        'remember_token',
    ];

    
    public function getAuthPassword()
    {
        return $this->Password;
    }

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    
    public function albums()
    {
        return $this->hasMany(Album::class, 'UserID', 'UserID');
    }

   
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'UserID', 'UserID');
    }

    public function komentarFotos()
    {
        return $this->hasMany(KomentarFoto::class, 'UserID', 'UserID');
    }

    
    public function likeFotos()
    {
        return $this->hasMany(LikeFoto::class, 'UserID', 'UserID');
    }
}
