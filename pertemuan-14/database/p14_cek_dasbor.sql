-- P14 - Query bantu pemeriksaan Dasbor Analitik dan Laporan Sewa (HANYA MEMBACA DATA).
-- Jalankan melalui phpMyAdmin (tab SQL) pada basis data proyek. Tidak mengubah struktur tabel.
-- Ganti periode pada baris SET sesuai periode yang dipilih pada halaman dasbor/laporan.
SET @mulai = '2026-12-01';
SET @selesai = '2026-12-17';

-- 1) Enam indikator dasbor (harus sama dengan kartu pada halaman Dasbor Analitik).
SELECT
  (SELECT COUNT(*) FROM t_sewa WHERE tgl_mulai BETWEEN @mulai AND @selesai) AS total_transaksi,
  (SELECT COUNT(*) FROM t_pilih tp INNER JOIN t_sewa s ON s.kode_sewa = tp.kode_sewa
    WHERE s.tgl_mulai BETWEEN @mulai AND @selesai) AS total_kendaraan_disewa,
  (SELECT COUNT(*) FROM t_bayar WHERE sttus_byr = 'valid'
    AND tgl_wkt_byr >= @mulai AND tgl_wkt_byr < DATE_ADD(@selesai, INTERVAL 1 DAY)) AS total_pembayaran_valid,
  (SELECT COALESCE(SUM(nominal), 0) FROM t_bayar WHERE sttus_byr = 'valid'
    AND tgl_wkt_byr >= @mulai AND tgl_wkt_byr < DATE_ADD(@selesai, INTERVAL 1 DAY)) AS nominal_pembayaran_valid,
  (SELECT COUNT(*) FROM t_sewa WHERE status_sewa = 'selesai'
    AND tgl_mulai BETWEEN @mulai AND @selesai) AS total_transaksi_selesai,
  (SELECT COUNT(*) FROM t_denda d
    INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali
    INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar
    INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
    WHERE s.tgl_mulai BETWEEN @mulai AND @selesai) AS total_denda;

-- 2) Data grafik Doughnut: jumlah transaksi per status_sewa.
SELECT status_sewa, COUNT(*) AS jumlah FROM t_sewa
WHERE tgl_mulai BETWEEN @mulai AND @selesai GROUP BY status_sewa ORDER BY status_sewa;

-- 3) Harus KOSONG: kode_sewa ganda pada laporan (satu baris per transaksi).
SELECT s.kode_sewa, COUNT(*) AS jumlah_baris
FROM t_sewa s INNER JOIN t_penyewa p ON p.user_plg = s.user_plg
WHERE s.tgl_mulai BETWEEN @mulai AND @selesai
GROUP BY s.kode_sewa HAVING COUNT(*) > 1;

-- 4) Harus KOSONG: transaksi yang tidak punya pasangan di t_penyewa (hilang dari laporan karena INNER JOIN).
SELECT s.kode_sewa, s.user_plg FROM t_sewa s
LEFT JOIN t_penyewa p ON p.user_plg = s.user_plg
WHERE p.user_plg IS NULL AND s.tgl_mulai BETWEEN @mulai AND @selesai;

-- 5) Pembanding Laporan Sewa: total pembayaran valid dan total denda per transaksi (tanpa penggandaan JOIN).
SELECT s.kode_sewa,
  (SELECT COUNT(*) FROM t_pilih tp WHERE tp.kode_sewa = s.kode_sewa) AS jumlah_kendaraan,
  (SELECT COALESCE(SUM(b.nominal), 0) FROM t_bayar b WHERE b.kode_sewa = s.kode_sewa AND b.sttus_byr = 'valid') AS pembayaran_valid,
  (SELECT COALESCE(SUM(d.telat_jam * d.tarif_per_jam), 0) FROM t_denda d
     INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali
     INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar
     WHERE b.kode_sewa = s.kode_sewa) AS total_denda
FROM t_sewa s
WHERE s.tgl_mulai BETWEEN @mulai AND @selesai
ORDER BY s.tgl_mulai DESC, s.kode_sewa DESC;
