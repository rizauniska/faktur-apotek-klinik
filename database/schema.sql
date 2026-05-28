CREATE DATABASE IF NOT EXISTS faktur_apotek CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faktur_apotek;

DROP TABLE IF EXISTS faktur;
DROP TABLE IF EXISTS pbf;

CREATE TABLE pbf (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_pbf VARCHAR(150) NOT NULL,
  kontak VARCHAR(100) DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  default_tempo_hari INT NOT NULL DEFAULT 30,
  catatan TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE faktur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pbf_id INT NOT NULL,
  nomor_faktur VARCHAR(100) NOT NULL,
  tanggal_faktur DATE NOT NULL,
  tempo_hari INT NOT NULL,
  tanggal_jatuh_tempo DATE NOT NULL,
  total_tagihan DECIMAL(15,2) NOT NULL DEFAULT 0,
  status_pembayaran ENUM('Belum Lunas', 'Lunas') NOT NULL DEFAULT 'Belum Lunas',
  tanggal_bayar DATE DEFAULT NULL,
  catatan TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_faktur_pbf FOREIGN KEY (pbf_id) REFERENCES pbf(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

INSERT INTO pbf (nama_pbf, kontak, alamat, default_tempo_hari, catatan) VALUES
('Contoh PBF Enseval', '', '', 30, 'Data contoh, boleh dihapus'),
('Contoh PBF AAM', '', '', 21, 'Data contoh, boleh dihapus');
