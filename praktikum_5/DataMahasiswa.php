<?php
declare(strict_types=1);
class DataMahasiswa {
    private array $data=[];
    public function __construct(array $data=[]) { foreach($data as $m) if($m instanceof Mahasiswa) $this->data[$m->getNim()]=$m; }
    public function tambah(Mahasiswa $m): bool { $n=$m->getNim(); if(isset($this->data[$n])) return false; $this->data[$n]=$m; return true; }
    public function semua(): array { return $this->data; }
    public function cari(string $nim): ?Mahasiswa { return $this->data[$nim]??null; }
    public function ubah(string $nimLama,Mahasiswa $m): bool { if(!isset($this->data[$nimLama]) || $m->getNim()!==$nimLama) return false; $this->data[$nimLama]=$m; return true; }
    public function hapus(string $nim): bool { if(!isset($this->data[$nim])) return false; unset($this->data[$nim]); return true; }
}
