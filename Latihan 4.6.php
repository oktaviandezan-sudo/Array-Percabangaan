<?php
class Perulangan1 {
    public function looping() {
        for ($x = 1; $x <= 10; $x++) {
            echo $x . "<br/>";
        }
    }
}

$ObjekPerulangan = new Perulangan1();
echo $ObjekPerulangan->looping();
?>
