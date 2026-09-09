<?php
require_once "check_admin.php";
require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$action = $_POST['action'] ?? '';

// =============================================
// THÊM CA SĨ MỚI
// =============================================
if ($action === 'add') {
    $username = trim($_POST['username'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate
    if (empty($username) || empty($password)) {
        header("Location: manage_artists.php?msg=error");
        exit;
    }

    if (mb_strlen($password) < 6) {
        header("Location: manage_artists.php?msg=error");
        exit;
    }

    // Kiểm tra username đã tồn tại chưa
    $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: manage_artists.php?msg=exists");
        exit;
    }
    $check->close();

    // Hash mật khẩu
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert tài khoản ca sĩ
    $stmt = $conn->prepare("
        INSERT INTO users (username, phone, password, role)
        VALUES (?, ?, ?, 'ARTIST')
    ");
    $stmt->bind_param("sss", $username, $phone, $hashed);

    if ($stmt->execute()) {
        header("Location: manage_artists.php?msg=added");
    } else {
        header("Location: manage_artists.php?msg=error");
    }
    exit;
}

// =============================================
// XÓA CA SĨ
// =============================================
if ($action === 'delete') {
    $user_id = (int)($_POST['user_id'] ?? 0);

    if ($user_id <= 0) {
        header("Location: manage_artists.php?msg=error");
        exit;
    }

    // Chỉ xóa được tài khoản ARTIST, không xóa nhầm admin/user
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND role = 'ARTIST'");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        header("Location: manage_artists.php?msg=deleted");
    } else {
        header("Location: manage_artists.php?msg=error");
    }
    exit;
}

// Nếu không có action hợp lệ thì về trang quản lý
header("Location: manage_artists.php");
exit;
