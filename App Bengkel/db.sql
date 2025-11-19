-- Struktur Database ServiceReminder+
CREATE DATABASE IF NOT EXISTS service_reminder;
USE service_reminder;

-- Tabel pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  whatsapp VARCHAR(20) NOT NULL,
  kendaraan VARCHAR(50) NOT NULL,
  tanggal_service DATE NOT NULL,
  pesan_custom TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel reminder
CREATE TABLE IF NOT EXISTS reminder (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL,
  jadwal DATE NOT NULL,
  status ENUM('Terkirim','Gagal') DEFAULT 'Terkirim',
  waktu_kirim DATETIME,
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE CASCADE
);
