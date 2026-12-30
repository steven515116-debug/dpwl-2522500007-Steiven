-- P12 - Menyesuaikan kolom stts_blk pada t_kembali agar memuat tiga kondisi pengembalian.
-- Jalankan SATU kali melalui phpMyAdmin (tab SQL) pada basis data proyek. Backup terlebih dahulu.
-- USE db_dpwl_nama123;

-- 1) Periksa kondisi awal.
SHOW COLUMNS FROM t_kembali LIKE 'stts_blk';

-- 2) Ubah definisi kolom (tidak menambah kolom baru dan tidak mengubah nama kolom).
ALTER TABLE t_kembali
MODIFY COLUMN stts_blk
ENUM('normal', 'terlambat', 'rusak')
COLLATE utf8mb4_unicode_520_ci
NOT NULL DEFAULT 'normal';

-- 3) Verifikasi: harus memuat normal, terlambat, rusak; NOT NULL; default normal.
SHOW COLUMNS FROM t_kembali LIKE 'stts_blk';

-- ---------------------------------------------------------------
-- Query bantu pengujian P12 (hanya membaca data)
-- ---------------------------------------------------------------
-- A) Harus KOSONG: satu pembayaran pelunasan dipakai lebih dari satu pengembalian.
SELECT kode_bayar, COUNT(*) AS jumlah
FROM t_kembali GROUP BY kode_bayar HAVING COUNT(*) > 1;

-- B) Harus KOSONG: kode_kembali tidak sesuai format RET/YYYYMMDD/NN.
SELECT kode_kembali FROM t_kembali
WHERE kode_kembali NOT REGEXP '^RET/[0-9]{8}/[0-9]{2}$';

-- C) Harus KOSONG: pengembalian normal/rusak tetapi transaksi belum selesai,
--    atau pengembalian terlambat tetapi transaksi bukan lunas.
SELECT k.kode_kembali, k.stts_blk, s.kode_sewa, s.status_sewa
FROM t_kembali k
INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar
INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
WHERE (k.stts_blk IN ('normal','rusak') AND s.status_sewa <> 'selesai')
   OR (k.stts_blk = 'terlambat' AND s.status_sewa <> 'lunas');

-- D) Status kendaraan setiap pengembalian (periksa: rusak -> tidaktersedia; lainnya -> tersedia).
SELECT k.kode_kembali, k.stts_blk, s.kode_sewa, m.no_plat, m.status_unit
FROM t_kembali k
INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar
INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
INNER JOIN t_pilih p ON p.kode_sewa = s.kode_sewa
INNER JOIN t_mobil m ON m.no_plat = p.no_plat
ORDER BY k.kode_kembali, m.no_plat;
