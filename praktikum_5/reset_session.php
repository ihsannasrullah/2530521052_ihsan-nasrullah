<?php
require_once __DIR__.'/Mahasiswa.php'; require_once __DIR__.'/DataMahasiswa.php'; session_start(); unset($_SESSION['mahasiswa']); header('Location: index.php?pesan='.urlencode('Data session berhasil dikosongkan.')); exit;
?>
