-- Chạy trong phpMyAdmin > SQL hoặc Import.
CREATE DATABASE IF NOT EXISTS online_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_shop;

CREATE TABLE IF NOT EXISTS nguoi_dung (
 username VARCHAR(20) NOT NULL PRIMARY KEY,
 password VARCHAR(255) NOT NULL,
 hoten VARCHAR(50) NOT NULL,
 gioitinh TINYINT(1) NOT NULL,
 quocgia VARCHAR(30) NOT NULL,
 hinhdaidien TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin (
 useradmin VARCHAR(20) NOT NULL PRIMARY KEY,
 passadmin TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS loai (
 maloai VARCHAR(5) NOT NULL PRIMARY KEY,
 tenloai VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng Tai_lieu thay thế cho bảng sach cũ
CREATE TABLE IF NOT EXISTS Tai_lieu (
 Ma_TL VARCHAR(20) NOT NULL PRIMARY KEY,
 Ten_TL VARCHAR(255) NOT NULL,
 Ngay_XB DATE NOT NULL,
 Tac_Gia VARCHAR(150) NOT NULL,
 Gia INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO loai (maloai, tenloai) VALUES
('ML001', 'Công nghệ thông tin'),
('ML002', 'Kinh tế'),
('ML003', 'Du lịch'),
('ML004', 'Văn học'),
('ML005', 'Phát triển bản thân');

-- 3 mẫu dữ liệu cho bảng Tai_lieu
INSERT IGNORE INTO Tai_lieu (Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia) VALUES
('TL01', 'Phát triển ứng dụng hướng dịch vụ', '2025-05-10', 'Nguyễn Văn An', 120000),
('TL02', 'Lập trình PHP và RESTful API', '2025-08-20', 'Trần Thị Bình', 150000),
('TL03', 'Kiến trúc Microservices thực chiến', '2026-01-15', 'Lê Văn Cường', 210000);
