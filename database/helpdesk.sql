-- Database aplikasi Helpdesk Tiket (MySQL 8 / MariaDB 10.4+)
CREATE DATABASE IF NOT EXISTS helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE helpdesk;

CREATE TABLE admins (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tickets (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    judul      VARCHAR(150) NOT NULL,
    kategori   ENUM('Teknis','Tagihan','Akun','Lainnya') NOT NULL,
    keluhan    TEXT NOT NULL,
    status     ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tickets_user (user_id, id),
    INDEX idx_tickets_status (status, id),
    CONSTRAINT fk_tickets_user FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB;

-- Pengirim tanggapan adalah admin ATAU pelanggan, tidak boleh keduanya / kosong.
CREATE TABLE ticket_replies (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ticket_id  INT UNSIGNED NOT NULL,
    admin_id   INT UNSIGNED NULL,
    user_id    INT UNSIGNED NULL,
    pesan      TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_replies_ticket FOREIGN KEY (ticket_id) REFERENCES tickets (id),
    CONSTRAINT fk_replies_admin  FOREIGN KEY (admin_id)  REFERENCES admins (id),
    CONSTRAINT fk_replies_user   FOREIGN KEY (user_id)   REFERENCES users (id),
    CONSTRAINT chk_replies_pengirim CHECK ((admin_id IS NULL) <> (user_id IS NULL))
) ENGINE=InnoDB;

-- Riwayat perubahan status: siapa mengubah apa, dan kapan.
CREATE TABLE ticket_status_logs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ticket_id   INT UNSIGNED NOT NULL,
    admin_id    INT UNSIGNED NOT NULL,
    status_lama ENUM('Baru','Diproses','Selesai') NOT NULL,
    status_baru ENUM('Baru','Diproses','Selesai') NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_ticket FOREIGN KEY (ticket_id) REFERENCES tickets (id),
    CONSTRAINT fk_logs_admin  FOREIGN KEY (admin_id)  REFERENCES admins (id)
) ENGINE=InnoDB;

-- Akun demo. Password: admin123 (admin) dan user12345 (pelanggan).
INSERT INTO admins (nama, email, password) VALUES
('Admin Helpdesk', 'admin@helpdesk.test', '$2y$12$bPmUNdmTNcAJIgbKVjn6Z.JowhLqSGxzdGlftoPcwyBKRpjKVmJre');
INSERT INTO users (nama, email, password) VALUES
('M Ilham Ramadhani', 'dhani@helpdesk.test', '$2y$12$oLaZxipVzJfvCFB/kehcxObcG8bilFY0bEIZ9D.grXlUvpa5j6xYO');
INSERT INTO tickets (user_id, judul, kategori, keluhan) VALUES
(1, 'Tidak bisa mengunduh invoice', 'Tagihan', 'Tombol unduh invoice tidak merespons saat diklik.');
