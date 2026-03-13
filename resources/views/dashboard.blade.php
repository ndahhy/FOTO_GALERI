<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gallery App</title>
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
            padding-bottom: 40px;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 40px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }
        
        .navbar-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }
        
        .user-name {
            color: #333;
            font-weight: 600;
        }
        
        .btn {
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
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
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .welcome-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .welcome-section h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .welcome-section p {
            color: #666;
            font-size: 16px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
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
        }
        
        .photo-meta {
            display: flex;
            gap: 15px;
            color: #666;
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
        
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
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
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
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
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">Gallery App</div>
        <div class="navbar-right">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->NamaLengkap, 0, 1)) }}</div>
                <span class="user-name">{{ auth()->user()->NamaLengkap }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Selamat Datang, {{ auth()->user()->NamaLengkap }}!</h1>
            <p>Kelola dan bagikan koleksi foto Anda dengan mudah</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $totalFotos ?? 0 }}</div>
                <div class="stat-label">Total Foto</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $totalAlbums ?? 0 }}</div>
                <div class="stat-label">Total Album</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $totalLikes ?? 0 }}</div>
                <div class="stat-label">Total Likes</div>
            </div>
        </div>

        
        <div class="action-buttons">
            <a href="{{ route('fotos.create') }}" class="btn btn-primary">+ Upload Foto Baru</a>
            <a href="{{ route('albums.create') }}" class="btn btn-primary">+ Buat Album Baru</a>
            <a href="{{ route('fotos.index') }}" class="btn btn-primary">Lihat Semua Foto</a>
            <a href="{{ route('albums.index') }}" class="btn btn-primary">Lihat Semua Album</a>
        </div>

        
        <h2 class="section-title">Foto Terbaru</h2>
        
        @if(isset($fotos) && count($fotos) > 0)
            <div class="photo-grid">
                @foreach($fotos as $foto)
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
                                    <span>Likes: {{ $foto->likeFotos->count() ?? 0 }}</span>
                                    <span>Komentar: {{ $foto->komentarFotos->count() ?? 0 }}</span>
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
                <h3>Belum Ada Foto</h3>
                <p>Mulai upload foto pertama Anda untuk membangun galeri</p>
                <a href="{{ route('fotos.create') }}" class="btn btn-primary">Upload Foto Sekarang</a>
            </div>
        @endif
    </div>
</body>
</html>
