<?php
declare(strict_types=1);

final class InternationalStudent extends Student
{
    public function __construct(
        string $id,
        string $name,
        string $major,
        float $baseFee,
        private string $country,
        private float $internationalFee
    ) {
        if (trim($country) === '' || !is_finite($internationalFee) || $internationalFee < 0) {
            throw new InvalidArgumentException('Negara dan biaya tambahan mahasiswa internasional tidak valid.');
        }

        parent::__construct($id, $name, $major, $baseFee);
    }

    public function getType(): string
    {
        return 'international';
    }

    public function calculateFee(): float
    {
        return $this->baseFee + $this->internationalFee;
    }

    public function summary(): string
    {
        return parent::summary() . ' [International - ' . $this->country . ']';
    }
}
