<?php
declare(strict_types=1);
class Mahasiswa {
    public function __construct(
        public string $nim,
        public string $nama,
        public int $semester = 1,
        public string $fakultas = "Belum diisi"
    ) {}
    public function profil(): string {
        return "$this->nim - $this->nama (Semester $this->semester, $this->fakultas)";
    }
}
$mhs1 = new Mahasiswa("2530521052", "Ihsan Nasrullah", 3, "Sains dan Teknologi");
$mhs2 = new Mahasiswa("2530521053", "Alya");
echo htmlspecialchars($mhs1->profil(), ENT_QUOTES, "UTF-8") . "<br>";
echo htmlspecialchars($mhs2->profil(), ENT_QUOTES, "UTF-8");
?>
