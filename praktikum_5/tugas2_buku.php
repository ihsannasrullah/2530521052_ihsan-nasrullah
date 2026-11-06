<?php
class Buku {
    private string $kodeBuku; private string $judul; private int $stok;
    public function __construct(string $kodeBuku, string $judul, int $stok) {
        $kodeBuku = trim($kodeBuku);
        if ($kodeBuku === '') throw new InvalidArgumentException('Kode buku wajib diisi.');
        $this->kodeBuku = $kodeBuku; $this->setJudul($judul);
        if ($stok < 0) throw new InvalidArgumentException('Stok tidak boleh negatif.');
        $this->stok = $stok;
    }
    public function getKodeBuku(): string { return $this->kodeBuku; }
    public function getJudul(): string { return $this->judul; }
    public function getStok(): int { return $this->stok; }
    public function setJudul(string $judul): void {
        $judul = trim($judul); if ($judul === '') throw new InvalidArgumentException('Judul wajib diisi.'); $this->judul = $judul;
    }
    public function tambahStok(int $jumlah): void {
        if ($jumlah <= 0) throw new InvalidArgumentException('Penambahan stok harus positif.'); $this->stok += $jumlah;
    }
    public function kurangiStok(int $jumlah): void {
        if ($jumlah <= 0 || $jumlah > $this->stok) throw new InvalidArgumentException('Pengurangan stok tidak valid atau stok tidak mencukupi.'); $this->stok -= $jumlah;
    }
}
function uji(string $label, callable $aksi): void {
    echo '<li><b>' . htmlspecialchars($label) . ':</b> ';
    try { echo htmlspecialchars((string)$aksi()); } catch (Throwable $e) { echo 'Ditolak - ' . htmlspecialchars($e->getMessage()); }
    echo '</li>';
}
$b = new Buku('BK001', 'Pemrograman PHP', 10);
echo '<h2>Tugas 2 - Getter, Setter, dan Validasi</h2>';
echo 'Kode: '.$b->getKodeBuku().'<br>Judul: '.$b->getJudul().'<br>Stok awal: '.$b->getStok().'<br>';
$b->setJudul('Belajar OOP PHP'); $b->tambahStok(5); $b->kurangiStok(3);
echo 'Setelah perubahan: '.htmlspecialchars($b->getJudul()).' / stok '.$b->getStok().'<h3>Pengujian</h3><ol>';
uji('Valid: tambah stok 2', function() use ($b) { $b->tambahStok(2); return 'Berhasil, stok '.$b->getStok(); });
uji('Valid: kurangi stok 1', function() use ($b) { $b->kurangiStok(1); return 'Berhasil, stok '.$b->getStok(); });
uji('Tidak valid: judul kosong', function() use ($b) { $b->setJudul(' '); return 'Seharusnya ditolak'; });
uji('Tidak valid: tambah stok 0', function() use ($b) { $b->tambahStok(0); return 'Seharusnya ditolak'; });
uji('Tidak valid: kurangi stok melebihi stok', function() use ($b) { $b->kurangiStok(999); return 'Seharusnya ditolak'; });
echo '</ol>';
?>
