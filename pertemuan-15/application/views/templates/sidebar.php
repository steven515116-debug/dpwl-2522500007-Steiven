<?php
// P14
$routeAktif = trim((string) ($_GET['route'] ?? ''), '/');
$isDashboard = $routeAktif === 'admin' || $routeAktif === '';
$isLaporan = str_starts_with($routeAktif, 'admin/laporan/');
?>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
<!-- sidebar: style can be found in sidebar.less -->
<section class="sidebar">
<!-- Sidebar user panel (optional) -->
<div class="user-panel">
<div class="pull-left image">
<img src="<?= $adminlte_url . 'dist/img/avatar.png' ?>" class="img-circle"

alt="User Image">
</div>
<div class="pull-left info">
<p>
Login sebagai:
<strong><?= htmlspecialchars(
$username,
ENT_QUOTES,
'UTF-8'
) ?></strong>

</p>
<!-- Status -->
<a href="#"><i class="fa fa-circle text-success"></i> Online</a>
</div>
</div>
<!-- search form (Optional) -->
<form action="#" method="get" class="sidebar-form">
<div class="input-group">
<input type="text" name="q" class="form-control" placeholder="Search...">
<span class="input-group-btn">
<button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa

fa-search"></i>
</button>
</span>
</div>
</form>
<!-- /.search form -->

<!-- Sidebar Menu -->
<ul class="sidebar-menu" data-widget="tree">
<li class="header">MENU ADMIN</li>
<!-- P14 -->
<li class="<?= $isDashboard ? 'active' : '' ?>">
<a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-dashboard"></i> <span>Dasbor Analitik</span>
</a>
</li>
<!--/ P14 -->
<li>
<a href="<?= htmlspecialchars(site_url('admin/madmin'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-users"></i> <span>Manajemen Admin</span>
</a>
</li>
<!-- ditambahkan pada P5-->
<li>
<a href="<?= htmlspecialchars(site_url('admin/mobil'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-car"></i> <span>Manajemen Kendaraan</span>
</a>
</li>
<!--/ ditambahkan pada P5-->
<!-- ditambahkan pada P8 -->
<li>
<a href="<?= htmlspecialchars(site_url('admin/penyewa'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-id-card"></i> <span>Manajemen Penyewa</span>
</a>
</li>
<!--/ ditambahkan pada P8-->
<!-- ditambahkan pada P9 -->
<li>
<a href="<?= htmlspecialchars(site_url('admin/pembayaran'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-money"></i> <span>Verifikasi Pembayaran</span>
</a>
</li>
<!--/ ditambahkan pada P9-->
<!-- ditambahkan pada P10 -->
<li>
<a href="<?= htmlspecialchars(site_url('admin/pembayaran/pelunasan'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-credit-card"></i> <span>Pelunasan Transaksi</span>
</a>
</li>
<!--/ ditambahkan pada P10-->
<!-- ditambahkan pada P11 -->
<li>
<a href="<?= htmlspecialchars(site_url('admin/serah-terima'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-key"></i> <span>Serah Terima</span>
</a>
</li>
<!--/ ditambahkan pada P11-->
<!-- ditambahkan pada P12 -->
<li>
<a href="<?= htmlspecialchars(site_url('admin/pengembalian'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-undo"></i> <span>Pengembalian Kendaraan</span>
</a>
</li>
<!--/ ditambahkan pada P12-->
<!-- ditambahkan pada P13 -->
<li>
<a href="<?= htmlspecialchars(site_url('admin/denda'), ENT_QUOTES, 'UTF-8') ?>">
<i class="fa fa-money"></i> <span>Denda Keterlambatan</span>
</a>
</li>
<!--/ ditambahkan pada P13-->
<!-- P14 -->
<li class="treeview <?= $isLaporan ? 'active menu-open' : '' ?>">
<a href="#"><i class="fa fa-file-text-o"></i> <span>Laporan</span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span></a>
<ul class="treeview-menu">
<li class="<?= $routeAktif === 'admin/laporan/sewa' ? 'active' : '' ?>">
<a href="<?= htmlspecialchars(site_url('admin/laporan/sewa'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-circle-o"></i> Laporan Sewa</a>
</li>
</ul>
</li>
<li>
<form method="post" action="<?= htmlspecialchars(site_url('auth/logout'), ENT_QUOTES, 'UTF-8') ?>" style="margin:0;">
<button type="submit" style="display:block; width:100%; padding:12px 5px 12px 15px; border:0; background:transparent; color:#b8c7ce; text-align:left;">
<i class="fa fa-sign-out"></i>
<span>Logout</span>
</button>
</form>
</li>
<!--/ P14 -->
</ul>
<!-- /.sidebar-menu -->
</section>
<!-- /.sidebar -->
</aside>