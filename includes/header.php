<?php require_once __DIR__ . '/auth.php'; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($page_title ?? 'Dashboard') ?> - Bank Sampah</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="topbar"><div class="top-left"><a class="toggle" href="dashboard.php">☰</a><span class="top-brand">BANK SAMPAH</span></div><div class="top-user">♙ <?= htmlspecialchars($_SESSION['nama_pengguna']) ?></div></header>
<div class="layout"><aside class="sidebar"><div class="side-search">⌕ <span>Cari menu...</span></div>
<nav>
<a class="<?=($active??'')==='dashboard'?'active':''?>" href="dashboard.php">◉ <span>Dashboard</span></a>
<a class="<?=($active??'')==='nasabah'?'active':''?>" href="nasabah.php">♙ <span>Data Nasabah</span></a>
<a class="<?=($active??'')==='sampah'?'active':''?>" href="sampah.php">♻ <span>Jenis Sampah</span></a>
<a class="<?=($active??'')==='setoran'?'active':''?>" href="transaksi.php">⇧ <span>Transaksi Setoran</span></a>
<a class="<?=($active??'')==='penarikan'?'active':''?>" href="penarikan.php">⇩ <span>Penarikan Saldo</span></a>
<a class="<?=($active??'')==='laporan'?'active':''?>" href="laporan.php">▤ <span>Laporan</span></a>
<a href="logout.php" class="logout-link">↪ <span>Logout</span></a>
</nav><div class="sidebar-foot">Sistem Informasi<br>Bank Sampah</div></aside>
<main class="content"><div class="page-heading"><h2><?= htmlspecialchars($page_title ?? 'Dashboard') ?></h2><div>Beranda / <?= htmlspecialchars($page_title ?? 'Dashboard') ?></div></div>
