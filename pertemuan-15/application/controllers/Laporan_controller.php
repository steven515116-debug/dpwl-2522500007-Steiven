<?php
// Nama Berkas - application\controllers\Laporan_controller.php
// P15 - Laporan Sewa dan Keluaran Cetak
require_once APPPATH . 'models/Dasbor_model.php';
class Laporan_controller extends Controller
{
  private Dasbor_model $model;
  public function __construct()
  {
    require_once APPPATH . 'helpers/auth_helper.php';
    $this->model = new Dasbor_model();
  }
  /** Menampilkan laporan sewa berdasarkan filter periode. */
  public function sewa(): void
  {
    require_admin_login();
    $this->wajibMetode('GET');
       $data = $this->ambilDataLaporanSewa();
       $this->view('admin/laporan_sewa', $data + [
         'username' => (string) $_SESSION['admin_username']
       ]);
  }
  /** Menampilkan versi siap cetak dengan filter dan sumber data yang sama. */
  public function cetakSewa(): void
  {
    require_admin_login();
    $this->wajibMetode('GET');
       $data = $this->ambilDataLaporanSewa();
       if ($data['errors'] !== []) {
         http_response_code(400);
         $this->view('admin/laporan_sewa_cetak', $data + [
           'username' => (string) $_SESSION['admin_username']
         ]);
         return;
       }
       $this->view('admin/laporan_sewa_cetak', $data + [
         'username' => (string) $_SESSION['admin_username']
       ]);
  }
  /**
   * Menyiapkan data laporan untuk layar dan cetakan agar filter,
   * rincian transaksi, serta rekapitulasi selalu menggunakan sumber yang sama.
   */
  private function ambilDataLaporanSewa(): array
  {
    $zonaWaktu = new DateTimeZone('Asia/Jakarta');
    $hariIni = new DateTimeImmutable('today', $zonaWaktu);
    $awalBulan = $hariIni->modify('first day of this month');
    $mulaiInput = $_GET['tanggal_mulai'] ?? $awalBulan->format('Y-m-d');
    $selesaiInput = $_GET['tanggal_selesai'] ?? $hariIni->format('Y-m-d');
       $filter = [
          'tanggal_mulai' => is_string($mulaiInput) ? trim($mulaiInput) : '',
          'tanggal_selesai' => is_string($selesaiInput) ? trim($selesaiInput) : ''
       ];
       $tanggalMulai = $this->validasiTanggal($filter['tanggal_mulai']);
       $tanggalSelesai = $this->validasiTanggal($filter['tanggal_selesai']);
    $errors = [];
    if ($tanggalMulai === null) {
      $errors[] = 'Tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.';
    }
    if ($tanggalSelesai === null) {
      $errors[] = 'Tanggal selesai tidak valid. Gunakan format YYYY-MM-DD.';
    }
    if ($tanggalMulai !== null && $tanggalSelesai !== null && $tanggalMulai > $tanggalSelesai) {
      $errors[] = 'Tanggal mulai tidak boleh melebihi tanggal selesai.';
    }
    $laporan = [];
    if ($errors === []) {
      try {
        $laporan = $this->model->getLaporanTransaksi(
          $tanggalMulai->format('Y-m-d'),
          $tanggalSelesai->format('Y-m-d')
        );
      } catch (Throwable $e) {
        error_log('Laporan sewa P15: ' . $e->getMessage());
        $errors[] = 'Laporan sewa gagal diproses. Periksa koneksi dan struktur basis data.';
      }
    }
    // Rekapitulasi dihitung dari baris laporan yang sama.
    $totalPembayaranSewa = 0.0;
    $totalDenda = 0.0;
    if ($errors === []) {
      foreach ($laporan as $baris) {
        $totalPembayaranSewa += (float) ($baris['total_pembayaran_valid'] ?? 0);
        $totalDenda += (float) ($baris['total_denda'] ?? 0);
      }
    }
    return [
       'filter' => $filter,
       'errors' => $errors,
       'laporan' => $laporan,
       'total_pembayaran_sewa' => $totalPembayaranSewa,
       'total_denda' => $totalDenda
    ];
}
private function validasiTanggal(string $nilai): ?DateTimeImmutable
{
  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
    return null;
  }
    $tanggal = DateTimeImmutable::createFromFormat(
       '!Y-m-d',
       $nilai,
       new DateTimeZone('Asia/Jakarta')
    );
    $kesalahan = DateTimeImmutable::getLastErrors();
    if (
      $tanggal === false ||
      ($kesalahan !== false && ($kesalahan['warning_count'] > 0 || $kesalahan['error_count'] > 0)) ||
      $tanggal->format('Y-m-d') !== $nilai
    ) {
      return null;
    }
    return $tanggal;
}
private function wajibMetode(string $metodeDiizinkan): void
{
  $metodeAktif = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
  if ($metodeAktif !== $metodeDiizinkan) {
    http_response_code(405);
             header('Allow: ' . $metodeDiizinkan);
             exit('Method Not Allowed');
         }
     }
}
