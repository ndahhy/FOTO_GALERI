<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Album;
use App\Models\LikeFoto;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        
        $totalFotos = Foto::where('UserID', $user->UserID)->count();
        $totalAlbums = Album::where('UserID', $user->UserID)->count();
        $totalLikes = LikeFoto::whereHas('foto', function($query) use ($user) {
            $query->where('UserID', $user->UserID);
        })->count();
        
        
        $fotos = Foto::with(['user', 'likeFotos', 'komentarFotos'])
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        
        return view('dashboard', compact('totalFotos', 'totalAlbums', 'totalLikes', 'fotos'));
    }
}
