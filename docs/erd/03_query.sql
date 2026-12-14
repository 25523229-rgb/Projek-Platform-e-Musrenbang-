-- ============================================================
-- 03_query.sql | Proyek Kelompok (usulan_warga) | PABW SIF302
-- Jalankan setelah 01_skema.sql dan 02_data.sql.
-- Jumlah baris di komentar sesuai data contoh di 02_data.sql.
-- ============================================================

USE usulan_warga;

-- ------------------------------------------------------------
-- Q1
-- Pertanyaan : Usulan apa saja yang sudah disetujui, siapa pengajunya,
--              apa kategorinya, dan di kelurahan mana?
-- Dipakai di : Halaman daftar usulan publik
-- Teknik     : JOIN 4 tabel (usulan, warga, kategori_usulan, kelurahan)
-- Jumlah baris: 4
-- ------------------------------------------------------------
SELECT u.id_usulan, u.deskripsi_usulan, w.nama_lengkap AS pengaju,
       k.nama_kategori, kl.nama_kelurahan
FROM usulan u
JOIN warga w            ON u.nik = w.nik
JOIN kategori_usulan k  ON u.id_kategori = k.id_kategori
JOIN kelurahan kl       ON u.id_kelurahan = kl.id_kelurahan
WHERE u.status_verifikasi = 'disetujui'
ORDER BY u.tanggal_usulan DESC;

-- ------------------------------------------------------------
-- Q2
-- Pertanyaan : Berapa jumlah suara tiap usulan, dari yang terbanyak?
--              Usulan tanpa suara tetap tampil dengan angka 0.
-- Dipakai di : Halaman peringkat usulan
-- Teknik     : LEFT JOIN + GROUP BY + COUNT(kolom)
-- Jumlah baris: 8
-- ------------------------------------------------------------
SELECT u.id_usulan, u.deskripsi_usulan, COUNT(v.id_voting) AS jumlah_suara
FROM usulan u
LEFT JOIN voting v ON u.id_usulan = v.id_usulan
GROUP BY u.id_usulan, u.deskripsi_usulan
ORDER BY jumlah_suara DESC, u.id_usulan;

-- ------------------------------------------------------------
-- Q3
-- Pertanyaan : Usulan mana yang belum mendapat suara sama sekali?
-- Dipakai di : Dashboard operator (usulan sepi dukungan)
-- Teknik     : LEFT JOIN + IS NULL
-- Jumlah baris: 2
-- ------------------------------------------------------------
SELECT u.id_usulan, u.deskripsi_usulan, u.status_verifikasi
FROM usulan u
LEFT JOIN voting v ON u.id_usulan = v.id_usulan
WHERE v.id_voting IS NULL;

-- ------------------------------------------------------------
-- Q4
-- Pertanyaan : Kategori mana yang punya minimal 2 usulan, berapa usulan
--              dan total estimasi anggarannya?
-- Dipakai di : Halaman statistik per kategori
-- Teknik     : GROUP BY + HAVING + SUM (NULL diabaikan)
-- Jumlah baris: 3
-- ------------------------------------------------------------
SELECT k.nama_kategori, COUNT(*) AS jumlah_usulan,
       SUM(u.estimasi_anggaran) AS total_anggaran
FROM usulan u
JOIN kategori_usulan k ON u.id_kategori = k.id_kategori
GROUP BY k.id_kategori, k.nama_kategori
HAVING COUNT(*) >= 2
ORDER BY jumlah_usulan DESC;

-- ------------------------------------------------------------
-- Q5
-- Pertanyaan : Usulan mana yang estimasi anggarannya di atas rata-rata?
-- Dipakai di : Halaman prioritas anggaran (operator)
-- Teknik     : Subquery skalar di WHERE
-- Jumlah baris: 2
-- ------------------------------------------------------------
SELECT id_usulan, deskripsi_usulan, estimasi_anggaran
FROM usulan
WHERE estimasi_anggaran > (SELECT AVG(estimasi_anggaran) FROM usulan);

-- ------------------------------------------------------------
-- Q6
-- Pertanyaan : Warga mana yang belum pernah memberi suara?
-- Dipakai di : Halaman pengingat partisipasi warga
-- Teknik     : LEFT JOIN + IS NULL (dengan JOIN kelurahan)
-- Jumlah baris: 1
-- ------------------------------------------------------------
SELECT w.nik, w.nama_lengkap, kl.nama_kelurahan
FROM warga w
JOIN kelurahan kl ON w.id_kelurahan = kl.id_kelurahan
LEFT JOIN voting v ON w.nik = v.nik
WHERE v.id_voting IS NULL;

-- ------------------------------------------------------------
-- Q7
-- Pertanyaan : Berapa usulan yang sudah diverifikasi tiap operator?
--              Operator yang belum memverifikasi tetap tampil dengan 0.
-- Dipakai di : Halaman kinerja operator
-- Teknik     : LEFT JOIN + GROUP BY
-- Jumlah baris: 5
-- ------------------------------------------------------------
SELECT o.nama_operator, COUNT(u.id_usulan) AS jumlah_diverifikasi
FROM `operator` o
LEFT JOIN usulan u ON o.id_operator = u.id_operator
GROUP BY o.id_operator, o.nama_operator
ORDER BY jumlah_diverifikasi DESC, o.nama_operator;

-- ------------------------------------------------------------
-- Q8  (jalur uji ERD: voting -> warga -> kelurahan)
-- Pertanyaan : Siapa saja yang memberi suara pada usulan 1, dari kelurahan
--              mana, dan apakah suaranya sudah terverifikasi OTP?
-- Dipakai di : Halaman detail usulan (daftar pendukung)
-- Teknik     : JOIN 3 tabel (voting, warga, kelurahan)
-- Jumlah baris: 5
-- ------------------------------------------------------------
SELECT w.nama_lengkap, kl.nama_kelurahan, v.status_otp
FROM voting v
JOIN warga w      ON v.nik = w.nik
JOIN kelurahan kl ON w.id_kelurahan = kl.id_kelurahan
WHERE v.id_usulan = 1
ORDER BY w.nama_lengkap;
