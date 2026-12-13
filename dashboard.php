<?php
require_once 'koneksi.php';
$page_title='Dashboard'; $active='dashboard';
$nasabah=(int)$pdo->query("SELECT COUNT(*) FROM nasabah")->fetchColumn();
$jenis=(int)$pdo->query("SELECT COUNT(*) FROM jenis_sampah")->fetchColumn();
$setoran=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi WHERE jenis_transaksi='Setoran'")->fetchColumn();
$saldo=(float)$pdo->query("SELECT COALESCE(SUM(saldo),0) FROM nasabah")->fetchColumn();
$recent=$pdo->query("SELECT t.*,n.nama AS nama_nasabah,j.nama_sampah FROM transaksi t JOIN nasabah n ON n.id=t.nasabah_id JOIN jenis_sampah j ON j.id=t.jenis_sampah_id ORDER BY t.id DESC LIMIT 5")->fetchAll();
require 'includes/header.php';
?>
<section class="welcome"><div><p class="eyebrow">SELAMAT DATANG DI</p><h1>SISTEM INFORMASI BANK SAMPAH</h1><p>Kelola nasabah, jenis sampah, setoran, dan saldo dalam satu tempat.</p></div><div class="welcome-icon">♻</div></section>
<div class="stats">
<div class="stat-card"><span class="stat-icon blue">♙</span><div><small>Total Nasabah</small><strong><?= number_format($nasabah) ?></strong></div></div>
<div class="stat-card"><span class="stat-icon green">♻</span><div><small>Jenis Sampah</small><strong><?= number_format($jenis) ?></strong></div></div>
<div class="stat-card"><span class="stat-icon orange">⇧</span><div><small>Total Nilai Setoran</small><strong>Rp <?= number_format($setoran,0,',','.') ?></strong></div></div>
<div class="stat-card"><span class="stat-icon purple">▣</span><div><small>Total Saldo Nasabah</small><strong>Rp <?= number_format($saldo,0,',','.') ?></strong></div></div>
</div>
<div class="panel"><div class="panel-head"><h3>Transaksi Terbaru</h3><a href="laporan.php">Lihat semua →</a></div>
<div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nasabah</th><th>Jenis Sampah</th><th>Berat</th><th>Total</th><th>Tanggal</th></tr></thead><tbody>
<?php if(!$recent): ?><tr><td colspan="6" class="empty">Belum ada transaksi. Tambahkan data melalui menu Transaksi Setoran.</td></tr><?php endif; ?>
<?php foreach($recent as $r): ?><tr><td><?=htmlspecialchars($r['kode_transaksi'])?></td><td><?=htmlspecialchars($r['nama_nasabah'])?></td><td><?=htmlspecialchars($r['nama_sampah'])?></td><td><?=number_format($r['berat_kg'],2,',','.')?> kg</td><td>Rp <?=number_format($r['total'],0,',','.')?></td><td><?=htmlspecialchars($r['tanggal'])?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
