<?php
echo "<h3>Mencari Luas Segiempat</h3>";
echo "<form method='post'>";
echo "<table border='0' cellpadding='4'>";
echo "<tr><th>Panjang</th><th>Lebar</th></tr>";
for($i=1;$i<=3;$i++){
    echo "<tr>";
    echo "<td><input type='text' name='p[]'></td>";
    echo "<td><input type='text' name='l[]'></td>";
    echo "</tr>";
}
echo "</table><br>";
echo "<input type='submit' name='hitung' value='Hitung'>";
echo "</form><br>";

if(isset($_POST['hitung'])){
    $p = $_POST['p'];
    $l = $_POST['l'];

    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Panjang</th><th>Lebar</th><th>Luas</th></tr>";

    for($i=0;$i<count($p);$i++){
        $panjang = (float)$p[$i];
        $lebar = (float)$l[$i];
        $luas = $panjang * $lebar;
        echo "<tr>";
        echo "<td>$panjang</td>";
        echo "<td>$lebar</td>";
        echo "<td>$luas</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>
