<?php
class TransaksiSewa
{
    private string $kode;
    private string $namaPenyewa;
    private string $telepon;
    private string $alamat;
    private string $identitas;
    private string $kendaraan;
    private int $hari;
    private int $total;
    private string $status;
    private string $tanggal;

    public function __construct(
        string $kode,
        string $namaPenyewa,
        string $kendaraan,
        int $hari,
        int $tarif,
        string $telepon = '',
        string $alamat = '',
        string $identitas = ''
    )
    {
        if ($hari < 1) {
            throw new InvalidArgumentException('Minimal sewa 1 hari');
        }
        if (trim($namaPenyewa) === '') {
            throw new InvalidArgumentException('Nama penyewa wajib diisi');
        }

        $this->kode = $kode;
        $this->namaPenyewa = $namaPenyewa;
        $this->telepon = $telepon;
        $this->alamat = $alamat;
        $this->identitas = $identitas;
        $this->kendaraan = $kendaraan;
        $this->hari = $hari;
        $this->total = $hari * $tarif;
        $this->status = 'Disewa';
        $this->tanggal = date('Y-m-d H:i');
    }

    public function getKode(): string
    {
        return $this->kode;
    }

    public function getNamaPenyewa(): string
    {
        return $this->namaPenyewa;
    }

    public function getTelepon(): string
    {
        return $this->telepon;
    }

    public function getAlamat(): string
    {
        return $this->alamat;
    }

    public function getIdentitas(): string
    {
        return $this->identitas;
    }

    public function getKendaraan(): string
    {
        return $this->kendaraan;
    }

    public function getHari(): int
    {
        return $this->hari;
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTanggal(): string
    {
        return $this->tanggal;
    }

    public function selesai(): void
    {
        $this->status = 'Selesai';
    }

    public function perpanjang(int $hari, int $tarif): void
    {
        if ($hari > 0) {
            $this->hari += $hari;
            $this->total += $hari * $tarif;
        }
    }

    public function ringkasan(): string
    {
        return $this->kode . ' ' . $this->status;
    }
}
