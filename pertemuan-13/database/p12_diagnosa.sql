-- P12 - Diagnosis "pengembalian tidak bisa". Jalankan di phpMyAdmin pada basis data proyek.
-- Semua query di bawah hanya MEMBACA data, kecuali bagian 5 (opsional, ada penjelasan).

-- 1) Kolom stts_blk harus memuat: enum('normal','terlambat','rusak'). Jika tidak, jalankan p12_stts_blk.sql.
SHOW COLUMNS FROM t_kembali LIKE 'stts_blk';

-- 2) Status semua transaksi. Daftar Pengembalian hanya menampilkan yang berstatus 'lunas'.
SELECT status_sewa, COUNT(*) AS jumlah FROM t_sewa GROUP BY status_sewa;

-- 3) Transaksi yang memenuhi syarat daftar pengembalian (hasil harus sama dengan isi halaman daftar).
SELECT s.kode_sewa, s.status_sewa, b.kode_bayar
FROM t_sewa s
INNER JOIN t_bayar b ON b.kode_sewa = s.kode_sewa AND b.jns_byr = 'pelunasan' AND b.sttus_byr = 'valid'
WHERE s.status_sewa = 'lunas'
  AND EXISTS (SELECT 1 FROM t_bayar dp WHERE dp.kode_sewa = s.kode_sewa AND dp.jns_byr = 'dp' AND dp.sttus_byr = 'valid')
  AND NOT EXISTS (SELECT 1 FROM t_kembali k WHERE k.kode_bayar = b.kode_bayar);

-- 4) Mengapa sebuah transaksi tidak muncul? Ganti kode sewa lalu lihat statusnya dan pembayarannya.
-- SELECT s.kode_sewa, s.status_sewa, b.jns_byr, b.sttus_byr, b.kode_bayar
-- FROM t_sewa s LEFT JOIN t_bayar b ON b.kode_sewa = s.kode_sewa
-- WHERE s.kode_sewa = 'INV/20261126/01';

-- 5) OPSIONAL - hanya untuk menyiapkan DATA UJI di komputer sendiri (bukan bagian fitur aplikasi).
-- Jika sebuah transaksi sudah punya DP valid dan pelunasan valid tetapi statusnya 'aktif'
-- (karena sudah diserahterimakan pada P11), kembalikan ke 'lunas' agar bisa diuji pada P12.
-- Ganti kode sewa, jalankan, lalu cek lagi query nomor 3.
-- UPDATE t_sewa SET status_sewa = 'lunas'
-- WHERE kode_sewa = 'INV/20261126/01' AND status_sewa = 'aktif'
--   AND EXISTS (SELECT 1 FROM t_bayar WHERE kode_sewa = t_sewa.kode_sewa AND jns_byr = 'dp' AND sttus_byr = 'valid')
--   AND EXISTS (SELECT 1 FROM t_bayar WHERE kode_sewa = t_sewa.kode_sewa AND jns_byr = 'pelunasan' AND sttus_byr = 'valid');
