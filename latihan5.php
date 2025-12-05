<?php
echo "<h2>Form Input Data</h2>";


echo "<b>Jenis Kelamin :</b><br>";
$gender = ["Laki-laki", "Perempuan"];
foreach ($gender as $item) {
    echo "<input type='radio' name='jk' value='$item'> $item <br>";
}
echo "<br>";


echo "<b>Hobi :</b><br>";
$hobi = ["Membaca", "Olahraga", "Musik"];
foreach ($hobi as $item) {
    echo "<input type='checkbox' name='hobi[]' value='$item'> $item <br>";
}
echo "<br>";


echo "<b>Program Studi :</b><br>";
$jurusan = ["-- Pilih Jurusan --","TKJ", "RPL", "Multimedia", "Bisnis Pariwisata"];
echo "<select name='jurusan'>";
foreach ($jurusan as $item) {
    echo "<option value='$item'>$item</option>";
}
echo "</select><br><br>";
?>
