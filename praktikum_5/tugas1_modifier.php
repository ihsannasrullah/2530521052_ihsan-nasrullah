<?php
class Produk {
    public string $nama = 'Laptop';
    protected string $kategori = 'Elektronik';
    private int $harga = 7500000;
    public function getHarga(): int { return $this->harga; }
}
class ProdukDigital extends Produk {
    public function getKategori(): string { return $this->kategori; }
}
$produk = new Produk(); $turunan = new ProdukDigital();
echo '<h2>Tugas 1 - Access Modifier</h2>';
echo 'Public: ' . htmlspecialchars($produk->nama) . '<br>';
echo 'Protected melalui subclass: ' . htmlspecialchars($turunan->getKategori()) . '<br>';
echo 'Private melalui getter: Rp' . number_format($produk->getHarga(), 0, ',', '.') . '<br>';
try { $x = $produk->kategori; } catch (Error $e) { echo 'Protected: akses langsung ditolak.<br>'; }
try { $x = $produk->harga; } catch (Error $e) { echo 'Private: akses langsung ditolak.<br>'; }
?>
