<?php
class Pegawai {
 public function __construct(protected string $id, protected string $nama) { if(trim($id)===''||trim($nama)==='') throw new InvalidArgumentException('ID dan nama wajib diisi'); }
 public function getId(): string{return $this->id;} public function getNama(): string{return $this->nama;}
 public function hitungGaji(): int{return 0;}
}
class PegawaiTetap extends Pegawai {
 public function __construct(string $id,string $nama,private int $gajiPokok){parent::__construct($id,$nama);if($gajiPokok<0)throw new InvalidArgumentException('Gaji tidak boleh negatif');}
 public function hitungGaji(): int{return $this->gajiPokok;}
}
class PegawaiKontrak extends Pegawai {
 public function __construct(string $id,string $nama,private int $upahPerJam,private int $jumlahJam){parent::__construct($id,$nama);if($upahPerJam<0||$jumlahJam<0)throw new InvalidArgumentException('Upah/jam tidak boleh negatif');}
 public function hitungGaji(): int{return $this->upahPerJam*$this->jumlahJam;}
}
$daftar=[new PegawaiTetap('P001','Andi',5000000),new PegawaiKontrak('P002','Siti',50000,80)];
foreach($daftar as $p) echo htmlspecialchars($p->getId().' - '.$p->getNama()).' - Rp'.number_format($p->hitungGaji(),0,',','.').'<br>';
