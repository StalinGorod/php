<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Member</title>
</head>

<body>
    <form action="proses.php" method="post">
        <h3>Pendaftaran Member SSB Tarung Kampung</h3><br>
        <div>Nama Depan: <br><input type="text" name="nd" required></div><br>
        <div>Nama Belakang: <br><input type="text" name="nb" required></div><br>
        <div>Zodiak:<br>
            <select name="zodiak" required>
                <option value="++" selected>..::Silakan Pilih::..</option>
                <option value="aries">Aries</option>
                <option value="taurus">Taurus</option>
                <option value="gemini">Gemini</option>
                <option value="cancer">Cancer</option>
                <option value="leo">Leo</option>
                <option value="virgo">Virgo</option>
                <option value="libra">Libra</option>
                <option value="scorpio">Scorpio</option>
                <option value="sagitarius">Sagitarius</option>
                <option value="capricorn">Capricorn</option>
                <option value="aquarius">Aquarius</option>
                <option value="pisces">Pisces</option>
            </select>
        </div><br>
        <div>Agama:<br>
            <input type="checkbox" name="agama[]" value="Islam"> Islam <br>
            <input type="checkbox" name="agama[]" value="Selainislam"> Selain Islam <br>
            <input type="checkbox" name="agama[]" value="Alirankepercayaan"> Aliran Kepercayaan <br>
        </div><br>
        <div>Tipe Membership:<br>
            <input type="radio" name="member" value="Free"> Free <br>
            <input type="radio" name="member" value="Paid"> Paid <br>
        </div><br>
        <div>Kata-kata Hari Ini: <br><textarea name="pesan" cols="30" rows="5" required></textarea></div><br>
        <div><input type="submit" name="kirim" value="Kirim"></div>
    </form>
</body>

</html>