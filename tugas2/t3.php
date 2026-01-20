<?php
class DataMhs
{
    public $nama;
    public $jurusan;
    public $kampus;

    public function lihatData()
    {
        echo "Nama Mahasiswa : $this->nama <br>";
        echo "Jurusan : $this->jurusan, $this->kampus";
    }
}

$mhs = new DataMhs();
$mhs->nama = "Fikri Ufayrah";
$mhs->jurusan = "Teknik Informatika";
$mhs->kampus = "Institut Teknologi Bisnis Riau Pesisir";
$mhs->lihatData();
