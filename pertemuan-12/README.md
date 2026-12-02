# P11 – Pemenuhan atau Penyerahan Objek Transaksi dengan MVC

## A. Dokumentasi Persiapan Baseline P10

### A.1. Workspace dan Artefak P10
Artefak P10 (`dpwl-2522500007-P10.zip`) dijadikan dasar pengembangan P11 di workspace `dpwl-2522500007\`. Pengembangan dilakukan secara kumulatif dengan mempertahankan struktur dan fitur aplikasi sebelumnya. `base_url` pada `application\config\config.php` (`http://localhost/dpwl-2522500007/`) sudah sesuai dengan nama folder workspace.

### A.2. Struktur Aplikasi dan Basis Data
Struktur homemade MVC (`application\controllers`, `models`, `views`, `config`, `helpers`, serta `system\core`) telah diperiksa dan lengkap. Tabel yang digunakan P11 meliputi `t_sewa`, `t_pilih`, `t_mobil`, `t_bayar`, dan `t_penyewa`. Nama kolom yang dipakai query P11 (`status_sewa`, `wkt_ambil`, `ft_ktp`, `ft_sim_a`, `jns_byr`, `sttus_byr`, `mtode_byr`, `nominal`, `tgl_wkt_byr`, `tgl_wkt_ver`, `no_plat`, `nm_mobil`, `status_unit`, `hrg_sewa`, `n_hari`) dicocokkan dengan kode Model P9/P10 yang sudah ada. Tidak ada tabel atau kolom baru yang ditambahkan.

### A.3. Pemeriksaan Fitur P10
Pemeriksaan fitur P10 melalui browser (login, keranjang, checkout, DP, verifikasi, pelunasan, dokumen transaksi) **belum dilakukan pada saat dokumen ini disusun** dan perlu diisi berdasarkan hasil pengujian aktual:
- Hasil pengujian P10: [isi setelah diuji di Laragon].
- Temuan: pada kode P10, `simpanPelunasan()` mengubah `t_sewa.status_sewa` menjadi `lunas`, sedangkan P11 hanya memproses transaksi berstatus `disetujui` (lihat bagian Catatan di bawah).

### A.4. Dokumentasi dan Repositori Git
Dokumentasi P11 disiapkan pada `pertemuan-11\README.md`. Hasil pekerjaan disimpan dalam direktori `pertemuan-11` dan dikelola menggunakan Git.

## B. Analisis Persyaratan Serah Terima Kendaraan
P11 mengembangkan proses serah terima kendaraan setelah transaksi disetujui dan pembayaran DP diverifikasi valid. Sebelum penyerahan dikonfirmasi, admin harus memastikan data penyewa, dokumen KTP dan SIM A, serta detail kendaraan tersedia.

Proses serah terima menggunakan tabel `t_sewa`, `t_bayar`, `t_penyewa`, `t_pilih`, dan `t_mobil`. Sistem mencatat waktu aktual penyerahan pada `t_sewa.wkt_ambil` dan mengubah `t_sewa.status_sewa` menjadi `aktif`. Status kendaraan tetap `disewa` dan tidak dibuat pembayaran baru.

Implementasi direncanakan menggunakan pemisahan tanggung jawab MVC: Model mengelola pengambilan dan penyimpanan data, Controller menangani alur permintaan dan validasi proses, sedangkan View menyajikan informasi serta formulir serah terima.

Analisis ini menjadi dasar implementasi pada bagian C sampai dengan F.

### C. Implementasi Model Serah Terima
Membuat `application/models/SerahTerima_model.php` untuk mengelola pengambilan daftar dan detail transaksi serah terima serta pemrosesan penyerahan kendaraan. Model menggunakan MySQLi, prepared statement, kueri lintas tabel, validasi persyaratan transaksi, dan transaksi basis data.

Proses serah terima memeriksa status transaksi, validitas pembayaran DP, kelengkapan dokumen KTP dan SIM A, serta keberadaan kendaraan. Jika seluruh persyaratan terpenuhi, sistem mencatat waktu aktual pengambilan dan mengubah status transaksi menjadi `aktif`. Status kendaraan tetap `disewa`.

Pengujian fungsional Model: dilanjutkan setelah integrasi Controller, route, dan View. Pemeriksaan kode secara manual: keseimbangan kurung/blok sudah dicek; pemeriksaan sintaks dengan `php -l` belum dijalankan (PHP tidak tersedia di lingkungan penyusunan).

## D. Implementasi Controller Daftar Serah Terima

### D.1. Menangani Permintaan Daftar Transaksi Serah Terima
Method `index()` dibuat untuk menangani permintaan daftar transaksi yang siap diserahterimakan. Controller mengambil data melalui `getDaftarSerahTerima()` pada Model dan meneruskannya kepada View. Akses dibatasi untuk admin dengan metode HTTP GET.

### D.2. Menangani Permintaan Detail Transaksi Serah Terima
Method `detail()` dibuat untuk menangani permintaan detail transaksi berdasarkan kode sewa. Data transaksi, penyewa, pembayaran, dan kendaraan diambil melalui `getDetailSerahTerima()` pada Model.

### D.3. Menangani Proses Konfirmasi Serah Terima Kendaraan
Method `proses()` dibuat untuk menangani konfirmasi serah terima menggunakan metode POST. Controller memproses unggahan dokumen, mencatat waktu aktual pengambilan, memanggil Model, serta menangani hasil proses dan pesan kepada admin.

### D.4. Memvalidasi Status Transaksi, Pembayaran, dan Persyaratan Serah Terima
Controller memanggil Model untuk memproses validasi status transaksi, pembayaran DP, dokumen KTP dan SIM A, serta keberadaan kendaraan. Jika persyaratan tidak terpenuhi, proses dibatalkan dan pesan kegagalan disampaikan kepada admin.

### D.5. Menerapkan Validasi, Sanitasi, dan Pengendalian Akses
Controller menerapkan pembatasan akses admin, pemeriksaan metode HTTP, serta validasi unggahan dokumen KTP dan SIM A. Dokumen yang diterima berupa JPEG, PNG, atau WEBP dengan ukuran maksimal 5 MB.

Controller menyediakan method `hapusSatuFile()` untuk membatasi penghapusan berkas hanya pada dokumen KTP dan SIM A yang dibuat oleh mekanisme unggah P11. Method `hapusFileBaru()` digunakan untuk membersihkan dokumen baru apabila proses serah terima gagal, sedangkan `hapusFileLama()` digunakan untuk menghapus dokumen lama setelah dokumen penggantinya berhasil disimpan.

Mekanisme ini membantu menjaga konsistensi berkas dokumen dan mencegah penghapusan berkas di luar cakupan unggahan P11.

### D.6. Menerapkan Pola Post-Redirect-Get (PRG)
Controller menerapkan pola Post-Redirect-Get (PRG) dengan menyimpan pesan sementara pada session dan mengarahkan admin ke halaman tujuan. Pesan ditampilkan satu kali setelah pengalihan.

### D.7. Mencegah Pemrosesan Ulang Serah Terima
Model menerapkan penguncian transaksi dan pemeriksaan status sebelum memproses serah terima. Transaksi yang sudah berubah menjadi aktif tidak dapat diproses kembali.

### D.8 Implementasi Controller Serah Terima
Controller `SerahTerima_controller.php` dibuat untuk menangani permintaan daftar transaksi, detail transaksi, dan konfirmasi serah terima kendaraan.

Controller diintegrasikan dengan `SerahTerima_model` serta menerapkan pengendalian akses admin, pembatasan metode HTTP, validasi unggahan dokumen, dan pola Post-Redirect-Get (PRG).

Pemeriksaan implementasi dilakukan dengan memastikan setiap method Controller menggunakan method Model yang sesuai. Pengujian fungsional melalui browser dilaksanakan setelah integrasi Route, View, dan Controller selesai.

## E. Integrasi Route dan Menu

### E.1. Menambahkan Route Daftar Serah Terima
Route `admin/serah-terima` ditambahkan untuk menghubungkan URL daftar serah terima dengan method `index()` pada `SerahTerima_controller`.

### E.2. Menambahkan Route Detail Transaksi
Route `admin/serah-terima/detail/(:any)` digunakan untuk mengakses detail transaksi berdasarkan kode sewa. Parameter kode transaksi diteruskan kepada method `detail()` pada `SerahTerima_controller`.

### E.3. Menambahkan Route Proses Serah Terima
Route `admin/serah-terima/proses/(:any)` digunakan untuk menghubungkan pengiriman formulir serah terima dengan method `proses()` pada `SerahTerima_controller`. Route ini digunakan untuk memproses konfirmasi serah terima menggunakan metode HTTP POST.

### E.4. Mengintegrasikan Menu Serah Terima pada Sidebar Admin
Menu Serah Terima ditambahkan pada `sidebar.php` setelah menu Pelunasan Transaksi. Menu menggunakan URL yang dibentuk melalui `site_url('admin/serah-terima')` sehingga admin dapat mengakses halaman daftar serah terima melalui navigasi aplikasi.

### E.5. Pemeriksaan Route dan Navigasi
Pemeriksaan dilakukan terhadap kesesuaian tiga route P11 dengan method pada `SerahTerima_controller` serta tautan menu Serah Terima pada sidebar admin. Route dan menu dari pertemuan sebelumnya dipertahankan (route P11 hanya ditambahkan di bagian paling bawah `routes.php`).

### E.6. Hasil Integrasi Route dan Menu
Integrasi P11 menambahkan tiga route untuk menangani daftar transaksi, detail transaksi, dan proses serah terima. Menu Serah Terima juga ditambahkan pada sidebar admin. Perubahan dilakukan dengan mempertahankan route dan menu yang telah digunakan pada pertemuan sebelumnya.

## F. Implementasi View Serah Terima

### F.1. Membuat View Daftar Serah Terima
Berkas `application/views/admin/serah_terima.php` dibuat untuk menampilkan daftar transaksi yang siap diserahterimakan (kode transaksi, penyewa, nomor HP, tanggal dan waktu pengambilan, jumlah kendaraan, ketersediaan KTP dan SIM A, status). View menerima `$daftarSerahTerima` dan `$flash` dari `SerahTerima_controller`; output diamankan dengan `htmlspecialchars()`.

### F.2. Membuat View Detail Serah Terima
Berkas `application/views/admin/serah_terima_detail.php` dibuat untuk menampilkan detail transaksi dan formulir konfirmasi serah terima. Formulir menggunakan metode POST dan `multipart/form-data`. Dokumen yang belum tersedia wajib diunggah, sedangkan penggantian dokumen yang sudah tersedia bersifat opsional. Validasi akhir persyaratan tetap dilakukan oleh Model.

### F.3. Pemeriksaan Tampilan dan Integrasi Formulir
Kesesuaian nama variabel antara Controller dan kedua View diperiksa secara manual pada kode (`$daftarSerahTerima`, `$detail`, `$daftarKendaraan`, `$flash`, `$username`).

### F.4. Menampilkan Seluruh Kendaraan Transaksi
View detail menampilkan seluruh kendaraan satu transaksi (nomor polisi, nama, tarif snapshot per hari, lama sewa, status kendaraan). Status kendaraan hanya ditampilkan; tidak diubah pada P11.

### F.5. Menampilkan dan Mengelola Dokumen Penyewa
View detail menampilkan ketersediaan KTP dan SIM A beserta tautan ke `uploads/penyewa/`. Format JPEG, PNG, WEBP maksimal 5 MB; validasi berkas dilakukan oleh Controller.

### F.6. Formulir Konfirmasi Serah Terima
Formulir dikirim dengan POST ke `admin/serah-terima/proses/<kode~sewa>` dan menyediakan `confirm()` sebelum dikirim. Setelah berhasil, Model mencatat waktu aktual pada `wkt_ambil` dan mengubah status menjadi `aktif`.

### Pengujian Integrasi View Serah Terima
Pengujian melalui browser **belum dilakukan**. Isi tabel berikut berdasarkan hasil aktual di Laragon:

| Skenario | Hasil pengujian |
|---|---|
| Menu Serah Terima tampil di sidebar | [isi] |
| Halaman daftar menampilkan transaksi `disetujui` + DP `valid` | [isi] |
| Halaman detail (penyewa, DP, seluruh kendaraan) | [isi] |
| Status dokumen KTP/SIM A (ada/belum ada) | [isi] |
| Form tampil hanya jika syarat terpenuhi | [isi] |
| Unggah dokumen valid (JPEG/PNG/WEBP ≤ 5 MB) | [isi] |
| Unggah dokumen tidak valid (PDF, > 5 MB) ditolak | [isi] |
| DP belum valid → serah terima tidak dapat dilakukan | [isi] |
| Dokumen belum lengkap tanpa unggah → ditolak | [isi] |
| Konfirmasi berhasil: `wkt_ambil` terisi, status `aktif`, status kendaraan tetap `disewa` | [isi] |
| Transaksi `aktif` tidak dapat diproses ulang (termasuk lewat submit ulang/refresh) | [isi] |
| Pesan notifikasi sukses/gagal (PRG) | [isi] |

Catatan atau kendala pengujian: [isi berdasarkan hasil aktual].

## Catatan Keselarasan dengan P10
Pada kode P10, pelunasan mengubah `t_sewa.status_sewa` menjadi `lunas`. Modul P11 menetapkan syarat serah terima `status_sewa = 'disetujui'` (daftar, detail, dan `prosesSerahTerima()`), sehingga transaksi yang sudah dilunasi lewat P10 tidak muncul di daftar serah terima. Implementasi P11 mengikuti modul apa adanya; hal ini perlu dikonfirmasi ke dosen pengampu apabila alur pengujian mengharuskan pelunasan sebelum serah terima.
