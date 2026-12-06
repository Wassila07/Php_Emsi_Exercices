<?php

//L'appel et declaration:
function direBonjour() {
    echo "Bonjour Sila!";
}
direBonjour();
  echo "<br>";
direBonjour(); 


//Parametre et argument:
function somme($a,$b){
    return $a + $b;
}
$resultat = somme(4,7);
echo "Resultat = ". $resultat;


//Echo et return:
function afficherDouble($x) {
   echo $x *2;
}
function calculerDouble($x) {
   return $x *2;
}
  afficherDouble(5);
  $y = calculerDouble(5);
  echo "<br> Valeur = " .$y;


//Valeur par defaut:
function saluer($nom= "Etudiant") {
     echo "Bonjour " . $nom;
}
  echo saluer();
  echo "<br>";
  echo saluer("Wassila");


//La portee des variables:
 $nom = "Meryem";
function saluer($prenom) {
    $message = "Bonjour " . $prenom;
    return $message;
}
echo saluer($nom);


//Passage par valeur ou par reference:
 function augmenter($n) {
  $n++; }
  $a=5;
  augmenter($a);
  echo $a;

  function augmenterRef(&$n) {
    $n++; }
  augmenterRef($a);
  echo "/" .$a;
?>