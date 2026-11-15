<?php
require_once __DIR__ . '/Kendaraan.php';

class Mobil extends Kendaraan
{
    private string $plat;
    private int $kursi;
    private string $bahanBakar;
    private string $transmisi;
    private bool $ac;

    public function __construct(
        string $kode,
        string $merk,
        string $model,
        int $tahun,
        int $tarif,
        string $plat,
        int $kursi = 5,
        string $bb = 'Bensin',
        string $transmisi = 'Matic',
        bool $ac = true
    ) {
        parent::__construct($kode, $merk, $model, $tahun, $tarif);

        $this->plat = $plat;
        $this->kursi = $kursi;
        $this->bahanBakar = $bb;
        $this->transmisi = $transmisi;
        $this->ac = $ac;
    }

    public function getJenis(): string
    {
        return 'Mobil';
    }

    public function infoKhusus(): string
    {
        $transmisi = $this->transmisi === 'Automatic' ? 'Matic' : $this->transmisi;

        return $this->kursi . " kursi\n" . $this->bahanBakar . "\n" . $transmisi;
    }

    public function getPlat(): string
    {
        return $this->plat;
    }

    public function getKursi(): int
    {
        return $this->kursi;
    }

    public function getBahanBakar(): string
    {
        return $this->bahanBakar;
    }

    public function getTransmisi(): string
    {
        return $this->transmisi;
    }

    public function adaAC(): bool
    {
        return $this->ac;
    }
}
