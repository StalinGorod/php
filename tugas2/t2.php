<?php
class Binatang
{
    public $nama;
    public $jenis;

    public function __construct($nama, $jenis)
    {
        $this->nama  = $nama;
        $this->jenis = $jenis;
    }

    public function infoBinatang()
    {
        echo "Nama: {$this->nama}, Jenis: {$this->jenis}<br>";
    }
}

class Kucing extends Binatang
{
    public $suara;

    public function __construct($nama, $jenis, $suara)
    {
        parent::__construct($nama, $jenis);
        $this->suara = $suara;
    }

    public function suaraKucing()
    {
        echo "Kucing saya namanya {$this->nama} suaranya {$this->suara}<br>";
    }

    public function infoKucing()
    {
        $this->infoBinatang();
        $this->suaraKucing();
    }
}

$kucing = new Kucing("Boby", "Kucing Munchkin", "Meong");
$kucing->infoKucing();
