<?php
declare(strict_types=1);

class Hewan {
    public function suara(): string { return 'Suara hewan'; }
}
class Kucing extends Hewan {
    public function suara(): string { return 'Meong!'; }
}
class Anjing extends Hewan {
    public function suara(): string { return 'Guk guk!'; }
}
class Ayam extends Hewan {
    public function suara(): string { return 'Kukuruyuk!'; }
}
class Sapi extends Hewan {
    public function suara(): string { return 'Mooo!'; }
}
class Bebek extends Hewan {
    public function suara(): string { return 'Kwek kwek!'; }
}

function bunyikan(Hewan $objek): void {
    echo htmlspecialchars($objek->suara(), ENT_QUOTES, 'UTF-8') . "<br>\n";
}

$daftarHewan = [
    new Kucing(), new Anjing(), new Ayam(),
    new Sapi(), new Bebek()
];
foreach ($daftarHewan as $hewan) {
    bunyikan($hewan);
}
