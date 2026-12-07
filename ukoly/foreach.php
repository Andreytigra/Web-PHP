<?php
// Ukol A
echo "Ukol A";
echo "<br>";



$movies = ["Inception", "The Grand Budapest Hotel", "Parasite", "Spirited Away"];
echo $movies[0];

echo "<br>";

echo $movies[count($movies) - 1];
$movies[] = "Interstellar";

echo "<br>";

echo "Celkovým počtem filmů je " . count($movies) . " filmu";



echo "<br>";
echo "--------------------------------------";
echo "<br>";
// Ukol B
echo "Ukol B";
echo "<br>";



echo "<ol>";
foreach($movies as $movie) {
    echo "<li>" . $movie . "</li>";
}
echo "</ol>";



echo "<br>";
echo "--------------------------------------";
echo "<br>";
// Ukol C
echo "Ukol C";
echo "<br>";



$grades = [1, 2, 1, 3, 2, 1, 4];

$sum = 0;
foreach($grades as $grade) {
    $sum += $grade;
}

echo "Soucet je " . $sum;
echo "<br>";
$average = $sum / count($grades);
round($average, 2);
echo "Prumer je ". $average;



echo "<br>";
echo "--------------------------------------";
echo "<br>";
// Ukol D
echo "Ukol D";
echo "<br>";



$temperatures = [18, 22, 25, 19, 27, 24, 16];
$pocetDnu = 0;
foreach($temperatures as $temperature) {
    if($temperature >= 23) {
        $pocetDnu++;
        echo $temperature;
        echo "<br>";
    }
}
echo "Pocet dnu je " . $pocetDnu;

echo "<br>";
echo "<br>";

// Ukol E

$product = [
    "Nazev" => "Kebab",
    "Kategorie" => "Jidlo",
    "Cena" => 150,
    "Skladem" => 999
];

foreach($product as $parametr => $value) {
    echo $parametr . " " . $value;
    echo "<br>";
}

echo "<br>";

// Ukol F

$coupons = ["LETO20", "STUDENT15", "VIP50"];
$enteredCoupon = "STUDENT15";

if(in_array($enteredCoupon, $coupons)) {
    echo "Kupon je platny";
} else {
    echo "Kupon je neplatny";
}

echo "<br>";
echo "<br>";

// Ukol G

$points = [12, 18, 25, 30];

foreach ($points as $point) {
    echo "Body: $point<br>";
}

echo "Poslední hodnota: " . $points[sizeof($points) - 1];

?>
