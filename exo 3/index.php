<?php
//3.1
$age = 25;
if ($age >= 18) {
    echo "Vous etes majeur";
} else {
    echo "Vous etes mineur";
}
echo "<br>";

//3.2
$age2 = 11;
if ($age2 < 12) {
    echo "Vous etes un enfant.";
} elseif ($age2 >=12 && $age2 <= 17) {
    echo "Vous etes un adolescent.";
} elseif ($age2 >= 18 ) {
    echo "Vous etes un adulte.";
}
echo "<br>";

//3.3
$sexe = "homme";

if ($sexe === "homme") {
    echo "Vous etes un homme";
} elseif ($sexe === "femme") {
    echo "Vous etes une femme.";
}
echo "<br>";

//3.4
if ($sexe === "femme" && $age2 >= 18) {
    echo "Vous êtes une femme majeure.";
} elseif ($sexe === "femme" && $age2 < 18){
    echo "Vous êtes une femme mineurs";
} elseif ($sexe === "homme" && $age2 <= 18){
    echo "Vous êtes une homme majeur";
} elseif ($sexe === "homme" && $age2 < 18){
    echo "Vous êtes une homme mineurs";
} elseif ($sexe === "homme" || $sexe === "femme") {
    echo "Vous êtes un homme ou une femme.";
} elseif ( ! $age2 < 18 ) {
    echo "Vous êtes majeur.";
}


if ($sexe === "femme") {
    echo "Vous êtes une femme.";
} elseif ($sexe === "homme") {
    echo "Vous êtes une homme.";
} elseif ($sexe === "homme") {
    echo "Vous êtes une homme.";
} elseif ($age2 < 12) {
    echo "Vous êtes un enfant.";
} elseif ($age2 <= 17) {
    echo "Vous êtes un adolescent.";
}elseif ($age2 <= 17) {
    echo "Vous êtes un adolescent.";
} elseif ($age1 >= 18) {
    echo "Vous êtes un adulte.";
}

//3.5
/*$age = 25;
if ($age >= 18) {
    echo "Vous etes majeur";
} else {
    echo "Vous etes mineur";
}
echo "<br>";*/

$verification = ($age >= 18) ? "vous êtes majeur." : "vous êtes mineurs";
echo $verification;
echo "<br>";

//3.6
$connecte = true;
$connexion = ($connecte == true) ? "Bienvenue !" : "Veuillez-vous connecter";
echo $connexion;
echo "<br>";


?>