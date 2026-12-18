CREATE DATABASE IF NOT EXISTS ql_tailieu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_shop;

CREATE TABLE IF NOT EXISTS Tai_lieu (
  Ma_TL VARCHAR(20) NOT NULL PRIMARY KEY,
  Ten_TL VARCHAR(255) NOT NULL,
  Ngay_XB DATE NOT NULL,
  Tac_Gia VARCHAR(150) NOT NULL,
  Gia INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO Tai_lieu (Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia) VALUES
('TL01', 'Phát triển ứng dụng hướng dịch vụ', '2025-05-10', 'Nguyễn Văn An', 120000),
('TL02', 'Lập trình PHP và RESTful API', '2025-08-20', 'Trần Thị Bình', 150000),
('TL03', 'Kiến trúc Microservices thực chiến', '2026-01-15', 'Lê Văn Cường', 210000);
