<?php
class Perulangan3 {
    public function loop1() {
        for ($baris = 1; $baris <= 6; $baris++) {
            for ($kolom = 1; $kolom <= $baris; $kolom++) {
                echo $kolom . "&nbsp;";
            }
            echo "<br/>";
        }
    }

    public function loop2() {
        for ($baris = 6; $baris >= 1; $baris--) {
            for ($kolom = 1; $kolom <= $baris; $kolom++) {
                echo $kolom . "&nbsp;";
            }
            echo "<br/>";
        }
    }
}

$ObjekPerulangan = new Perulangan3();
echo "Jenis Perulangan 1 : <br/>";
echo $ObjekPerulangan->loop1() . "<br/>";
echo "Jenis Perulangan 2 : <br/>";
echo $ObjekPerulangan->loop2() . "<br/>";
?>
