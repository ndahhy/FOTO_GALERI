<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $primaryKey = 'FotoID';

    protected $fillable = [
        'JudulFoto',
        'DeskripsiFoto',
        'TanggalUnggah',
        'LokasiFile',
        'AlbumID',
        'UserID',
    ];

    protected $casts = [
        'TanggalUnggah' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function album()
    {
        return $this->belongsTo(Album::class, 'AlbumID', 'AlbumID');
    }

    public function komentarFotos()
    {
        return $this->hasMany(KomentarFoto::class, 'FotoID', 'FotoID');
    }

    public function likeFotos()
    {
        return $this->hasMany(LikeFoto::class, 'FotoID', 'FotoID');
    }
}
