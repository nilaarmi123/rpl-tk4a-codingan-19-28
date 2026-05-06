<?php

function cekDiskon($totalBelanja = 0) {
    if ($totalBelanja >= 100000) {
        echo "Anda mendapatkan diskon";
    } else {
        echo "Anda tidak mendapatkan diskon";
    }
}

cekDiskon(150000);

?>