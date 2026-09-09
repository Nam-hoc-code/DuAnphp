-- =============================================
-- DATABASE: webmusicdb
-- Dự án: Âm nhạc Web (amnhacwebtest)
-- =============================================

CREATE DATABASE IF NOT EXISTS webmusicdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webmusicdb;

-- =============================================
-- 1. BẢNG USERS (người dùng, nghệ sĩ, admin)
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    user_id  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100)  NOT NULL UNIQUE,
    phone    VARCHAR(20)   NULL,
    password VARCHAR(255)  NOT NULL,
    role     ENUM('USER', 'ARTIST', 'ADMIN') NOT NULL DEFAULT 'USER',
    avatar   VARCHAR(500)  NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 2. BẢNG SONGS (bài hát do nghệ sĩ upload)
-- =============================================
CREATE TABLE IF NOT EXISTS songs (
    song_id         INT AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(255) NOT NULL,
    artist_id       INT          NOT NULL,
    cover_image     VARCHAR(500) NULL,
    cloud_url       VARCHAR(500) NULL,
    cloud_public_id VARCHAR(255) NULL,
    status          ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
    is_deleted      TINYINT(1)   NOT NULL DEFAULT 0,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artist_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 3. BẢNG FAVORITES (yêu thích bài hát)
-- =============================================
CREATE TABLE IF NOT EXISTS favorites (
    fav_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT      NOT NULL,
    song_id    INT      NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_song (user_id, song_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (song_id) REFERENCES songs(song_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 4. BẢNG NOTIFICATIONS (thông báo)
-- =============================================
CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT       NOT NULL,
    content         TEXT      NOT NULL,
    is_read         TINYINT(1) NOT NULL DEFAULT 0,
    created_at      DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 5. BẢNG SONGS_LOG (log duyệt/từ chối bài hát)
-- =============================================
CREATE TABLE IF NOT EXISTS songs_log (
    log_id      INT AUTO_INCREMENT PRIMARY KEY,
    song_id     INT      NOT NULL,
    action      ENUM('APPROVE','REJECT') NOT NULL,
    admin_id    INT      NOT NULL,
    action_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (song_id)  REFERENCES songs(song_id)  ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(user_id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 6. BẢNG DISCS (đĩa nhạc/album bán)
-- =============================================
CREATE TABLE IF NOT EXISTS discs (
    disc_id     INT AUTO_INCREMENT PRIMARY KEY,
    artist_id   INT             NOT NULL,
    disc_title  VARCHAR(255)    NOT NULL,
    disc_image  VARCHAR(255)    NULL,
    price       DECIMAL(15, 0)  NOT NULL DEFAULT 0,
    description TEXT            NULL,
    is_deleted  TINYINT(1)      NOT NULL DEFAULT 0,
    created_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artist_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 7. BẢNG DISC_DETAILS (bài hát trong đĩa)
-- =============================================
CREATE TABLE IF NOT EXISTS disc_details (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    disc_id      INT NOT NULL,
    song_id      INT NOT NULL,
    track_number INT NOT NULL DEFAULT 1,
    FOREIGN KEY (disc_id) REFERENCES discs(disc_id) ON DELETE CASCADE,
    FOREIGN KEY (song_id) REFERENCES songs(song_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 8. BẢNG DISC_ORDERS (đơn hàng mua đĩa)
-- =============================================
CREATE TABLE IF NOT EXISTS disc_orders (
    order_id      INT AUTO_INCREMENT PRIMARY KEY,
    disc_id       INT           NOT NULL,
    user_id       INT           NOT NULL,
    receiver_name VARCHAR(255)  NOT NULL,
    phone         VARCHAR(20)   NOT NULL,
    address       TEXT          NOT NULL,
    status        ENUM('pending','confirmed','shipping','done') NOT NULL DEFAULT 'pending',
    is_received   TINYINT(1)    NOT NULL DEFAULT 0,
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (disc_id)  REFERENCES discs(disc_id)  ON DELETE CASCADE,
    FOREIGN KEY (user_id)  REFERENCES users(user_id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 9. BẢNG EVENTS (sự kiện âm nhạc)
-- =============================================
CREATE TABLE IF NOT EXISTS events (
    event_id     INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(255)  NOT NULL,
    event_date   DATE          NOT NULL,
    price        INT           NOT NULL DEFAULT 0,
    buy_url      VARCHAR(500)  NULL,
    banner_image VARCHAR(500)  NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- DỮ LIỆU MẪU
-- =============================================

-- Tài khoản admin (password: admin123)
INSERT INTO users (username, phone, password, role, avatar) VALUES
('admin', '0900000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN', NULL);

-- Tài khoản nghệ sĩ (password: artist123)
INSERT INTO users (username, phone, password, role, avatar) VALUES
('SonTungMTP', '0911111111', '$2y$10$YZvqnOx3wXbzuvS6.wJsaeh4e5tI7TgO5y7kBJlMR1nCXZn6AH.Ve', 'ARTIST', NULL),
('HoangDung',  '0922222222', '$2y$10$YZvqnOx3wXbzuvS6.wJsaeh4e5tI7TgO5y7kBJlMR1nCXZn6AH.Ve', 'ARTIST', NULL);

-- Tài khoản user thường (password: user123)
INSERT INTO users (username, phone, password, role, avatar) VALUES
('nguoidung1', '0933333333', '$2y$10$uM5DrMfqFbXbCo95VLi3NOzCvv52a4KJoXVUkpHk3yz5G4Bz0z8WC', 'USER', NULL),
('nguoidung2', '0944444444', '$2y$10$uM5DrMfqFbXbCo95VLi3NOzCvv52a4KJoXVUkpHk3yz5G4Bz0z8WC', 'USER', NULL);

-- Bài hát mẫu (APPROVED, của SonTungMTP - user_id = 2)
INSERT INTO songs (title, artist_id, cover_image, cloud_url, cloud_public_id, status, is_deleted, created_at) VALUES
('Mong Năm Mới Trải Hoa',  2, '../assets/img/nammoi.png',        'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_1', 'APPROVED', 0, NOW()),
('Cơn Mưa Xa Dần',         2, '../assets/img/ConMuaXaDan.jpg',   'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_2', 'APPROVED', 0, NOW()),
('Phép Màu',               2, '../assets/img/phepmau.jpg',       'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_3', 'APPROVED', 0, NOW()),
('Muộn Rồi Mà Sao Còn',    2, '../assets/img/sontungmtp.jpg',    'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_4', 'APPROVED', 0, NOW()),
('Nơi Này Có Anh',          2, '../assets/img/anh-son-tung-mtp-10.jpg', 'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_5', 'APPROVED', 0, NOW()),
('Hãy Trao Cho Anh',        2, '../assets/img/anh-son-tung-mtp-12.jpg', 'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_6', 'APPROVED', 0, NOW()),
('Chạy Ngay Đi',            2, '../assets/img/anh-son-tung-mtp-13.jpg', 'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_7', 'APPROVED', 0, NOW()),
('Lạc Trôi',                2, '../assets/img/anh-son-tung-mtp-16.jpg', 'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_8', 'APPROVED', 0, NOW()),
('Âm Thầm Bên Em',          2, '../assets/img/anh-son-tung-mtp-10.jpg', 'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_9', 'APPROVED', 0, NOW()),
('Buông Đôi Tay Nhau Ra',   2, '../assets/img/anh-son-tung-mtp-12.jpg', 'https://res.cloudinary.com/demo/video/upload/dog.mp3', 'demo_10', 'APPROVED', 0, NOW());

-- Sự kiện mẫu
INSERT INTO events (name, event_date, price, buy_url, banner_image) VALUES
('Sky Tour 2026',       '2026-12-20', 500000, 'https://ticketbox.vn', NULL),
('M-TP Live Concert',   '2026-11-15', 350000, 'https://ticketbox.vn', NULL),
('Nhạc Hội Mùa Hè',    '2026-10-10', 200000, 'https://ticketbox.vn', NULL);
