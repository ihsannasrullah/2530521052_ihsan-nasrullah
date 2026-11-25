<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
$pass=0;
function check(bool $ok, string $label): void { 
        global $pass; if(!$ok) throw new RuntimeException('FAIL: '.$label); $pass++; echo "PASS: $label\n";
        }
function fails(callable $fn, string $exception, string $label): void {
        try{$fn();}catch(Throwable $e){check($e instanceof $exception,$label);return;}throw new RuntimeException('FAIL: '.$label);
        }
$r=new StudentRepository();
$a=new RegularStudent('M01','Alya','Informatika',5000000);
$b=new ScholarshipStudent('M02','Bima','SI',5000000,40);
$c=new InternationalStudent('M05','Chen','Informatika',5000000,'China',1500000);

check($a instanceof Student,'Inheritance regular');
check($b instanceof Student,'Inheritance scholarship');
check($c instanceof Student,'Inheritance international');
check($a->calculateFee()===5000000.0,'Overriding biaya reguler');
check($b->calculateFee()===3000000.0,'Overriding biaya beasiswa');
check($c->calculateFee()===6500000.0,'Overriding biaya internasional');
check(str_contains($c->summary(),'[International - China]'),'Summary mahasiswa internasional');
check(str_contains($b->summary(),'[Beasiswa]'),'Overriding + parent::');

$r->create($a);$r->create($b);$r->create($c);
check(count($r->all())===3,'Create tiga tipe mahasiswa');
check($r->find('M05') === $c,'Repository menerima child class tanpa mengetahui nama class');
check($r->find('M02')===$b,'Read');
fails(fn()=>$r->create($a),InvalidArgumentException::class,'NIM duplikat ditolak');
$r->update('M01',new RegularStudent('M03','Cici','Informatika',4000000));
check($r->find('M01')===null && $r->find('M05')!==null,'Update NIM');
$r->delete('M03');
check(count($r->all())===2,'Delete');
class TestCalculator {
    public function add(int ...$numbers): int { return array_sum($numbers); }
}
$calc = new TestCalculator();
check($calc->add(10,20)===30,'Variadic add dua angka');
check($calc->add(10,20,30)===60,'Variadic add tiga angka');

$p=new StudentPresenter();
check($p->showData('Alya')==='Nama: Alya','__call satu argumen');
check(str_contains($p->showData('M01','Alya'),'NIM:'),'__call dua argumen');
check(str_contains($p->showData('M01','Alya','TI'),'Prodi:'),'__call tiga argumen');
check($p->showData('M05','Chen','Informatika')==='NIM: M05, Nama: Chen, Prodi: Informatika','__call tiga string sesuai tugas');
fails(fn()=>$p->showData(),InvalidArgumentException::class,'__call argumen invalid');
fails(fn()=>$p->showData('M04','Dina',123),InvalidArgumentException::class,'__call menolak argumen bukan string');
fails(fn()=>$p->showData('M04','Dina','TI','Semester 3'),InvalidArgumentException::class,'__call menolak jumlah argumen berlebih');
fails(fn()=>$p->unknown(),BadMethodCallException::class,'__call method invalid');
fails(fn()=>new ScholarshipStudent('M04','Dina','TI',1000,101),InvalidArgumentException::class,'Diskon invalid');
check((new ReflectionMethod(Student::class,'getId'))->isFinal(),'Final method tidak boleh override');
echo "TOTAL: $pass tests passed\n";
