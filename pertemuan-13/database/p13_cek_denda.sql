-- P13 - Query bantu pemeriksaan denda dan riwayat transaksi (HANYA MEMBACA DATA).
-- Jalankan melalui phpMyAdmin (tab SQL) pada basis data proyek. Tidak mengubah struktur tabel.
-- USE db_dpwl_nama123;

-- 1) Struktur t_denda (harus memuat kode_denda, telat_jam, tarif_per_jam, kode_kembali).
SHOW COLUMNS FROM t_denda;

-- 2) Harus KOSONG: satu pengembalian memiliki lebih dari satu denda.
SELECT kode_kembali, COUNT(*) AS jumlah FROM t_denda GROUP BY kode_kembali HAVING COUNT(*) > 1;

-- 3) Harus KOSONG: kode denda tidak sesuai format FINE/YYYYMMDD/N.
SELECT kode_denda FROM t_denda WHERE kode_denda NOT REGEXP '^FINE/[0-9]{8}/[1-9]$';

-- 4) Harus KOSONG: denda tercatat tetapi pengembalian bukan 'terlambat'.
SELECT d.kode_denda, k.stts_blk FROM t_denda d
INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali WHERE k.stts_blk <> 'terlambat';

-- 5) Harus KOSONG: transaksi yang sudah didenda tetapi status_sewa belum 'selesai'.
SELECT s.kode_sewa, s.status_sewa FROM t_denda d
INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali
INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar
INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa WHERE s.status_sewa <> 'selesai';

-- 6) Harus KOSONG: kendaraan pada transaksi yang sudah didenda belum berstatus 'tersedia'.
SELECT s.kode_sewa, m.no_plat, m.status_unit FROM t_denda d
INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali
INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar
INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
INNER JOIN t_pilih p ON p.kode_sewa = s.kode_sewa
INNER JOIN t_mobil m ON m.no_plat = p.no_plat WHERE m.status_unit <> 'tersedia';

-- 7) Daftar siap didenda (harus sama dengan halaman Denda Keterlambatan, tabel pertama).
SELECT k.kode_kembali, s.kode_sewa, k.tgl_wkt_blk FROM t_kembali k
INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar AND b.jns_byr = 'pelunasan' AND b.sttus_byr = 'valid'
INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa AND s.status_sewa = 'lunas'
LEFT JOIN t_denda d ON d.kode_kembali = k.kode_kembali
WHERE k.stts_blk = 'terlambat' AND d.kode_denda IS NULL;

-- 8) Total denda per transaksi (dihitung, tidak disimpan di kolom).
SELECT d.kode_denda, d.telat_jam, d.tarif_per_jam, (d.telat_jam * d.tarif_per_jam) AS total_denda FROM t_denda d ORDER BY d.kode_denda;
