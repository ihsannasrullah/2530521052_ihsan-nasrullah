<?php
class Pegawai {
    private $nip;
    private $nama;
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }
    final public function getNip() { return $this->nip; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function hitungGaji() { return 0; }
}
class PegawaiTetap extends Pegawai {
    public function hitungGaji() { return 6000000; }
}
class PegawaiKontrak extends Pegawai {
    public function hitungGaji() { return 4000000; }
}
final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai, $jenis) {
        echo "<tr><td>" . htmlspecialchars($pegawai->getNip()) . "</td>";
        echo "<td>" . htmlspecialchars($pegawai->getNama()) . "</td>";
        echo "<td>" . htmlspecialchars($jenis) . "</td>";
        echo "<td>Rp" . number_format($pegawai->hitungGaji(), 0, ',', '.') . "</td></tr>";
    }
}
$dataPegawai = [
    ["objek" => new PegawaiTetap("P001", "Andi"), "jenis" => "Tetap"],
    ["objek" => new PegawaiKontrak("P002", "Siti"), "jenis" => "Kontrak"],
    ["objek" => new PegawaiTetap("P003", "Budi"), "jenis" => "Tetap"]
];
$laporan = new LaporanPegawai();
echo "<h2>Data Pegawai</h2><table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>NIP</th><th>Nama</th><th>Jenis</th><th>Gaji</th></tr>";
foreach ($dataPegawai as $item) {
    $laporan->tampilkan($item["objek"], $item["jenis"]);
}
echo "</table>";
