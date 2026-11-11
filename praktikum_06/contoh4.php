<?php
class Mahasiswa { public function hitungBiaya(): int{return 5000000;} }
class MahasiswaBeasiswa extends Mahasiswa { public function hitungBiaya(): int{return 2000000;} }
echo (new Mahasiswa())->hitungBiaya().' | '.(new MahasiswaBeasiswa())->hitungBiaya();
