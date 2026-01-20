<?php
if (isset($_POST['kirim'])) {
    $nd = $_POST['nd'];
    $nb = $_POST['nb'];
    $zodiak = $_POST['zodiak'];
    $agama = $_POST['agama'];
    $member = $_POST['member'];
    $pesan = $_POST['pesan'];

    if ($zodiak == '++') {
        echo "Anda Belum Memilih Zodiak";
    } elseif ($zodiak == 'aries') {
        $ket = "Aries";
    } elseif ($zodiak == 'taurus') {
        $ket = "Taurus";
    } elseif ($zodiak == 'gemini') {
        $ket = "Gemini";
    } elseif ($zodiak == 'cancer') {
        $ket = "Cancer";
    } elseif ($zodiak == 'leo') {
        $ket = "Leo";
    } elseif ($zodiak == 'virgo') {
        $ket = "Virgo";
    } elseif ($zodiak == 'libra') {
        $ket = "Libra";
    } elseif ($zodiak == 'scorpio') {
        $ket = "Scorpio";
    } elseif ($zodiak == 'sagitarius') {
        $ket = "Sagitarius";
    } elseif ($zodiak == 'capricorn') {
        $ket = "Capricorn";
    } elseif ($zodiak == 'aquarius') {
        $ket = "Aquarius";
    } elseif ($zodiak == 'pisces') {
        $ket = "Pisces";
    }

    if (isset($nd) && isset($nb) && isset($ket) && isset($agama) && isset($member) && isset($pesan)) {
        echo "<h1>Ringkasan Pendaftaran</h1>";
        echo "Nama Depan: $nd <br><br>";
        echo "Nama Belakang: $nb <br><br>";
        echo "Zodiak: $ket <br><br>";
        echo "Agama: ";
        foreach ($agama as $a) {
            echo "$a <br><br>";
        }
        echo "Tipe Membership: " . $member . "<br><br>";
        echo "Kata-kata Hari Ini: " . $pesan . "<br><br>";
    }
}
