<?php
//Exercice 1
$notes=14;
if ($notes >= 16) {
   echo "Excellent!";
} elseif ($notes >= 12 && $notes <= 16) {
   echo "Bien";
} elseif ($note >= 10) {
    echo "Assez bien";
} else {
    echo "Insuffisant";
} 

//Exercice 2
$jour=5;
switch ($jour) {
    case 1: echo "Lundi"; break;
    case 2: echo "Mardi"; break;
    case 3: echo "Mercredi"; break;
    case 4: echo "Jeudi"; break;
    case 5: echo "Vendredi"; break;
    case 6: echo "Samedi"; break;
    case 7: echo "Dimanche"; break;
    default: echo "Jour Invalide";
} 

//Exercice 3
for ($i = 1; $i <= 20; $i++) {
    echo $i . " ";
}
echo "<br>";
for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) {
        echo $i . " ";
    }
} 

//Exerice 4
$n = 19;                 
while ($n >= 0) {       
    echo $n . " ";
    $n--;
} 

//Exerice 5
$etudiant = ["nom" => "Ahmed", "age" => 21, "filiere" => "Informatique"];
 foreach ($etudiant as $cle => $valeur) {
    echo "$cle : $valeur <br>";
 }
 echo "<hr>";
 $etudiant ["ville"] = "Casablanca";
 echo "Apres l'ajout : <br>";
  foreach ($etudiant as $cle => $valeur) {
    echo "$cle : $valeur <br>";
 } 

//Exercice 6
$notes = ["Ali" => 15, "Sara" => 18, "Khalid" => 9, "Yasmine" => 12, "Rachid" => 7];
$admis = 0;    
foreach ($notes as $nom => $note) {
    echo "$nom : $note <br>";
     if ($note >= 10) { 
        $admis++; } 
}
echo "Nombre d'etudiants avec une note >= 10 : " . $admis; 

//Exercice 7
$produits = ["Ordinateur" => 5000, "Souris" => 50, "Clavier" => 120, "Ecran" => 800];
foreach ($produits as $nom => $prix) {          
    if ($prix > 100) {
        echo "$nom : $prix<br>";
    }
}
$total = array_sum($produits);
echo "<br> Total : " . $total; 

//Exercice 8
function somme($a, $b) {
    return $a + $b;
}
function afficheMessage($nom) {
    echo "Bonjour " . $nom;
}
echo somme(4, 7);
echo "<br>";
afficheMessage("Sila");

//Exercice 9
function moyenne($notes) {
    if (count($notes) === 0) {
        return null;
    }
    return array_sum($notes) / count($notes);
}
function filtrerNotes($notes) {
    $resultat = [];
    foreach ($notes as $nom => $note) {
        if ($note >= 10) {
            $resultat[$nom] = $note;
        }
    }
    return $resultat;
}
$notes = ["Ali" => 15, "Sara" => 18, "Khalid" => 9, "Yasmine" => 12, "Rachid" => 7];
echo "Moyenne : " . moyenne($notes) . "<br>";
foreach (filtrerNotes($notes) as $nom => $note) {
    echo "$nom : $note<br>";
}

//Exercice 10
function rechercherEtudiant($etudiants, $nom) {
    foreach ($etudiants as $nomEtudiant => $note) {
        if ($nomEtudiant == $nom) {
            return $note;
        }
    }
    return "Etudiant non trouve";
}
$notes = ["Ali" => 15, "Sara" => 18, "Khalid" => 9, "Yasmine" => 12, "Rachid" => 7];
echo rechercherEtudiant($notes, "Sara");
echo "<br>";
echo rechercherEtudiant($notes, "Omar");

?>

