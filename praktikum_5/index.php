<?php
require_once __DIR__.'/Mahasiswa.php'; require_once __DIR__.'/DataMahasiswa.php'; session_start();
function e($v): string { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
$_SESSION['mahasiswa']=$_SESSION['mahasiswa']??[]; $repo=new DataMahasiswa($_SESSION['mahasiswa']); $pesan=''; $error=false;
if($_SERVER['REQUEST_METHOD']==='POST') {
 $aksi=$_POST['aksi']??'';
 if($aksi==='hapus') { $pesan=$repo->hapus(trim($_POST['nim']??''))?'Data berhasil dihapus.':'Data tidak ditemukan.'; }
 if($aksi==='simpan') {
  $nim=trim($_POST['nim']??''); $lama=trim($_POST['nim_lama']??''); if($lama!=='') $nim=$lama;
  $semester=filter_var($_POST['semester']??'',FILTER_VALIDATE_INT);
  try {
   if($semester===false) throw new InvalidArgumentException('Semester harus angka bulat.');
   $m=new Mahasiswa($nim,$_POST['nama']??'',$_POST['fakultas']??'',$_POST['prodi']??'',$_POST['asalSekolah']??'',(int)$semester,$_POST['hobi']??'',$_POST['agama']??'');
   if($lama!=='') { if(!$repo->ubah($lama,$m)) throw new InvalidArgumentException('Gagal mengubah data.'); $pesan='Data berhasil diperbarui.'; }
   else { if(!$repo->tambah($m)) throw new InvalidArgumentException('NIM sudah terdaftar.'); $pesan='Data berhasil ditambahkan.'; }
  } catch(InvalidArgumentException $ex) { $pesan=$ex->getMessage(); $error=true; }
 }
 $_SESSION['mahasiswa']=$repo->semua(); header('Location: index.php?pesan='.urlencode($pesan).'&error='.($error?'1':'0')); exit;
}
if(isset($_GET['pesan'])) $pesan=(string)$_GET['pesan']; $error=($_GET['error']??'0')==='1';
$edit=isset($_GET['edit'])?$repo->cari((string)$_GET['edit']):null; $rows=$repo->semua();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CRUD Mahasiswa - Enkapsulasi</title>
<style>body{font-family:Arial;background:#f3f6fb;margin:24px;color:#172033}.wrap{max-width:1100px;margin:auto}.card{background:white;padding:22px;border-radius:12px;margin-bottom:18px;box-shadow:0 3px 14px #0001}.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}label{display:block;margin:9px 0 5px;font-weight:bold}input,select{padding:10px;width:100%;box-sizing:border-box;border:1px solid #ccd4e0;border-radius:6px}button,.btn{background:#1457a6;color:white;border:0;padding:9px 13px;border-radius:6px;text-decoration:none;cursor:pointer}table{border-collapse:collapse;width:100%;font-size:14px}td,th{border-bottom:1px solid #ddd;padding:8px;text-align:left}.danger{background:#b52c3b}.msg{padding:10px;background:#e4f5e9;margin:10px 0}.err{background:#ffe5e5}.tablewrap{overflow:auto}@media(max-width:650px){.grid{grid-template-columns:1fr}}</style></head><body><div class="wrap">
<div class="card"><h1>CRUD Data Mahasiswa</h1><p>Praktikum PBO Pertemuan 5 — Enkapsulasi dan PHP Session.</p>
<?php if($pesan!==''): ?><div class="msg <?= $error?'err':'' ?>"><?=e($pesan)?></div><?php endif; ?>
<h2><?= $edit?'Edit Mahasiswa':'Tambah Mahasiswa' ?></h2><form method="post"><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="nim_lama" value="<?=e($edit?->getNim()??'')?>">
<div class="grid">
<div><label>NIM</label><input name="nim" required value="<?=e($edit?->getNim()??'')?>" <?=$edit?'readonly':''?>></div>
<div><label>Nama</label><input name="nama" required value="<?=e($edit?->getNama()??'')?>"></div>
<div><label>Fakultas</label><input name="fakultas" required value="<?=e($edit?->getFakultas()??'')?>"></div>
<div><label>Program Studi</label><input name="prodi" required value="<?=e($edit?->getProdi()??'Teknik Informatika')?>"></div>
<div><label>Asal Sekolah</label><input name="asalSekolah" required value="<?=e($edit?->getAsalSekolah()??'')?>"></div>
<div><label>Semester (1-14)</label><input type="number" min="1" max="14" name="semester" required value="<?=e($edit?->getSemester()??'3')?>"></div>
<div><label>Hobi</label><input name="hobi" required value="<?=e($edit?->getHobi()??'')?>"></div>
<div><label>Agama</label><select name="agama" required><option value="">Pilih agama</option><?php foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a): ?><option value="<?=e($a)?>" <?=$edit&&$edit->getAgama()===$a?'selected':''?>><?=e($a)?></option><?php endforeach; ?></select></div>
</div><br><button><?= $edit?'Simpan Perubahan':'Tambah Mahasiswa' ?></button> <?php if($edit): ?><a class="btn" href="index.php">Batal</a><?php endif; ?></form></div>
<div class="card"><h2>Daftar Mahasiswa (<?=count($rows)?>)</h2><div class="tablewrap"><table><tr><th>NIM</th><th>Nama</th><th>Fakultas / Prodi</th><th>Asal Sekolah</th><th>Semester</th><th>Hobi</th><th>Agama</th><th>Aksi</th></tr>
<?php if(!$rows): ?><tr><td colspan="8">Belum ada data.</td></tr><?php endif; foreach($rows as $m): ?><tr><td><?=e($m->getNim())?></td><td><?=e($m->getNama())?></td><td><?=e($m->getFakultas())?><br><?=e($m->getProdi())?></td><td><?=e($m->getAsalSekolah())?></td><td><?=e($m->getSemester())?></td><td><?=e($m->getHobi())?></td><td><?=e($m->getAgama())?></td><td><a class="btn" href="?edit=<?=urlencode($m->getNim())?>">Edit</a><form method="post" style="display:inline" onsubmit="return confirm('Hapus data ini?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="nim" value="<?=e($m->getNim())?>"><button class="danger">Hapus</button></form></td></tr><?php endforeach; ?></table></div></div>
<p>Data memakai PHP Session, bukan MySQL. <a href="reset_session.php">Reset data uji</a>.</p></div></body></html>
