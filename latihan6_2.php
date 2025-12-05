<?php
echo "<h3>Mencari Luas Segiempat</h3>";
echo "<form method='post'>";
echo "Panjang : <input type='text' name='p'><br><br>";
echo "Lebar : <input type='text' name='l'><br><br>";
echo "<input type='submit' name='hitung' value='Hitung'>";
echo "</form><br>";

if(isset($_POST['hitung'])){
    $p = $_POST['p'];
    $l = $_POST['l'];
    $luas = $p * $l;

    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Panjang</th><th>Lebar</th><th>Luas</th></tr>";
    echo "<tr>";
    echo "<td>$p</td>";
    echo "<td>$l</td>";
    echo "<td>$luas</td>";
    echo "</tr>";
    echo "</table>";
}
?>
