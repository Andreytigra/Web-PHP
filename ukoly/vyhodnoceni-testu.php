<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];

$max = 30;
$uspesnost = 15;

// A

echo "<h2>A – Základní údaje</h2>";

$points[] = 24;

echo "Celkovy pocet zaku " . count($points);
echo "<br>";
echo "Prvni index " . $points[0];
echo "<br>";
echo "Posledni index " . $points[count($points) - 1];
echo "<br>";

// B

echo "<h2>B – Seznam výsledků</h2>";

echo "<ol>";
foreach($points as $point) {
    echo "<li>" . $point . " bodu" . "</li>";
}
echo "</ol>";

echo "<br>";

// C

echo "<h2>C – Součet a průměr</h2>";

$sum = 0;
foreach($points as $point) {
    $sum += $point;
}

echo "Celkovy pocet je " . $sum . " bodu";
echo "<br>";
$prumer = $sum / count($points);
$prumer = round($prumer, 2);
echo "Prumer je " . $prumer . " bodu";

echo "<br>";

// D

echo "<h2>D – Úspěšnost žáků</h2>";

$splnilo = 0;
$nesplnilo = 0;

foreach($points as $point) {
    if($point >= $uspesnost) {
        $splnilo++;
    } else {
        $nesplnilo++;
    }

}

echo "Test splnilo $splnilo zaku";
echo "<br>";
echo "Test nesplnilo $nesplnilo zaku";

echo "<br>";

// E

echo "<h2>E – Výborní a maximum</h2>";

$pocetUspesnychZaku = 0;

foreach($points as $point) {
    if($point > $max) {
        echo "Pocet bodu nemuze byt vetsi nez $max";
        echo "<br>";
    } else if($point >= 25) {
        $pocetUspesnychZaku += 1;
    }
}

echo "Pocet uspesnych zaku je " . $pocetUspesnychZaku . " zaku";


?>
