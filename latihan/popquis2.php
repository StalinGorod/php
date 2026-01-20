<?php

class JoranPancing
{
    public $merk;
    public $panjang;
    public $bahan;
    public $kapasitasReel;
    public $ikanTertangkap = [];

    public function __construct($merk, $panjang, $bahan, $kapasitasReel)
    {
        $this->merk = $merk;
        $this->panjang = $panjang;
        $this->bahan = $bahan;
        $this->kapasitasReel = $kapasitasReel;
    }

    public function tambahIkan($ikan)
    {
        $this->ikanTertangkap[] = $ikan;
    }

    public function bersihkanJoran()
    {
        echo "<br>Joran pancing dibersihkan";
    }

    public function tampilkanHasil()
    {
        echo "Merk: " . $this->merk . "<br>";
        echo "Panjang: " . $this->panjang . " meter<br>";
        echo "Bahan: " . $this->bahan . "<br>";
        echo "Kapasitas Reel: " . $this->kapasitasReel . " meter<br><br>";

        foreach ($this->ikanTertangkap as $ikan) {
            echo "Ikan tertangkap: " . $ikan . "<br>";
        }

        echo "Ikan yang tertangkap: ";
        echo implode(", ", $this->ikanTertangkap);

        $this->bersihkanJoran();
    }
}


$joran = new JoranPancing(
    "Shimano",
    2.5,
    "Carbon Fiber",
    100
);

$joran->tambahIkan("Ikan Hiu");
$joran->tambahIkan("Ikan Kerapu");
$joran->tambahIkan("Ikan Tongkol");
$joran->tampilkanHasil();
