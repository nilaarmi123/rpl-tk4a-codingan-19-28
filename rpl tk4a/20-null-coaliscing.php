<?php


$var1 = [
    "name" => "armi",
    "age" => 21,
    "city" => "sikur",
];

$var2 = $var1["name"] ??"rena";
echo $var2;