<?php

class Buku
{
    private $Penulis, $Penerbit, $Judul;

    public function __construct($judul, $penulis, $penerbit)
    {
        $this->Judul   = $judul;
        $this->Penulis = $penulis;
        $this->Penerbit = $penerbit;
    }

    public function setJudul($judul)
    {
        $this->Judul = $judul;
    }

    public function setPenulis($penulis)
    {
        $this->Penulis = $penulis;
    }

    public function setPenerbit($penerbit)
    {
        $this->Penerbit = $penerbit;
    }

    public function getJudul()
    {
        return $this->Judul;
    }

    public function getPenulis()
    {
        return $this->Penulis;
    }

    public function getPenerbit()
    {
        return $this->Penerbit;
    }
}

$objBuku = new Buku("Pemrograman CakePHP", "Fikri Ufayrah", "Aprilia Publisher");

echo "Judul Buku = \n" . $objBuku->getJudul() . "<br>";
echo "Penulis = \n" . $objBuku->getPenulis() . "<br>";
echo "Penerbit = \n" . $objBuku->getPenerbit();
