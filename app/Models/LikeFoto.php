<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LikeFoto extends Model
{
    protected $primaryKey = 'LikeID';

    protected $fillable = [
        'FotoID',
        'UserID',
        'TanggalLike',
    ];

    protected $casts = [
        'TanggalLike' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'FotoID');
    }
}
