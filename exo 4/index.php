<?php
//4.1
$nombre = 54;

for ($i=0 ; $i == 10; $i++) {
    $produit = $i * $nombre;
    echo "$i x $nombre = $produit";
    echo "<br>";
}

//4.2
$score = 0;

while ($score < 20) {
    $random = rand(1, 6);
    $score += $random;
    echo "Lancer : $random — Score actuel : $score";
    echo "<br>";
}
echo "Vous avez atteint ou dépassé 20 points.";

echo "<br>";
//4.3

$saisiNombre = 41;
do {
    if ($saisiNombre <= 0) {
        echo "ERREUR, re saisir le nombre.";
    } 
} while ($saisiNombre > 0);
echo "Merci, vous avez saisi un nombre positif : $saisiNombre.";



?>