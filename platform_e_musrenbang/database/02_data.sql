-- ============================================================
-- 02_data.sql | Proyek Kelompok (usulan_warga) | PABW SIF302
-- Jalankan SETELAH 01_skema.sql, pada basis data yang masih kosong.
-- Urutan INSERT: induk dulu, anak belakangan (hindari ERROR 1452).
-- ============================================================

USE usulan_warga;

-- 1. kelurahan (5 baris; id 5 sengaja belum punya warga dan usulan)
INSERT INTO kelurahan (id_kelurahan, nama_kelurahan, kode_wilayah) VALUES
(1, 'Giwangan', '34.71.13.1001'),
(2, 'Sorosutan', '34.71.13.1002'),
(3, 'Pandeyan', '34.71.13.1003'),
(4, 'Warungboto', '34.71.13.1004'),
(5, 'Muja Muju', '34.71.13.1005');

-- 2. kategori_usulan (5 baris; id 5 sengaja belum dipakai usulan mana pun)
INSERT INTO kategori_usulan (id_kategori, nama_kategori) VALUES
 (1, 'Infrastruktur'),
 (2, 'Kebersihan'),
 (3, 'Keamanan'),
 (4, 'Kesehatan'),
 (5, 'Pendidikan');

-- 3. operator (5 baris; id 4 dan 5 sengaja belum memverifikasi usulan)
INSERT INTO `operator` (id_operator, nama_operator, email, password_hash, peran, id_kelurahan) VALUES
 (1, 'Agus Prasetyo',  'agus@kelurahan.id', '$2y$10$9tirRybNVdvkh/VyJTt8IOqeJ2H5USCHfUvXR2Tr7TzPjbn76tXsy',    'admin',       1),
 (2, 'Maya Sari',      'maya@kelurahan.id', '$2y$10$9tirRybNVdvkh/VyJTt8IOqeJ2H5USCHfUvXR2Tr7TzPjbn76tXsy',    'verifikator', 2),
 (3, 'Hendra Wijaya',  'hendra@kelurahan.id', '$2y$10$9tirRybNVdvkh/VyJTt8IOqeJ2H5USCHfUvXR2Tr7TzPjbn76tXsy',  'verifikator', 3),
 (4, 'Lestari Dewi',   'lestari@kelurahan.id', '$2y$10$9tirRybNVdvkh/VyJTt8IOqeJ2H5USCHfUvXR2Tr7TzPjbn76tXsy', 'verifikator', 4),
 (5, 'Bagas Nugroho',  'bagas@kelurahan.id', '$2y$10$9tirRybNVdvkh/VyJTt8IOqeJ2H5USCHfUvXR2Tr7TzPjbn76tXsy',   'verifikator', 5);

-- 4. warga (8 baris; tanggal_dukungan NULL = belum pernah mendukung;
--           Nur Hidayah sengaja belum pernah mengusulkan maupun memilih)
INSERT INTO warga (nik, nama_lengkap, no_whatsapp, status_verifikasi_otp, tanggal_dukungan, id_kelurahan) VALUES
 ('3404010101900001', 'Budi Santoso',  '081200010001', 1, '2026-09-05', 1),
 ('3404010202920002', 'Siti Aminah',   '081200010002', 1, '2026-09-07', 1),
 ('3404020303950003', 'Rudi Hartono',  '081200010003', 1, '2026-09-12', 2),
 ('3404020404880004', 'Dewi Lestari',  '081200010004', 1, NULL,         2),
 ('3404030505900005', 'Ahmad Fauzi',   '081200010005', 1, '2026-10-01', 3),
 ('3404030606930006', 'Rina Marlina',  '081200010006', 0, NULL,         3),
 ('3404040707910007', 'Joko Susilo',   '081200010007', 1, '2026-10-10', 4),
 ('3404040808960008', 'Nur Hidayah',   '081200010008', 0, NULL,         4);

-- 5. usulan (8 baris; id_operator dan tanggal_verifikasi NULL = masih menunggu;
--            estimasi_anggaran NULL = belum dihitung)
INSERT INTO usulan (id_usulan, deskripsi_usulan, lokasi_detail, estimasi_anggaran,
                    status_verifikasi, tanggal_usulan, tanggal_verifikasi,
                    nik, id_kelurahan, id_kategori, id_operator) VALUES
 (1, 'Perbaikan jalan berlubang di Jl. Kaliurang',   'Jl. Kaliurang km 7',   25000000.00, 'disetujui', '2026-09-10', '2026-09-15', '3404010101900001', 1, 1, 1),
 (2, 'Pengadaan tempat sampah terpilah di taman',    'Taman RW 04',           8500000.00, 'disetujui', '2026-09-20', '2026-09-25', '3404010202920002', 1, 2, 1),
 (3, 'Penambahan lampu penerangan jalan',            'Gang Melati RT 03',    12000000.00, 'disetujui', '2026-10-02', '2026-10-06', '3404020303950003', 2, 3, 2),
 (4, 'Posyandu keliling untuk lansia',               'Balai RW 02',                  NULL, 'menunggu', '2026-10-15', NULL,         '3404020404880004', 2, 4, NULL),
 (5, 'Pembangunan saluran drainase',                 'Jl. Anggrek RT 05',    40000000.00, 'ditolak',   '2026-10-05', '2026-10-12', '3404030505900005', 3, 1, 3),
 (6, 'Pos ronda dan CCTV lingkungan',                'Perempatan Jl. Mawar', 15000000.00, 'menunggu',  '2026-11-03', NULL,         '3404040707910007', 4, 3, NULL),
 (7, 'Bank sampah tingkat RW',                       'Balai RW 07',           5000000.00, 'disetujui', '2026-11-05', '2026-11-09', '3404030505900005', 3, 2, 3),
 (8, 'Perbaikan trotoar depan pasar',                'Jl. Pasar Lama',               NULL, 'menunggu', '2026-11-20', NULL,         '3404040707910007', 4, 1, NULL);

-- 6. voting (13 baris; usulan 5 dan 8 sengaja belum punya suara;
--            status_otp = 0 berarti suara belum terverifikasi)
INSERT INTO voting (id_voting, status_otp, nik, id_usulan) VALUES
 ( 1, 1, '3404010101900001', 1),
 ( 2, 1, '3404010202920002', 1),
 ( 3, 1, '3404020303950003', 1),
 ( 4, 1, '3404030505900005', 1),
 ( 5, 0, '3404030606930006', 1),
 ( 6, 1, '3404010101900001', 2),
 ( 7, 1, '3404010202920002', 2),
 ( 8, 1, '3404020303950003', 3),
 ( 9, 1, '3404020404880004', 3),
 (10, 1, '3404040707910007', 3),
 (11, 1, '3404020404880004', 4),
 (12, 0, '3404040707910007', 6),
 (13, 1, '3404030505900005', 7);
