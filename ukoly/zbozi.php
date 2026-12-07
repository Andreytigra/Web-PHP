<?php

$items = ["Klávesnice", "Myš", "Monitor", "Sluchátka", "Webkamera"];
$prices = [890, 450, 4200, 1150, 990];

echo "<ul>";
foreach($items as $item) {
    echo "<li>" . $item . "</li>";
}
echo "</ul>";

echo "<br>";

$soucet = 0;
foreach($prices as $price) {
    $soucet += $price;
}

echo "Soucet je " . $soucet;
echo "<br>";
echo "Prumer je ". ($soucet / sizeof($prices));

echo "<br>";

$soucetCen = 0;
foreach($prices as $price) {
    if($price > 1000) {
        $soucetCen++;
    }
}

echo "Pocet cen vyssi nez 1000 je " . $soucetCen;

$supplier = [
    "Firma" => "CoolFirma",
    "Mesto" => "Plzen",
    "ICO" => "123456789",
    "Doprava zdarma" => "Ne"
];

echo "<table>";

foreach($supplier as $key => $value) {
    echo "<tr>";
    echo "<th>";
    echo $key;
    echo "</th>";
    echo "<td>";
    echo $value;
    echo "</td>";
    echo "</tr>";
}

echo "</table>";







?>
