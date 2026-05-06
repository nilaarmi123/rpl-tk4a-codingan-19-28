<?php

$angka = 1;

while (true) {
    echo "Hello Break : " . $angka . 
"<br>";
    $angka++;

    if ($angka > 10) {
        break;
    }
}

?>