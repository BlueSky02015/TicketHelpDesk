-- ============================================
-- Helpdesk Ticket - Database Export
-- ============================================

CREATE DATABASE IF NOT EXISTS helpdesk_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE helpdesk_db;

-- --------------------------------------------
-- Table: tickets
-- --------------------------------------------
DROP TABLE IF EXISTS tickets;

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject VARCHAR(255) NOT NULL,
    category ENUM('Hardware', 'Software', 'Network', 'Others') NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Open', 'In Progress', 'Closed') NOT NULL DEFAULT 'Open',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Sample data (optional, boleh dihapus)
-- --------------------------------------------
INSERT INTO tickets (subject, category, description, status, created_at) VALUES
('Laptop tidak bisa menyala', 'Hardware', 'Laptop tidak merespon saat tombol power ditekan.', 'Open', NOW()),
('Aplikasi absensi error saat login', 'Software', 'Muncul pesan error 500 saat mencoba login ke aplikasi absensi.', 'In Progress', NOW()),
('Koneksi wifi kantor lambat', 'Network', 'Kecepatan internet menurun drastis sejak pagi hari.', 'Open', NOW()),
('Reset password email', 'Others', 'Lupa password email perusahaan dan butuh reset.', 'Closed', NOW());
