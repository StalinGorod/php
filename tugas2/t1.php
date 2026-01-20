<?php
class Mobil
{

    public $warna;
    public $merk;

    public function __construct($warnaMobil, $merkMobil)
    {
        $this->warna = $warnaMobil;
        $this->merk  = $merkMobil;
    }

    public function gas()
    {
        echo "Mobil maju";
    }

    public function rem()
    {
        echo "Mobil berhenti";
    }
}

$mobil = new Mobil("Silver", "Aston Martin");

echo "Mobil saya warna " . $mobil->warna;
echo "<br>";
echo "Mobil saya merk " . $mobil->merk;
