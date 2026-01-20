<?php

class Kendaraan
{
    protected $jenis = "Kendaraan Roda Empat";

    public function jenisKendaraan()
    {
        echo "Ini adalah class kendaraan <br>";
    }
}

class Mobil extends Kendaraan
{
    public function jenisMobil()
    {
        echo "ini adalah class dari mobil <br>";
    }

    public function panggilJenisKendaraan()
    {
        echo "mobil ada turunan dari : $this->jenis <br>";
    }
}

$objekMobil = new Mobil();
$objekMobil->jenisKendaraan();
$objekMobil->jenisMobil();
$objekMobil->panggilJenisKendaraan();
