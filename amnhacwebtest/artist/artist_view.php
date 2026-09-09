<?php
require_once __DIR__ . "/check_artist.php";
require_once __DIR__ . "/../config/database.php"; 
require_once "dash_board.php"; 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Artist Dashboard - Spotify Premium</title>
    <style>
        :root { 
            --bg-black: #000000; 
            --sidebar-bg: #121212; 
            --card-bg: #181818; 
            --text-main: #ffffff; 
            --text-sub: #b3b3b3; 
            --spotify-green: #1DB954; 
            --nav-hover: #282828;
            --logout-red: #f15555;
        }

        body { 
            font-family: 'Outfit', sans-serif; 
            margin: 0; 
            display: flex; 
            background-color: var(--bg-black); 
            color: var(--text-main); 
        }

        /* Sidebar */
        .sidebar { 
            width: 260px; 
            height: 100vh; 
            background: var(--sidebar-bg); 
            position: fixed; 
            padding: 24px 12px; 
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .logo-container {
            display: flex;
            align-items: center;
            padding: 0 12px 30px 12px;
            gap: 12px;
            text-decoration: none;
            color: #fff;
        }
        
        .logo-container i { font-size: 32px; color: var(--spotify-green); }
        .logo-container span { font-size: 1.5rem; font-weight: 700; letter-spacing: -1px; }

        .nav-group { flex-grow: 1; }

        .nav-link { 
            display: flex; 
            align-items: center; 
            color: var(--text-sub); 
            text-decoration: none; 
            padding: 12px 16px; 
            border-radius: 6px; 
            font-weight: 600; 
            font-size: 14px;
            transition: 0.2s;
            margin-bottom: 4px;
        }

        .nav-link:hover { color: #fff; background-color: var(--nav-hover); }
        .nav-link.active { background-color: var(--nav-hover); color: #fff; }
        
        .nav-link i { margin-right: 16px; font-size: 20px; width: 20px; text-align: center; }

        .nav-link.logout { color: var(--logout-red); margin-top: auto; }
        .nav-link.logout:hover { background-color: rgba(241, 85, 85, 0.1); }

        /* Main Content */
        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); box-sizing: border-box; }
        
        h1 { font-size: 2.2rem; font-weight: 700; margin-bottom: 30px; letter-spacing: -1px; }

        .stats-container { display: flex; gap: 24px; margin-bottom: 48px; }
        .card { 
            background: var(--card-bg); 
            padding: 24px; 
            border-radius: 12px; 
            flex: 1; 
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid #222;
        }
        .card:hover { background: #282828; transform: translateY(-4px); border-color: #333; }
        .card h3 { margin: 0; color: var(--text-sub); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; }
        .card p { font-size: 2.8rem; font-weight: 800; margin: 12px 0 0; color: var(--spotify-green); }

        .action-banner {
            background: linear-gradient(135deg, #282828, #121212);
            padding: 48px;
            border-radius: 12px;
            border: 1px solid #333;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        }

        .action-banner h2 { font-size: 1.8rem; font-weight: 700; margin-bottom: 12px; }

        .btn-add { 
            background: var(--spotify-green); 
            color: black; 
            padding: 14px 36px; 
            border-radius: 500px; 
            text-decoration: none; 
            font-weight: 700; 
            display: inline-block; 
            margin-top: 24px;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            transition: transform 0.2s, background 0.2s;
        }
        .btn-add:hover { transform: scale(1.05); background-color: #1ed760; }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="artist_view.php" class="logo-container">
        <i class="fa-brands fa-spotify"></i>
        <span>Music Platform</span>
    </a>

    <div class="nav-group">
        <a href="artist_view.php" class="nav-link active"><i class="fa-solid fa-house"></i> Trang chủ</a>
        <a href="my_songs.php" class="nav-link"><i class="fa-solid fa-music"></i> Duyệt bài hát</a>
        <a href="add_song.php" class="nav-link"><i class="fa-solid fa-circle-plus"></i> Thêm bài mới</a>
        <a href="oders.php" class="nav-link"><i class="fa-solid fa-cart-shopping"></i> Đơn hàng</a>
        <a href="../auth/logout.php" class="nav-link logout"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
    </div>
</div>

<div class="main">
    <h1>Chào mừng nghệ sĩ quay trở lại</h1>
    
    <div class="stats-container">
        <div class="card">
            <h3>Tổng bài hát</h3>
            <p><?= $totalSongs ?? 0 ?></p>
        </div>
        <div class="card">
            <h3>Đang chờ duyệt</h3>
            <p><?= $pendingSongs ?? 0 ?></p>
        </div>
    </div>

    <div class="action-banner">
        <h2>Bạn có bản nhạc mới?</h2>
        <p style="color: var(--text-sub); font-size: 1.1rem;">Chia sẻ tác phẩm của bạn với thế giới ngay hôm nay.</p>
        <a href="add_song.php" class="btn-add">Upload bài hát ngay</a>
    </div>
</div>

</body>
</html>
