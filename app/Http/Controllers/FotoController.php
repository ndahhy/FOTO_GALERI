<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use App\Models\LikeFoto;
use App\Models\KomentarFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FotoController extends Controller
{
   
    public function index()
    {
        $fotos = Foto::with(['user', 'album', 'likeFotos', 'komentarFotos'])
            ->latest('TanggalUnggah')
            ->paginate(12);

        return view('fotos.index', compact('fotos'));
    }

  
    public function create()
    {
        $albums = Album::where('UserID', auth()->id())->get();
        return view('fotos.create', compact('albums'));
    }

    public function likes($id)
    {
        $foto = Foto::findOrFail($id);
        $likesCount = $foto->likeFotos()->count();
        return response()->json(['likes' => $likesCount]);
    }

    public function comments($id)
    {
        $foto = Foto::findOrFail($id);
        $commentsCount = $foto->komentarFotos()->count();
        return response()->json(['comments' => $commentsCount]);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'JudulFoto' => 'required|string|max:255',
            'DeskripsiFoto' => 'nullable|string',
            'AlbumID' => 'required|exists:albums,AlbumID',
            'LokasiFile' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'JudulFoto.required' => 'Judul foto harus diisi',
            'AlbumID.required' => 'Album harus dipilih',
            'AlbumID.exists' => 'Album tidak ditemukan',
            'LokasiFile.required' => 'File foto harus dipilih',
            'LokasiFile.image' => 'File harus berupa gambar',
            'LokasiFile.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'LokasiFile.max' => 'Ukuran file maksimal 2MB'
        ]);

       
        if ($request->hasFile('LokasiFile')) {
            $file = $request->file('LokasiFile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/fotos'), $filename);

            Foto::create([
                'JudulFoto' => $validated['JudulFoto'],
                'DeskripsiFoto' => $validated['DeskripsiFoto'],
                'LokasiFile' => 'uploads/fotos/' . $filename,
                'AlbumID' => $validated['AlbumID'],
                'UserID' => auth()->id(),
                'TanggalUnggah' => now()
            ]);

            return redirect()->route('dashboard')->with('success', 'Foto berhasil diunggah!');
        }

        return back()->with('error', 'Gagal mengunggah foto');
    }

   
    public function show(string $id)
    {
        $foto = Foto::with(['user', 'album', 'likeFotos.user', 'komentarFotos.user'])->findOrFail($id);
        $isLiked = LikeFoto::where('FotoID', $id)
            ->where('UserID', auth()->id())
            ->exists();

        return view('fotos.show', compact('foto', 'isLiked'));
    }

   
    public function toggleLike(string $id)
    {
        $foto = Foto::findOrFail($id);

        $existingLike = LikeFoto::where('FotoID', $id)
            ->where('UserID', auth()->id())
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $message = 'Like dihapus';
        } else {
            LikeFoto::create([
                'FotoID' => $id,
                'UserID' => auth()->id(),
                'TanggalLike' => now()
            ]);
            $message = 'Foto disukai';
        }

        return redirect()->back()->with('success', $message);
    }

    
    public function storeComment(Request $request, string $id)
    {
        $validated = $request->validate([
            'IsiKomentar' => 'required|string|max:500'
        ], [
            'IsiKomentar.required' => 'Komentar tidak boleh kosong',
            'IsiKomentar.max' => 'Komentar maksimal 500 karakter'
        ]);

        KomentarFoto::create([
            'FotoID' => $id,
            'UserID' => auth()->id(),
            'IsiKomentar' => $validated['IsiKomentar'],
            'TanggalKomentar' => now()
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan');
    }

   
    public function deleteComment(string $fotoId, string $komentarId)
    {
        $komentar = KomentarFoto::where('KomentarID', $komentarId)
            ->where('UserID', auth()->id())
            ->firstOrFail();

        $komentar->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus');
    }

    
    public function edit(string $id)
    {
       
    }

    
    public function update(Request $request, string $id)
    {
        
    }

    
    public function destroy(string $id)
    {
        $foto = Foto::findOrFail($id);

        
        if (auth()->user()->role === 'admin' || $foto->UserID == auth()->id()) {
            
            if (file_exists(public_path($foto->LokasiFile))) {
                unlink(public_path($foto->LokasiFile));
            }

            $foto->delete();

            return redirect()->route('dashboard')->with('success', 'Foto berhasil dihapus');
        } else {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki izin untuk menghapus foto ini');
        }
    }
}
