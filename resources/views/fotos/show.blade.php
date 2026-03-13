<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $foto->JudulFoto }} - Gallery App</title>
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
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .photo-detail {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .photo-header {
            position: relative;
            background: #f8f9fa;
        }
        
        .photo-image {
            width: 100%;
            max-height: 600px;
            object-fit: contain;
            display: block;
        }
        
        .photo-info-section {
            padding: 30px;
        }
        
        .photo-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .photo-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .photo-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .photo-description {
            color: #555;
            line-height: 1.6;
            margin-bottom: 30px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .interaction-bar {
            display: flex;
            gap: 15px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e1e8ed;
            margin-bottom: 30px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-like {
            background: #fff;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-like:hover {
            background: #667eea;
            color: white;
        }
        
        .btn-like.liked {
            background: #667eea;
            color: white;
        }
        
        .comments-section {
            margin-top: 30px;
        }
        
        .comments-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
        }
        
        .comment-form {
            margin-bottom: 30px;
        }
        
        .comment-form textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            resize: vertical;
            min-height: 80px;
            transition: border-color 0.3s;
        }
        
        .comment-form textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            margin-top: 10px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 12px 24px;
            font-size: 14px;
        }
        
        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220, 53, 69, 0.3);
        }
        
        .comment-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .comment-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            position: relative;
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
        }
        
        .comment-author {
            font-weight: 600;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .comment-date {
            font-size: 12px;
            color: #999;
        }
        
        .comment-text {
            color: #333;
            line-height: 1.6;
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
        
        .empty-comments {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        .likes-count {
            font-size: 16px;
            color: #667eea;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">Gallery App</div>
        <a href="{{ route('dashboard') }}" class="back-link">← Kembali ke Dashboard</a>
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

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="photo-detail">
            <div class="photo-header">
                <img src="{{ asset($foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" class="photo-image">
            </div>
            
            <div class="photo-info-section">
                <h1 class="photo-title">{{ $foto->JudulFoto }}</h1>
                
                <div class="photo-meta">
                    <span><strong>Oleh:</strong> {{ $foto->user->NamaLengkap }}</span>
                    <span><strong>Album:</strong> {{ $foto->album->NamaAlbum }}</span>
                    <span><strong>Tanggal:</strong> {{ $foto->TanggalUnggah->format('d M Y') }}</span>
                </div>

                @if($foto->DeskripsiFoto)
                    <div class="photo-description">
                        {{ $foto->DeskripsiFoto }}
                    </div>
                @endif

                <div class="interaction-bar">
                    <form action="{{ route('fotos.like', $foto->FotoID) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-like {{ $isLiked ? 'liked' : '' }}">
                            {{ $isLiked ? 'Liked' : 'Like' }} ({{ $foto->likeFotos->count() }})
                        </button>
                    </form>
                    <span class="likes-count">{{ $foto->komentarFotos->count() }} Komentar</span>
                    
                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('fotos.destroy', $foto->FotoID) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Hapus Foto</button>
                        </form>
                    @endif
                </div>

                <div class="comments-section">
                    <h2 class="comments-title">Komentar</h2>
                    
                    <form action="{{ route('fotos.comment', $foto->FotoID) }}" method="POST" class="comment-form">
                        @csrf
                        <textarea name="IsiKomentar" placeholder="Tulis komentar Anda..." required>{{ old('IsiKomentar') }}</textarea>
                        <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                    </form>

                    <div class="comment-list">
                        @forelse($foto->komentarFotos as $komentar)
                            <div class="comment-item">
                                <div class="comment-header">
                                    <div>
                                        <div class="comment-author">{{ $komentar->user->NamaLengkap }}</div>
                                        <div class="comment-date">{{ $komentar->TanggalKomentar->format('d M Y H:i') }}</div>
                                    </div>
                                    @if($komentar->UserID == auth()->id())
                                        <form action="{{ route('fotos.comment.delete', [$foto->FotoID, $komentar->KomentarID]) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="comment-text">{{ $komentar->IsiKomentar }}</div>
                            </div>
                        @empty
                            <div class="empty-comments">
                                Belum ada komentar. Jadilah yang pertama berkomentar!
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
