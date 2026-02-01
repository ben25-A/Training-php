<?php
//2.1
$couleurs =["rouge", "vert", "bleu"];
print_r($couleurs);
echo "<br>";
echo $couleurs[2];
echo "<br>";
$cpuleurs[1] = "violet";
$couleurs[] = "jaune";
echo "<br>";
unset($couleurs[1]);
print_r($couleurs);

echo "<br>";
echo "<br>";

//2.2
$personne = [
    "nom" => "Dupont",
    "age" => 30,
    "ville" => "Paris"
];

print_r($personne);
echo "<br>";
$personne["nom"];
$personne["age"] = 35;
$personne["Pays"] = "France";
unset($personne["ville"]);
print_r($personne);
echo "<br>";
echo "<br>";

//2.3
foreach($couleurs as $couleur) {
    print_r($couleurs) . "<br>";
}

for ($i = 0; $i < count($personne); $i++) {
    print_r($personne);
}
echo "<br>";
echo "<br>";

//2.4
$famille =[
    $membre1 = [
        "nom" => "Dupont",
        "age" => 30,
        "ville" => "Paris"
    ],
    $membre2 = [
        "nom" => "Jean",
        "age" => 40,
        "ville" => "Bordeaux"
    ]
];

foreach($famille as $famille) {
    print_r($famille) . "<br>";
}
echo "<br>";

for  ($i = 0; $i < count($famille); $i++) {
    echo "Personne " . ($i + 1) . " :\n";
    
    $cles = array_keys($famille[$i]);
    for ($j = 0; $j < count($cles); $j++) {
        $cle = $cles[$j];
        echo "  " . $cle . " : " . $famille[$i][$cle] . "\n";
    }
    echo "\n";
}

echo "<br>";
echo "<br>";

?>