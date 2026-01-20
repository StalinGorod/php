<?php
class Manusia
{
    private $berat;
    private $tinggi;

    public function setBerat($brt)
    {
        $this->berat = $brt;
    }

    public function setTinggi($tgi)
    {
        $this->tinggi = $tgi;
    }

    public function getBerat()
    {
        return $this->berat;
    }

    public function getTinggi()
    {
        return $this->tinggi;
    }
}

$fikri = new Manusia();
$fikri->setBerat("65 kg");
$fikri->setTinggi("175 cm");

echo "Saya mempunyai berat badan " . $fikri->getBerat() . "<br>";
echo "dan tinggi tubuh saya " . $fikri->getTinggi();
