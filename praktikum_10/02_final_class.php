<?php
final class Kendaraan {
    public function berjalan() { echo "Kendaraan sedang berjalan"; }
}
$objek = new Kendaraan();
$objek->berjalan();

// Eksperimen terpisah: class Mobil extends Kendaraan {}
// Akan menghasilkan error karena Kendaraan adalah final class.
