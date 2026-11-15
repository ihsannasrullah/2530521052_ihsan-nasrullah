<?php
require_once __DIR__ . '/Kendaraan.php';

class Motor extends Kendaraan
{
    private string $plat;
    private int $cc;
    private string $transmisi;
    private string $helm;
    private bool $jasHujan;

    public function __construct(
        string $kode,
        string $merk,
        string $model,
        int $tahun,
        int $tarif,
        string $plat,
        int $cc = 125,
        string $transmisi = 'Matic',
        string $helm = 'Half-face',
        bool $jas = true
    ) {
        parent::__construct($kode, $merk, $model, $tahun, $tarif);

        $this->plat = $plat;
        $this->cc = $cc;
        $this->transmisi = $transmisi;
        $this->helm = $helm;
        $this->jasHujan = $jas;
    }

    public function getJenis(): string
    {
        return 'Motor';
    }

    public function infoKhusus(): string
    {
        return $this->cc . " cc\n" . $this->transmisi;
    }

    public function getPlat(): string
    {
        return $this->plat;
    }

    public function getCC(): int
    {
        return $this->cc;
    }

    public function getTransmisi(): string
    {
        return $this->transmisi;
    }

    public function getHelm(): string
    {
        return $this->helm;
    }

    public function adaJasHujan(): bool
    {
        return $this->jasHujan;
    }
}
