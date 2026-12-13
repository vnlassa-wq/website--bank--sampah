<?php
require_once 'koneksi.php'; $page_title='Data Nasabah'; $active='nasabah'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $kode=trim($_POST['kode_nasabah']??''); $nama=trim($_POST['nama']??'');
 if($kode!=='' && $nama!==''){
  try{$s=$pdo->prepare("INSERT INTO nasabah(kode_nasabah,nama,alamat,no_hp) VALUES(?,?,?,?)");$s->execute([$kode,$nama,trim($_POST['alamat']??''),trim($_POST['no_hp']??'')]);$msg='Nasabah berhasil ditambahkan.';}
  catch(PDOException $e){$msg='Gagal menyimpan. Pastikan kode nasabah belum digunakan.';}
 }else{$msg='Kode dan nama wajib diisi.';}
}
if(isset($_GET['hapus'])){$s=$pdo->prepare("DELETE FROM nasabah WHERE id=?");try{$s->execute([(int)$_GET['hapus']]);$msg='Data berhasil dihapus.';}catch(PDOException $e){$msg='Nasabah sudah memiliki transaksi sehingga tidak dapat dihapus.';}}
$data=$pdo->query("SELECT * FROM nasabah ORDER BY id DESC")->fetchAll(); require 'includes/header.php'; ?>
<div class="panel"><h3>Tambah Nasabah</h3><?php if($msg):?><div class="notice"><?=htmlspecialchars($msg)?></div><?php endif;?>
<form method="post" class="form-grid"><div><label>Kode Nasabah</label><input name="kode_nasabah" placeholder="Contoh: NSB001" required></div><div><label>Nama Lengkap</label><input name="nama" required></div><div><label>No. HP</label><input name="no_hp"></div><div><label>Alamat</label><input name="alamat"></div><div class="form-action"><button class="btn primary">Simpan Nasabah</button></div></form></div>
<div class="panel"><h3>Daftar Nasabah</h3><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama</th><th>Alamat</th><th>No. HP</th><th>Saldo</th><th>Aksi</th></tr></thead><tbody><?php foreach($data as $d):?><tr><td><?=htmlspecialchars($d['kode_nasabah'])?></td><td><?=htmlspecialchars($d['nama'])?></td><td><?=htmlspecialchars($d['alamat'])?></td><td><?=htmlspecialchars($d['no_hp'])?></td><td>Rp <?=number_format($d['saldo'],0,',','.')?></td><td><a class="delete" onclick="return confirm('Hapus nasabah ini?')" href="?hapus=<?=$d['id']?>">Hapus</a></td></tr><?php endforeach;?><?php if(!$data):?><tr><td colspan="6" class="empty">Belum ada data nasabah.</td></tr><?php endif;?></tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
