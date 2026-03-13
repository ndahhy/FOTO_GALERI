<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Album Saya - Gallery App</title>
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
            margin-bottom: 30px;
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
        
        .navbar-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .nav-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        
        .nav-link:hover {
            opacity: 0.7;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .page-header h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .page-header p {
            color: #666;
            font-size: 16px;
        }
        
        .album-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .album-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .album-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .album-preview {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: bold;
            position: relative;
        }
        
        .album-preview-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(2, 1fr);
            width: 100%;
            height: 100%;
            gap: 2px;
            background: white;
        }
        
        .album-preview-item {
            width: 100%;
            height: 100%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .album-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .album-info {
            padding: 20px;
        }
        
        .album-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .album-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .album-meta {
            display: flex;
            justify-content: space-between;
            color: #999;
            font-size: 14px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .pagination a,
        .pagination span {
            padding: 10px 15px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        
        .pagination .active {
            background: #667eea;
            color: white;
        }
        
        .pagination .disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
        
        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">Gallery App</div>
        <div class="navbar-right">
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('fotos.index') }}" class="nav-link">Galeri Foto</a>
            <a href="{{ route('albums.create') }}" class="nav-link">Buat Album</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Album Saya</h1>
            <p>Kelola dan organisir foto-foto Anda dalam album</p>
        </div>

        @if($albums->count() > 0)
            <div class="album-grid">
                @foreach($albums as $album)
                    <a href="{{ route('albums.show', $album->AlbumID) }}" class="album-card">
                        <div class="album-preview">
                            @if($album->fotos->count() > 0)
                                <div class="album-preview-grid">
                                    @foreach($album->fotos->take(4) as $foto)
                                        <div class="album-preview-item">
                                            <img src="{{ asset($foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}">
                                        </div>
                                    @endforeach
                                    @for($i = $album->fotos->count(); $i < 4; $i++)
                                        <div class="album-preview-item" style="background: #e0e0e0;"></div>
                                    @endfor
                                </div>
                            @else
                                <span style="font-size: 64px; opacity: 0.5;">{{ strtoupper(substr($album->NamaAlbum, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="album-info">
                            <div class="album-title">{{ $album->NamaAlbum }}</div>
                            @if($album->Deskripsi)
                                <div class="album-description">{{ $album->Deskripsi }}</div>
                            @endif
                            <div class="album-meta">
                                <span>{{ $album->fotos->count() }} Foto</span>
                                <span>{{ $album->TanggalDibuat->format('d M Y') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($albums->hasPages())
                <div class="pagination">
                    @if ($albums->onFirstPage())
                        <span class="disabled">« Previous</span>
                    @else
                        <a href="{{ $albums->previousPageUrl() }}">« Previous</a>
                    @endif

                    @foreach(range(1, $albums->lastPage()) as $page)
                        @if($page == $albums->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $albums->url($page) }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($albums->hasMorePages())
                        <a href="{{ $albums->nextPageUrl() }}">Next »</a>
                    @else
                        <span class="disabled">Next »</span>
                    @endif
                </div>
            @endif
        @else
            <div class="empty-state">
                <h3>Belum Ada Album</h3>
                <p>Buat album pertama untuk mengorganisir foto-foto Anda</p>
                <a href="{{ route('albums.create') }}" class="btn btn-primary">Buat Album Sekarang</a>
            </div>
        @endif
    </div>
</body>
</html>
