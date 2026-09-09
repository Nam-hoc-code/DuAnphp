<?php
// Lấy tên file hiện tại để đánh dấu trạng thái "active" trên menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    :root {
        --bg-sidebar: #121212;
        --bg-card-hover: #282828;
        --accent-green: #1DB954;
        --text-muted: #b3b3b3;
    }

    .sidebar {
        width: 240px;
        background-color: var(--bg-sidebar);
        padding: 24px;
        display: flex;
        flex-direction: column;
        position: fixed;
        height: 100vh;
        left: 0;
        top: 0;
    }

    .logo {
        margin-bottom: 32px;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: white;
        font-size: 24px;
        font-weight: bold;
    }

    .logo svg {
        width: 40px;
        height: 40px;
        fill: var(--accent-green);
    }

    .nav-menu {
        list-style: none;
        flex-grow: 1;
    }

    .nav-item {
        margin-bottom: 8px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px;
        text-decoration: none;
        color: var(--text-muted);
        font-weight: 500;
        border-radius: 4px;
        transition: all 0.2s;
    }

    .nav-link:hover, .nav-link.active {
        color: white;
        background-color: var(--bg-card-hover);
    }

    .nav-link i {
        font-size: 20px;
        width: 24px;
        text-align: center;
    }

    .logout-btn {
        margin-top: auto;
        color: #ff5555 !important;
    }
    
    .logout-btn:hover {
        background-color: rgba(255, 85, 85, 0.1);
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 80px;
            padding: 20px 10px;
        }
        .logo span, .nav-link span {
            display: none;
        }
    }
</style>

<div class="sidebar">
    <!-- Logo và tên Thương hiệu -->
    <a href="../admin/admin_view.php" class="logo">
        <i class="fa-brands fa-spotify" style="font-size: 36px; color: var(--accent-green);"></i>
        <span>Music Platform</span>
    </a>

    <!-- Danh sách menu điều hướng -->
    <ul class="nav-menu">
        <li class="nav-item">
            <!-- Nếu trang hiện tại là admin_view.php thì thêm class 'active' -->
            <a href="../admin/admin_view.php" class="nav-link <?= $current_page == 'admin_view.php' ? 'active' : '' ?>">
                <i class="fas fa-home"></i>
                <span>Trang chủ</span>
            </a>
        </li>
        <li class="nav-item">
            <!-- Menu Duyệt bài hát -->
            <a href="../admin/song_requests.php" class="nav-link <?= $current_page == 'song_requests.php' ? 'active' : '' ?>">
                <i class="fas fa-music"></i>
                <span>Duyệt bài hát</span>
            </a>
        </li>        
        <li class="nav-item">
            <!-- Menu Thêm sự kiện -->
            <a href="../event/add_event.php" class="nav-link <?= $current_page == 'add_event.php' ? 'active' : '' ?>">
                <i class="fas fa-calendar-plus"></i>
                <span>Thêm sự kiện</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="../admin/manage_artists.php" class="nav-link <?= $current_page == 'manage_artists.php' ? 'active' : '' ?>">
                <i class="fas fa-microphone"></i>
                <span>Quản lý Ca sĩ</span>
            </a>
        </li>

        <li class="nav-item">
            <!-- Menu Thêm sự kiện -->
            <a href="../admin/admin_log.php" class="nav-link <?= $current_page == 'admin_log.php' ? 'active' : '' ?>">
               <i class="fa-brands fa-font-awesome"></i>
                <span>Nhật ký duyệt</span>
            </a>
        </li>

        <li class="nav-item">
            <!-- Nút đăng xuất -->
            <a href="../auth/logout.php" class="nav-link logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Đăng xuất</span>
            </a>
        </li>
    </ul>
</div>
