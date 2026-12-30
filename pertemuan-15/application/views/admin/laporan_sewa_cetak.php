<?php
// Nama Berkas - application\views\admin\laporan_sewa_cetak.php
// P15 - View Keluaran Cetak Laporan Sewa
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';
$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];
$totalPembayaranSewa = (float) ($total_pembayaran_sewa ?? 0);
$totalDenda = (float) ($total_denda ?? 0);
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatTanggal = static function (string $tanggal): string {
  $nilai = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
  return $nilai && $nilai->format('Y-m-d') === $tanggal ? $nilai->format('d-m-Y') : $tanggal;
};
?>
<style>
  .laporan-cetak {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    background: #fff;
    color: #222;
  }
  .laporan-cetak .judul {
    text-align: center;
    margin-bottom: 20px;
  }
  .laporan-cetak .judul h2 {
    margin: 0 0 6px;
    font-weight: 700;
  }
  .laporan-cetak .periode {
    margin: 14px 0;
  }
  .laporan-cetak .rekap {
    display: flex;
    gap: 24px;
    margin: 16px 0;
  }
  .laporan-cetak .rekap-item {
    flex: 1;
    border: 1px solid #777;
    padding: 10px 14px;
  }
  .laporan-cetak .rekap-item strong {
    display: block;
    margin-top: 5px;
    font-size: 18px;
  }
  .laporan-cetak table {
    width: 100%;
    border-collapse: collapse;
  }
  .laporan-cetak th,
  .laporan-cetak td {
    border: 1px solid #555 !important;
    padding: 6px !important;
    vertical-align: top !important;
}
.laporan-cetak th {
  background: #eee !important;
}
.laporan-cetak .text-right {
  text-align: right;
}
.laporan-cetak .text-center {
  text-align: center;
}
.aksi-cetak {
  text-align: center;
  margin: 20px 0;
}
@page {
  size: A4 landscape;
  margin: 10mm;
}
@media print {
    .main-header,
    .main-sidebar,
    .main-footer,
    .content-header,
    .control-sidebar,
    .no-print,
    .aksi-cetak {
      display: none !important;
    }
    .content-wrapper,
    .content,
    .box,
    .box-body,
    .wrapper {
      margin: 0 !important;
      padding: 0 !important;
      min-height: 0 !important;
      border: 0 !important;
      box-shadow: none !important;
    }
    .content-wrapper {
      margin-left: 0 !important;
    }
    body {
      background: #fff !important;
      font-size: 9px !important;
    }
    .laporan-cetak {
      max-width: none;
      padding: 0;
      font-size: 9px;
    }
    .laporan-cetak .judul {
      margin-bottom: 12px;
    }
    .laporan-cetak .judul h2 {
      font-size: 16px;
    }
    .laporan-cetak .rekap {
      gap: 12px;
        margin: 10px 0;
    }
    .laporan-cetak .rekap-item {
      padding: 6px 9px;
    }
    .laporan-cetak .rekap-item strong {
      font-size: 12px;
    }
    .laporan-cetak th,
    .laporan-cetak td {
      padding: 4px !important;
    }
    .laporan-cetak tr {
      page-break-inside: avoid;
    }
  }
</style>
<div class="content-wrapper">
  <section class="content">
    <div class="box box-default">
      <div class="box-body">
        <div class="laporan-cetak">
          <div class="judul">
            <h2>LAPORAN SEWA KENDARAAN</h2>
            <div>Rekapitulasi transaksi penyewaan kendaraan</div>
          </div>
           <div class="periode">
             <strong>Periode:</strong>
             <?= $e($formatTanggal($filter['tanggal_mulai'])) ?> s.d.
             <?= $e($formatTanggal($filter['tanggal_selesai'])) ?>
           </div>
           <?php if ($errors): ?>
             <div class="alert alert-danger">
               <strong>Laporan belum dapat dicetak.</strong>
               <ul>
                 <?php foreach ($errors as $pesan): ?>
                   <li><?= $e($pesan) ?></li>
                 <?php endforeach; ?>
               </ul>
             </div>
           <?php else: ?>
             <div class="rekap">
               <div class="rekap-item">
                 Total Pembayaran Sewa (Valid)
                 <strong>Rp <?= number_format($totalPembayaranSewa, 0, ',', '.') ?></strong>
               </div>
               <div class="rekap-item">
                 Total Denda
                 <strong>Rp <?= number_format($totalDenda, 0, ',', '.') ?></strong>
               </div>
               <div class="rekap-item">
                 Jumlah Transaksi
                 <strong><?= number_format(count($laporan), 0, ',', '.') ?> transaksi</strong>
               </div>
             </div>
             <?php if ($laporan): ?>
               <table>
                 <thead>
                   <tr>
                     <th style="width: 3%">No.</th>
                     <th>Kode Sewa</th>
                     <th>Penyewa</th>
                     <th>Tanggal Mulai</th>
                     <th>Tanggal Selesai</th>
                     <th>Waktu Ambil</th>
                    <th>Jumlah Kendaraan</th>
                    <th>Status</th>
                    <th>Pembayaran Valid</th>
                    <th>Total Denda</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($laporan as $i => $baris): ?>
                    <tr>
                      <td class="text-center"><?= $i + 1 ?></td>
                      <td><?= $e($baris['kode_sewa'] ?? '') ?></td>
                      <td>
                        <?= $e($baris['nm_lngkp'] ?? '') ?><br>
                        <small><?= $e($baris['user_plg'] ?? '') ?></small>
                      </td>
                      <td><?= $e($baris['tgl_mulai'] ?? '') ?></td>
                      <td><?= $e($baris['tgl_selesai'] ?? '') ?></td>
                      <td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
                      <td class="text-center">
                        <?= number_format((int) ($baris['jumlah_kendaraan'] ?? 0), 0, ',', '.') ?>
                      </td>
                      <td><?= $e($baris['status_sewa'] ?? '') ?></td>
                      <td class="text-right">
                        Rp <?= number_format((float) ($baris['total_pembayaran_valid'] ?? 0), 0, ',', '.')
?>
                       </td>
                       <td class="text-right">
                         Rp <?= number_format((float) ($baris['total_denda'] ?? 0), 0, ',', '.') ?>
                       </td>
                     </tr>
                   <?php endforeach; ?>
                 </tbody>
               </table>
            <?php else: ?>
               <p class="text-center">
                 Tidak terdapat transaksi sewa pada periode yang dipilih.
               </p>
            <?php endif; ?>
          <?php endif; ?>
        </div>
        <div class="aksi-cetak no-print">
          <?php if (!$errors): ?>
            <button type="button" class="btn btn-primary" onclick="window.print()">
              <i class="fa fa-print"></i> Cetak / Simpan sebagai PDF
            </button>
          <?php endif; ?>
           <a href="<?= $e(site_url('admin/laporan/sewa') . '?' . http_build_query($filter)) ?>"
              class="btn btn-default">
              <i class="fa fa-arrow-left"></i> Kembali ke Laporan
           </a>
         </div>
       </div>
    </div>
  </section>
</div>
<?php require APPPATH . '/views/templates/footer.php'; ?>
