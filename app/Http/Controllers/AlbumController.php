<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
 
    public function index()
    {
        $albums = Album::with(['user', 'fotos'])
                      ->where('UserID', auth()->id())
                      ->latest('TanggalDibuat')
                      ->paginate(12);
        
        return view('albums.index', compact('albums'));
    }

 
    public function create()
    {
        return view('albums.create');
    }

 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'nullable|string'
        ], [
            'NamaAlbum.required' => 'Nama album harus diisi'
        ]);

        Album::create([
            'NamaAlbum' => $validated['NamaAlbum'],
            'Deskripsi' => $validated['Deskripsi'],
            'UserID' => auth()->id(),
            'TanggalDibuat' => now()
        ]);

        return redirect()->route('dashboard')->with('success', 'Album berhasil dibuat!');
    }


    public function show(string $id)
    {
        $album = Album::with(['user', 'fotos.likeFotos', 'fotos.komentarFotos'])
                     ->findOrFail($id);
        
        if ($album->UserID != auth()->id()) {
            return redirect()->route('albums.index')->with('error', 'Anda tidak memiliki akses ke album ini');
        }
        
        return view('albums.show', compact('album'));
    }

    
    public function edit(string $id)
    {
        
    }

    public function update(Request $request, string $id)
    {
        
    }

    public function destroy(string $id)
    {
       
    }
}
