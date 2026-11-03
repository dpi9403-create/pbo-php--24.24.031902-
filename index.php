<?php
// LAB 1 — Gaya prosedural vs OOP
// Spesifikasi: class Buku dengan constructor(string $judul, string $penulis, int $tahun)
//              dan method info(): string yang memuat judul & tahun.

// 1) Versi prosedural
$buku = [
    ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
    // TODO: tambahkan 2 buku lagi
    ['judul' => 'Jika kucing lenyap dari dunia', 'penulis' => 'Genki Kawamura', 'tahun' =>  2012],
    
    ['judul' => 'Sebuah seni bersikap bodo amat', 'penulis' => 'Mark Manson', 'tahun' => 2016],
];
foreach ($buku as $b) {
    echo "{$b['judul']} - {$b['penulis']} ({$b['tahun']})\n";
}

// 2) Versi OOP
class Buku
{
    // TODO: properti, constructor, dan method info()
    // properti
    public string $judul;
    public string $penulis;
    public int $tahun;

    // contructor
    public function __construct(
        string $judul,
        string $penulis,
        int $tahun
    ) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    // Method untuk menampilkan informasi buku
    public function info(): string
    {
        return "{$this->judul} - {$this->penulis} ({$this->tahun})";
    }
}

// TODO: buat 3 object Buku lalu tampilkan info()-nya
$buku1 = new Buku('Laskar Pelangi', 'Andrea Hirata', 2005);

$buku2 = new Buku('Jika kucing lenyap dari dunia', 'Genki Kawamura', 2012);

$buku3 = new Buku('Sebuah seni bersikap bodo amat', 'Mark Manson', 2016);

// Menampilkan informasi objek buku
echo $buku1->info() . "\n";
echo $buku2->info() . "\n";
echo $buku3->info() . "\n";