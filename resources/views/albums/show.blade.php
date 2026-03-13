<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $album->NamaAlbum }} - Gallery App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 30px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
        }
        
        .back-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        
        .back-link:hover {
            opacity: 0.7;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .album-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .album-title {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .album-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .album-description {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .album-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .section-title {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .photo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }
        
        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .photo-card-link {
            text-decoration: none;
            color: inherit;
        }
        
        .photo-actions {
            padding: 10px 20px;
            display: flex;
            gap: 10px;
            border-top: 1px solid #e1e8ed;
        }
        
        .btn-small {
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-view {
            background: #667eea;
            color: white;
            flex: 1;
        }
        
        .btn-view:hover {
            background: #5568d3;
        }
        
        .btn-delete-small {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete-small:hover {
            background: #c82333;
        }
        
        .photo-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #e0e0e0 0%, #f5f5f5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 48px;
        }
        
        .photo-info {
            padding: 20px;
        }
        
        .photo-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .photo-meta {
            display: flex;
            gap: 15px;
            color: #999;
            font-size: 14px;
        }
        
        .photo-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .empty-state {
            background: white;
            border-radius: 15px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .empty-state h3 {
            color: #333;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #666;
            margin-bottom: 20px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">Gallery App</div>
        <a href="{{ route('albums.index') }}" class="back-link">← Kembali ke Album</a>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="album-header">
            <h1 class="album-title">{{ $album->NamaAlbum }}</h1>
            
            <div class="album-meta">
                <span><strong>Dibuat oleh:</strong> {{ $album->user->NamaLengkap }}</span>
                <span><strong>Tanggal:</strong> {{ $album->TanggalDibuat->format('d M Y') }}</span>
                <span><strong>Total Foto:</strong> {{ $album->fotos->count() }}</span>
            </div>

            @if($album->Deskripsi)
                <div class="album-description">
                    {{ $album->Deskripsi }}
                </div>
            @endif

            <div class="album-actions">
                <a href="{{ route('fotos.create') }}" class="btn btn-primary">+ Tambah Foto ke Album</a>
            </div>
        </div>

        <h2 class="section-title">Foto dalam Album</h2>

        @if($album->fotos->count() > 0)
            <div class="photo-grid">
                @foreach($album->fotos as $foto)
                    <div class="photo-card">
                        <a href="{{ route('fotos.show', $foto->FotoID) }}" class="photo-card-link">
                            <div class="photo-image">
                                @if($foto->LokasiFile)
                                    <img src="{{ asset($foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f0f0f0; color: #999;">No Image</div>
                                @endif
                            </div>
                            <div class="photo-info">
                                <div class="photo-title">{{ $foto->JudulFoto }}</div>
                                <div class="photo-meta">
                                    <span>Likes: {{ $foto->likeFotos->count() }}</span>
                                    <span>Komentar: {{ $foto->komentarFotos->count() }}</span>
                                </div>
                            </div>
                        </a>
                        
                        @if(auth()->user()->role === 'admin' || $foto->UserID == auth()->id())
                            <div class="photo-actions">
                                <a href="{{ route('fotos.show', $foto->FotoID) }}" class="btn-small btn-view">Lihat</a>
                                <form action="{{ route('fotos.destroy', $foto->FotoID) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-small btn-delete-small">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <h3>Album Masih Kosong</h3>
                <p>Mulai tambahkan foto ke album ini</p>
                <a href="{{ route('fotos.create') }}" class="btn btn-primary">Upload Foto Sekarang</a>
            </div>
        @endif
    </div>
</body>
</html>
