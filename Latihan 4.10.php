<?php
// ====================
// Contoh 1: Increment 10 sampai 100
// ====================
echo "Contoh 1: Increment 10 sampai 100<br/>";
$i = 0;
while($i < 101)
{
    echo $i;
    echo "<br/>";
    $i = $i + 10;
}

echo "<hr/>";

// ====================
// Contoh 2: Nested Loop (Perulangan Bersarang)
// ====================
echo "Contoh 2: Nested Loop (Perulangan Bersarang)<br/>";
$a = 1;
while($a < 11)
{
    $b = 1;
    while($b < 11)
    {
        echo $b . ", ";
        $b++;
    }
    $a++;
    echo "<br/>";
}

echo "<hr/>";

// ====================
// Contoh 3: Continue Statement (Skip angka 7)
// ====================
echo "Contoh 3: Continue Statement (Skip angka 7)<br/>";
$a = 1;
while($a < 11)
{
    if ($a == 7) {
        $a++;
        continue;
    }
    echo $a . "<br/>";
    $a++;
}
?>
