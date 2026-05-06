<?php

function cekUmur($umur) {
    if ($umur >= 17) {
        echo "Anda sudah cukup umur";
    } else {
        echo "Anda masih di bawah umur";
    }
}

cekUmur(15);

?>