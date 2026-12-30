<?php
// Nama Berkas - application\views\admin\index.php
// P14 - View Dasbor Analitik
require APPPATH . '/views/templates/header.php';
?>
<script src="<?= htmlspecialchars($adminlte_url . 'bower_components/chart.js/Chart.js', ENT_QUOTES, 'UTF-8') ?>"></script>
<?php
require APPPATH . '/views/templates/sidebar.php';

$ringkasan = $ringkasan ?? [];
$errors = $errors ?? [];
$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$transaksiPerStatus = $transaksiPerStatus ?? [];

$labelStatus = array_map(static fn(array $baris): string => (string) $baris['status_sewa'], $transaksiPerStatus);
$nilaiStatus = array_map(static fn(array $baris): int => (int) $baris['jumlah'], $transaksiPerStatus);

$paletStatus = [
    ['fill' => 'rgba(0,166,90,0.78)', 'stroke' => '#008d4c'],
    ['fill' => 'rgba(243,156,18,0.78)', 'stroke' => '#e08e0b'],
    ['fill' => 'rgba(221,75,57,0.78)', 'stroke' => '#d73925'],
    ['fill' => 'rgba(96,92,168,0.78)', 'stroke' => '#555299'],
    ['fill' => 'rgba(0,192,239,0.78)', 'stroke' => '#00a7d0'],
    ['fill' => 'rgba(160,133,63,0.78)', 'stroke' => '#8a4f2e'],
    ['fill' => 'rgba(210,84,153,0.78)', 'stroke' => '#c13c85'],
    ['fill' => 'rgba(57,204,204,0.78)', 'stroke' => '#27a9a9'],
];

$datasetStatus = [];
foreach ($transaksiPerStatus as $indeks => $baris) {
    $warna = $paletStatus[$indeks % count($paletStatus)];
    $data = array_fill(0, count($transaksiPerStatus), 0);
    $data[$indeks] = (int) $baris['jumlah'];
    $datasetStatus[] = [
        'label' => (string) $baris['status_sewa'],
        'fillColor' => $warna['fill'],
        'strokeColor' => $warna['stroke'],
        'highlightFill' => $warna['stroke'],
        'highlightStroke' => $warna['stroke'],
        'data' => $data,
    ];
}

$warnaGrafik = ['#00a65a', '#f39c12', '#dd4b39', '#605ca8', '#00c0ef', '#d81b60', '#777777', '#3c8dbc'];
$opsiJson = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
?>
<style>
    .content-wrapper { background: #f3f5fa; }
    .dsb-hero { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; }
    .dsb-hero h1 { margin:0; font-size:26px; font-weight:700; color:#1f2a44; }
    .dsb-hero p { margin:4px 0 0; color:#7a869a; }
    .dsb-chip { display:inline-flex; align-items:center; gap:8px; background:#fff; border-radius:999px; padding:8px 16px; font-size:13px; color:#44506a; box-shadow:0 2px 10px rgba(31,42,68,.06); }
    .dsb-chip i { color:#4f6df5; }
    .dsb-card { background:#fff; border-radius:16px; box-shadow:0 4px 20px rgba(31,42,68,.07); border:0; margin-bottom:22px; }
    .dsb-card-body { padding:20px 22px; }
    .dsb-card-title { margin:0 0 14px; font-size:15px; font-weight:700; color:#1f2a44; }
    .dsb-filter { display:flex; flex-wrap:wrap; gap:14px; align-items:flex-end; }
    .dsb-filter .dsb-field { flex:1 1 180px; min-width:160px; }
    .dsb-filter label { font-size:12px; font-weight:600; color:#7a869a; text-transform:uppercase; letter-spacing:.04em; margin-bottom:6px; display:block; }
    .dsb-filter .form-control { height:42px; border-radius:10px; border:1px solid #e3e8f2; box-shadow:none; background:#f9fafd; }
    .dsb-filter .form-control:focus { border-color:#4f6df5; background:#fff; box-shadow:0 0 0 3px rgba(79,109,245,.15); }
    .dsb-btn { height:42px; border-radius:10px; border:0; padding:0 20px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:8px; text-decoration:none !important; }
    .dsb-btn-primary { background:linear-gradient(135deg,#4f6df5,#7b5cf5); color:#fff; box-shadow:0 6px 16px rgba(79,109,245,.35); }
    .dsb-btn-ghost { background:#eef1fb; color:#44506a; }
    .dsb-btn:hover { filter:brightness(1.05); color:inherit; }
    .dsb-btn-primary:hover { color:#fff; }
    .dsb-kpi-row { display:flex; flex-wrap:wrap; margin:0 -10px; }
    .dsb-kpi-col { width:33.333%; padding:0 10px; }
    @media (max-width:991px) { .dsb-kpi-col { width:50%; } }
    @media (max-width:575px) { .dsb-kpi-col { width:100%; } }
    .dsb-kpi { position:relative; overflow:hidden; border-radius:16px; padding:20px 22px; color:#fff; margin-bottom:20px; box-shadow:0 10px 24px rgba(31,42,68,.16); transition:transform .2s ease, box-shadow .2s ease; }
    .dsb-kpi:hover { transform:translateY(-3px); box-shadow:0 16px 30px rgba(31,42,68,.22); }
    .dsb-kpi::after { content:""; position:absolute; right:-30px; top:-30px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.14); }
    .dsb-kpi .dsb-ico { width:44px; height:44px; border-radius:12px; background:rgba(255,255,255,.22); display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:14px; position:relative; z-index:1; }
    .dsb-kpi .dsb-val { font-size:30px; font-weight:700; line-height:1.1; position:relative; z-index:1; }
    .dsb-kpi .dsb-lbl { margin-top:6px; font-size:13px; opacity:.92; position:relative; z-index:1; }
    .dsb-g1 { background:linear-gradient(135deg,#4f6df5,#6c8cff); }
    .dsb-g2 { background:linear-gradient(135deg,#12b886,#38d9a9); }
    .dsb-g3 { background:linear-gradient(135deg,#f59f00,#ffc145); }
    .dsb-g4 { background:linear-gradient(135deg,#f0596b,#ff8a8a); }
    .dsb-g5 { background:linear-gradient(135deg,#7b5cf5,#a78bfa); }
    .dsb-g6 { background:linear-gradient(135deg,#d6336c,#f06595); }
    .dsb-chart-wrap { position:relative; height:320px; }
    .dsb-center { position:absolute; left:0; right:0; top:50%; transform:translateY(-50%); text-align:center; pointer-events:none; }
    .dsb-center strong { display:block; font-size:34px; color:#1f2a44; line-height:1; }
    .dsb-center span { font-size:12px; color:#7a869a; }
    .dsb-status { padding:12px 0; border-bottom:1px solid #eef1f7; }
    .dsb-status:last-of-type { border-bottom:0; }
    .dsb-status-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; }
    .dsb-dot { display:inline-block; width:12px; height:12px; border-radius:50%; margin-right:9px; }
    .dsb-bar { height:7px; background:#eef1f7; border-radius:999px; overflow:hidden; }
    .dsb-bar > div { height:100%; border-radius:999px; }
    .dsb-total { display:flex; justify-content:space-between; margin-top:12px; padding:12px 14px; background:#f4f6fc; border-radius:10px; font-size:14px; }
    .dsb-empty { text-align:center; padding:50px 0; color:#9aa5b8; }
    .dsb-empty i { font-size:40px; display:block; margin-bottom:10px; opacity:.6; }
    .dsb-alert { border-radius:12px; border:0; box-shadow:0 4px 14px rgba(221,75,57,.12); }
</style>
<div class="content-wrapper">
    <section class="content-header" style="padding-bottom:0;">
        <ol class="breadcrumb" style="background:transparent;">
            <li><a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-dashboard"></i> Admin</a></li>
            <li class="active">Dasbor Analitik</li>
        </ol>
    </section>

    <section class="content container-fluid">
        <div class="dsb-hero">
            <div>
                <h1>Dasbor Analitik</h1>
                <p>Ringkasan operasional penyewaan kendaraan</p>
            </div>
            <span class="dsb-chip"><i class="fa fa-calendar"></i>
                <?= htmlspecialchars($filter['tanggal_mulai'], ENT_QUOTES, 'UTF-8') ?> &ndash; <?= htmlspecialchars($filter['tanggal_selesai'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="dsb-card">
            <div class="dsb-card-body">
                <h3 class="dsb-card-title"><i class="fa fa-filter"></i> Filter Periode Dasbor</h3>
                <form method="get" action="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="dsb-filter">
                        <div class="dsb-field"><label for="tanggal_mulai">Tanggal Mulai</label><input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?= htmlspecialchars($filter['tanggal_mulai'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                        <div class="dsb-field"><label for="tanggal_selesai">Tanggal Selesai</label><input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?= htmlspecialchars($filter['tanggal_selesai'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                        <div>
                            <button type="submit" class="dsb-btn dsb-btn-primary"><i class="fa fa-search"></i> Terapkan Filter</button>
                            <a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>" class="dsb-btn dsb-btn-ghost">Periode Bulan Ini</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($errors !== []): ?><div class="alert alert-danger dsb-alert"><strong>Data belum dapat ditampilkan.</strong>
                <ul><?php foreach ($errors as $pesan): ?><li><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
            </div><?php endif; ?>

        <?php
        $kartu = [
            ['dsb-g1', 'fa-file-text-o', number_format((int) ($ringkasan['total_transaksi'] ?? 0), 0, ',', '.'), 'Total Transaksi'],
            ['dsb-g2', 'fa-car', number_format((int) ($ringkasan['total_kendaraan_disewa'] ?? 0), 0, ',', '.'), 'Kendaraan Disewa'],
            ['dsb-g3', 'fa-check-circle', number_format((int) ($ringkasan['total_pembayaran_valid'] ?? 0), 0, ',', '.'), 'Pembayaran Terverifikasi'],
            ['dsb-g4', 'fa-money', 'Rp ' . number_format((int) ($ringkasan['nominal_pembayaran_valid'] ?? 0), 0, ',', '.'), 'Nominal Pembayaran Valid'],
            ['dsb-g5', 'fa-flag-checkered', number_format((int) ($ringkasan['total_transaksi_selesai'] ?? 0), 0, ',', '.'), 'Transaksi Selesai'],
            ['dsb-g6', 'fa-exclamation-triangle', number_format((int) ($ringkasan['total_denda'] ?? 0), 0, ',', '.'), 'Denda Tercatat'],
        ];
        ?>
        <div class="dsb-kpi-row">
            <?php foreach ($kartu as $k): ?>
                <div class="dsb-kpi-col">
                    <div class="dsb-kpi <?= $k[0] ?>">
                        <div class="dsb-ico"><i class="fa <?= $k[1] ?>"></i></div>
                        <div class="dsb-val"><?= htmlspecialchars($k[2], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="dsb-lbl"><?= htmlspecialchars($k[3], ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="dsb-card">
            <div class="dsb-card-body">
                <h3 class="dsb-card-title"><i class="fa fa-pie-chart"></i> Transaksi Berdasarkan Status</h3>
                <?php if ($labelStatus): ?>
                    <?php $totalStatus = array_sum($nilaiStatus); ?>
                    <div class="row" style="display:flex; flex-wrap:wrap; align-items:center;">
                        <div class="col-md-7">
                            <div class="dsb-chart-wrap">
                                <canvas id="grafikStatus" style="width:100%; height:100%;"></canvas>
                                <div class="dsb-center"><strong><?= number_format($totalStatus, 0, ',', '.') ?></strong><span>Transaksi</span></div>
                            </div>
                        </div>
                        <div class="col-md-5" style="padding:10px 20px;">
                            <h4 style="margin:0 0 6px; font-size:14px; color:#7a869a; text-transform:uppercase; letter-spacing:.04em;">Keterangan Status</h4>
                            <?php foreach ($labelStatus as $indeks => $label):
                                $w = $warnaGrafik[$indeks % count($warnaGrafik)];
                                $persen = $totalStatus > 0 ? round($nilaiStatus[$indeks] / $totalStatus * 100) : 0; ?>
                                <div class="dsb-status">
                                    <div class="dsb-status-head">
                                        <div style="min-width:0;"><span class="dsb-dot" aria-hidden="true" style="background:<?= htmlspecialchars($w, ENT_QUOTES, 'UTF-8') ?>;"></span><span style="overflow-wrap:anywhere; font-weight:600; color:#1f2a44;"><?= htmlspecialchars(ucfirst($label), ENT_QUOTES, 'UTF-8') ?></span></div>
                                        <div><strong style="font-size:16px;"><?= number_format((int) $nilaiStatus[$indeks], 0, ',', '.') ?></strong> <small class="text-muted">(<?= $persen ?>%)</small></div>
                                    </div>
                                    <div class="dsb-bar"><div style="width:<?= (int) $persen ?>%; background:<?= htmlspecialchars($w, ENT_QUOTES, 'UTF-8') ?>;"></div></div>
                                </div>
                            <?php endforeach; ?>
                            <div class="dsb-total"><strong>Total Transaksi</strong><strong><?= number_format($totalStatus, 0, ',', '.') ?></strong></div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="dsb-empty"><i class="fa fa-inbox"></i>Tidak ada data transaksi pada periode ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<script>
    (function() {
        var labelStatus = <?= json_encode($labelStatus, $opsiJson) ?>;
        var nilaiStatus = <?= json_encode($nilaiStatus, $opsiJson) ?>;
        var warna = <?= json_encode($warnaGrafik, $opsiJson) ?>;

        if (typeof Chart === 'undefined' || !Chart.types || !labelStatus.length) {
            return;
        }

        var canvas = document.getElementById('grafikStatus');
        if (!canvas) return;

        var dataStatus = labelStatus.map(function(label, index) {
            var color = warna[index % warna.length];
            return {
                value: Number(nilaiStatus[index]) || 0,
                color: color,
                highlight: color,
                label: label
            };
        });

        try {
            var konteks = canvas.getContext('2d');
            if (!konteks) throw new Error('Canvas 2D tidak tersedia.');

            // Mempertahankan bentuk Doughnut dengan API Chart.js 1.x.
            new Chart(konteks).Doughnut(dataStatus, {
                responsive: true,
                maintainAspectRatio: false,
                segmentShowStroke: true,
                segmentStrokeColor: '#fff',
                segmentStrokeWidth: 3,
                percentageInnerCutout: 68,
                animationEasing: 'easeOutQuart',
                showTooltips: true
            });
        } catch (error) {
            console.error('Gagal membuat grafik transaksi berdasarkan status:', error);
            var pesan = document.createElement('p');
            pesan.className = 'text-warning text-center';
            pesan.textContent = 'Grafik tidak dapat ditampilkan. Periksa pustaka Chart.js.';
            canvas.parentNode.replaceChild(pesan, canvas);
        }
    })();
</script>
<?php require APPPATH . '/views/templates/footer.php'; ?>
