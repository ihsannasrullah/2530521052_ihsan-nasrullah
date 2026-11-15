<?php
abstract class Kendaraan
{
    private string $kode;
    private string $merk;
    private string $model;
    private int $tahun;
    private int $tarif;
    private string $status;

    public function __construct(string $kode, string $merk, string $model, int $tahun, int $tarif, string $status = 'Tersedia')
    {
        if (trim($kode) === '' || trim($merk) === '' || trim($model) === '') {
            throw new InvalidArgumentException('Data kendaraan wajib diisi');
        }

        if ($tahun < 1990 || $tarif < 0) {
            throw new InvalidArgumentException('Tahun atau tarif tidak valid');
        }

        $this->kode = $kode;
        $this->merk = $merk;
        $this->model = $model;
        $this->tahun = $tahun;
        $this->tarif = $tarif;
        $this->status = $status;
    }

    public function getKode(): string
    {
        return $this->kode;
    }

    public function getMerk(): string
    {
        return $this->merk;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getTahun(): int
    {
        return $this->tahun;
    }

    public function getTarif(): int
    {
        return $this->tarif;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function ubahTarif(int $tarif): void
    {
        if ($tarif < 0) {
            throw new InvalidArgumentException('Tarif negatif');
        }

        $this->tarif = $tarif;
    }

    public function label(): string
    {
        return $this->getJenis() . ' ' . $this->merk . ' ' . $this->model;
    }

    abstract public function getJenis(): string;

    abstract public function infoKhusus(): string;
}
