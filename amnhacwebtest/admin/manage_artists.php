<?php
require_once "check_admin.php";
require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

// Lấy danh sách ca sĩ
$artists = $conn->query("
    SELECT u.user_id, u.username, u.phone, u.avatar,
           COUNT(s.song_id) AS total_songs
    FROM users u
    LEFT JOIN songs s ON s.artist_id = u.user_id AND s.is_deleted = 0
    WHERE u.role = 'ARTIST'
    GROUP BY u.user_id
    ORDER BY u.user_id DESC
")->fetch_all(MYSQLI_ASSOC);

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Ca sĩ - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-body: #000000;
            --bg-sidebar: #121212;
            --bg-card: #181818;
            --bg-card-hover: #282828;
            --accent-green: #1DB954;
            --text-main: #ffffff;
            --text-muted: #b3b3b3;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            margin-left: 240px;
            flex-grow: 1;
            padding: 32px;
            background: linear-gradient(to bottom, #222 0%, #000 300px);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-add {
            background: var(--accent-green);
            color: #000;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s, background 0.2s;
        }

        .btn-add:hover { transform: scale(1.04); background: #1ed760; }

        /* Toast thông báo */
        .toast {
            position: fixed;
            top: 24px;
            right: 24px;
            padding: 14px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            z-index: 9999;
            display: none;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
        }

        .toast.success { background: var(--accent-green); color: #000; display: flex; }
        .toast.error   { background: #e74c3c; color: #fff; display: flex; }

        /* Bảng danh sách */
        .table-wrapper {
            background: var(--bg-card);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #222;
        }

        thead th {
            padding: 16px 20px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
        }

        tbody tr {
            border-bottom: 1px solid #2a2a2a;
            transition: background 0.2s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--bg-card-hover); }

        tbody td {
            padding: 14px 20px;
            font-size: 14px;
            vertical-align: middle;
        }

        .artist-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .artist-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            background: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 18px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .artist-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-songs {
            background: rgba(29, 185, 84, 0.15);
            color: var(--accent-green);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-delete {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s;
        }

        .btn-delete:hover { background: rgba(231, 76, 60, 0.3); }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state i { font-size: 48px; margin-bottom: 16px; opacity: 0.3; }

        /* Modal thêm ca sĩ */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.open { display: flex; }

        .modal {
            background: #181818;
            border-radius: 16px;
            padding: 36px;
            width: 100%;
            max-width: 460px;
            border: 1px solid #333;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to   { opacity: 1; transform: scale(1); }
        }

        .modal h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal h2 i { color: var(--accent-green); }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            background: #2a2a2a;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 12px 16px;
            color: #fff;
            font-size: 14px;
            transition: border-color 0.2s;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--accent-green);
        }

        .form-group input::placeholder { color: #555; }

        .modal-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn-submit {
            flex: 1;
            background: var(--accent-green);
            color: #000;
            border: none;
            padding: 13px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-submit:hover { background: #1ed760; }

        .btn-cancel {
            flex: 1;
            background: #2a2a2a;
            color: var(--text-muted);
            border: 1px solid #333;
            padding: 13px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-cancel:hover { background: #333; color: #fff; }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input { padding-right: 44px; }

        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 15px;
            padding: 0;
        }

        .toggle-pw:hover { color: #fff; }

        @media (max-width: 768px) {
            .main-content { margin-left: 80px; }
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<!-- Toast thông báo -->
<?php if ($msg === 'added'): ?>
    <div class="toast success" id="toast">
        <i class="fa-solid fa-circle-check"></i> Thêm ca sĩ thành công!
    </div>
<?php elseif ($msg === 'deleted'): ?>
    <div class="toast success" id="toast">
        <i class="fa-solid fa-circle-check"></i> Đã xóa tài khoản ca sĩ!
    </div>
<?php elseif ($msg === 'exists'): ?>
    <div class="toast error" id="toast">
        <i class="fa-solid fa-circle-xmark"></i> Tên đăng nhập đã tồn tại!
    </div>
<?php elseif ($msg === 'error'): ?>
    <div class="toast error" id="toast">
        <i class="fa-solid fa-circle-xmark"></i> Có lỗi xảy ra, thử lại!
    </div>
<?php endif; ?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-microphone" style="color: var(--accent-green); margin-right: 12px;"></i>Quản lý Ca sĩ</h1>
        <button class="btn-add" onclick="openModal()">
            <i class="fa-solid fa-plus"></i> Thêm Ca sĩ
        </button>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ca sĩ</th>
                    <th>Số điện thoại</th>
                    <th>Bài hát</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($artists)): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-microphone-slash"></i>
                                <p>Chưa có ca sĩ nào</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($artists as $i => $a): ?>
                        <tr>
                            <td style="color: var(--text-muted);"><?= $i + 1 ?></td>
                            <td>
                                <div class="artist-info">
                                    <div class="artist-avatar">
                                        <?php if (!empty($a['avatar'])): ?>
                                            <img src="../<?= htmlspecialchars($a['avatar']) ?>" alt="">
                                        <?php else: ?>
                                            <i class="fa-solid fa-user"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600;"><?= htmlspecialchars($a['username']) ?></div>
                                        <div style="font-size: 12px; color: var(--text-muted);">ID: <?= $a['user_id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="color: var(--text-muted);">
                                <?= $a['phone'] ? htmlspecialchars($a['phone']) : '<span style="opacity:0.4">—</span>' ?>
                            </td>
                            <td>
                                <span class="badge-songs">
                                    <i class="fas fa-music" style="margin-right: 4px;"></i><?= $a['total_songs'] ?> bài
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="add_artist_process.php"
                                      onsubmit="return confirm('Xóa ca sĩ <?= htmlspecialchars(addslashes($a['username'])) ?>?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?= $a['user_id'] ?>">
                                    <button type="submit" class="btn-delete">
                                        <i class="fas fa-trash-alt"></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal thêm ca sĩ -->
<div class="modal-overlay" id="modalOverlay" onclick="closeOnOverlay(event)">
    <div class="modal">
        <h2><i class="fa-solid fa-user-plus"></i> Thêm tài khoản Ca sĩ</h2>
        <form method="POST" action="add_artist_process.php">
            <input type="hidden" name="action" value="add">

            <div class="form-group">
                <label>Tên đăng nhập <span style="color:#e74c3c">*</span></label>
                <input type="text" name="username" placeholder="Nhập tên đăng nhập..." required autofocus>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone" placeholder="Nhập số điện thoại (tuỳ chọn)...">
            </div>

            <div class="form-group">
                <label>Mật khẩu <span style="color:#e74c3c">*</span></label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="pwInput" placeholder="Nhập mật khẩu..." required minlength="6">
                    <button type="button" class="toggle-pw" onclick="togglePassword()">
                        <i class="fa-regular fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Huỷ</button>
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-plus"></i> Thêm ca sĩ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Hiện toast rồi tự ẩn sau 3 giây
    const toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => {
            toast.style.transition = 'opacity 0.5s';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    function openModal() {
        document.getElementById('modalOverlay').classList.add('open');
    }

    function closeModal() {
        document.getElementById('modalOverlay').classList.remove('open');
    }

    function closeOnOverlay(e) {
        if (e.target === document.getElementById('modalOverlay')) closeModal();
    }

    function togglePassword() {
        const input = document.getElementById('pwInput');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // Mở lại modal nếu có lỗi (username đã tồn tại)
    <?php if ($msg === 'exists' || $msg === 'error'): ?>
        openModal();
    <?php endif; ?>
</script>

</body>
</html>
