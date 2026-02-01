<?php
//1.1
$age = 18; 
$taille = 1.70;
$nom = "Benjamin";
$est_majeur = true;

//1.2
$a = 16; 
$b = 67;

$somme = $a + $b;
$difference = $a - $b;
$produit = $a * $b; 
$quotient = $a / $b;

//1.3
$phrase = "Je m'appelle ". $nom. " et j'ai ". $age ."ans";

//1.4
$a = 1;
$b = 3;

$c = $a += $b;

//1.5
$age_str = "17";
$age_int = intval($age_str);
var_dump($age_int);

$age_str2 = strval($age_str);
var_dump($age_str2);

//1.6
echo "<br>";
echo $a;
echo "<br>";
echo $b;
echo "<br>";
echo $somme;
echo "<br>";
echo $difference;
echo "<br>";
echo $produit;
echo "<br>";
echo $quotient;
echo "<br>";
echo $phrase;
echo "<br>";
echo $c;
?>