-- ============================================================
-- 01_skema.sql | Proyek Kelompok (ERD P19) | PABW SIF302
-- MySQL 8.0.16+ (CHECK ditegakkan mulai versi ini)
-- Dijalankan dari basis data kosong, tanpa galat.
-- ============================================================

CREATE DATABASE IF NOT EXISTS usulan_warga DEFAULT CHARACTER SET utf8mb4;
USE usulan_warga;

-- Bersihkan bila dijalankan ulang (anak dulu, induk belakangan)
DROP TABLE IF EXISTS voting;
DROP TABLE IF EXISTS usulan;
DROP TABLE IF EXISTS `operator`;
DROP TABLE IF EXISTS warga;
DROP TABLE IF EXISTS kategori_usulan;
DROP TABLE IF EXISTS kelurahan;

-- 1. kelurahan
CREATE TABLE kelurahan (
  id_kelurahan   INT          NOT NULL AUTO_INCREMENT,
  nama_kelurahan VARCHAR(100) NOT NULL,
  kode_wilayah   VARCHAR(20)  NOT NULL,
  PRIMARY KEY (id_kelurahan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. kategori_usulan
CREATE TABLE kategori_usulan (
  id_kategori   INT         NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(50) NOT NULL,
  PRIMARY KEY (id_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. warga  (Kelurahan 1 : N Warga, total)
CREATE TABLE warga (
  nik                   VARCHAR(16)  NOT NULL,
  nama_lengkap          VARCHAR(100) NOT NULL,
  no_whatsapp           VARCHAR(20)  NOT NULL,
  status_verifikasi_otp TINYINT(1)   NOT NULL DEFAULT 0,  -- 0 = belum, 1 = terverifikasi
  tanggal_dukungan      DATE         NULL,
  id_kelurahan          INT          NOT NULL,
  PRIMARY KEY (nik),
  CONSTRAINT uq_warga_whatsapp UNIQUE (no_whatsapp),
  CONSTRAINT chk_warga_status_otp CHECK (status_verifikasi_otp IN (0, 1)),
  CONSTRAINT fk_warga_kelurahan
    FOREIGN KEY (id_kelurahan) REFERENCES kelurahan(id_kelurahan)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. operator  (Kelurahan 1 : N Operator, total)
CREATE TABLE `operator` (
  id_operator   INT          NOT NULL AUTO_INCREMENT,
  nama_operator VARCHAR(100) NOT NULL,
  email         VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  peran         VARCHAR(30)  NOT NULL,
  id_kelurahan  INT          NOT NULL,
  PRIMARY KEY (id_operator),
  CONSTRAINT uq_operator_email UNIQUE (email),
  CONSTRAINT fk_operator_kelurahan
    FOREIGN KEY (id_kelurahan) REFERENCES kelurahan(id_kelurahan)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. usulan  (4 relasi 1:N; id_operator boleh NULL = belum diverifikasi)
CREATE TABLE usulan (
  id_usulan         INT           NOT NULL AUTO_INCREMENT,
  deskripsi_usulan  TEXT          NOT NULL,
  lokasi_detail     VARCHAR(200)  NOT NULL,
  estimasi_anggaran DECIMAL(15,2) NULL,
  status_verifikasi VARCHAR(20)   NOT NULL DEFAULT 'menunggu',
  tanggal_usulan    DATE          NOT NULL,
  tanggal_verifikasi DATE         NULL,
  nik               VARCHAR(16)   NOT NULL,   -- warga pengaju
  id_kelurahan      INT           NOT NULL,   -- wilayah usulan
  id_kategori       INT           NOT NULL,
  id_operator       INT           NULL,       -- operator pemverifikasi
  PRIMARY KEY (id_usulan),
  CONSTRAINT chk_usulan_anggaran CHECK (estimasi_anggaran >= 0),
  CONSTRAINT chk_usulan_status CHECK (status_verifikasi IN ('menunggu', 'disetujui', 'ditolak')),
  CONSTRAINT chk_usulan_tgl_verifikasi CHECK (tanggal_verifikasi IS NULL OR tanggal_verifikasi >= tanggal_usulan),
  CONSTRAINT fk_usulan_warga
    FOREIGN KEY (nik) REFERENCES warga(nik)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_usulan_kelurahan
    FOREIGN KEY (id_kelurahan) REFERENCES kelurahan(id_kelurahan)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_usulan_kategori
    FOREIGN KEY (id_kategori) REFERENCES kategori_usulan(id_kategori)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_usulan_operator
    FOREIGN KEY (id_operator) REFERENCES `operator`(id_operator)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. voting  (Warga 1 : N Voting, Usulan 1 : N Voting, keduanya total)
CREATE TABLE voting (
  id_voting  INT         NOT NULL AUTO_INCREMENT,
  status_otp TINYINT(1)  NOT NULL DEFAULT 0,  -- 0 = belum, 1 = terverifikasi
  nik        VARCHAR(16) NOT NULL,
  id_usulan  INT         NOT NULL,
  PRIMARY KEY (id_voting),
  CONSTRAINT uq_voting_nik_usulan UNIQUE (nik, id_usulan),  -- satu warga satu suara per usulan
  CONSTRAINT chk_voting_status_otp CHECK (status_otp IN (0, 1)),
  CONSTRAINT fk_voting_warga
    FOREIGN KEY (nik) REFERENCES warga(nik)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_voting_usulan
    FOREIGN KEY (id_usulan) REFERENCES usulan(id_usulan)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pemeriksaan: SHOW TABLES;  (harus 6 tabel)
