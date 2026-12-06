<?php
//Exercice n1 
 echo "Bonjour<br>";
 echo "A tous";
 echo "<hr>";
 echo "Vive le php"; 


 //Exercice n2
     //Version 1
     echo '<ul>';
     for ($i=1; $i<=30; $i++){
        echo '<li>' . $i . '<sup>2</sup> =' . ($i *$i) .  '</li>';
     }
     echo '</ul>'; 
     //Version 2
     echo "<ul>";
     for ($i=1; $i<=30; $i++){
        $carre= $i * $i;
        echo "<li>$i<sup>2</sup>= $carre </li>";
     }
     echo "</ul>"; 

//Exercice n3
echo '<table border="2" cellpadding="7">';
echo '<tr><th></th>';
for ($j = 2; $j <= 9; $j++) {
    echo '<th>' . $j . '</th>';
}
echo '</tr>';
for ($i = 2; $i <= 9; $i++) {
    echo '<tr><th>' . $i . '</th>';
    for ($j = 2; $j <= 9; $j++) {
        if ($i == $j) {
            echo '<th>' . ($i * $j) . '</th>';
        } else {
            echo '<td>' . ($i * $j) . '</td>';
        }
    }
    echo '</tr>';
}
echo '</table>'; 

//Exercice n4
$personnes = array( 
'mdupond'=> array('prenom' => 'Martin', 'nom' => 'Dupond', 'age' => 25, 'ville' => 'Paris'), 
'jm'=> array('prenom' => 'Jean', 'nom' => 'Martin', 'age' => 20, 'ville' => 'Villetaneuse'), 
'toto'=> array('prenom' => 'Tom', 'nom' => 'Tonge', 'age' => 18, 'ville' => 'Epinay'), 
'arn'=> array('prenom' => 'Arnaud', 'nom' => 'Dupond', 'age' => 33, 'ville' => 'Paris'), 
'email'=> array('prenom'=>'Emilie', 'nom'=>'Ailta', 'age'=>46, 'ville'=>'Villetaneuse'), 
'dask' => array('prenom'=>'Damien', 'nom'=>'Askier','age'=>7,'ville'=>'Villetaneuse') 
); 
echo '<table border="1">';
echo '<tr><th>prenom</th><th>nom</th><th>age</th><th>ville</th></tr>';
foreach ($personnes as $p){
    echo "<tr><td>{$p['prenom']}</td><td>{$p['nom']}</td>";
    echo "<td>{$p['age']}</td><td>{$p['ville']}</td></tr>";
}
echo "</table>"; 

//Exercice n5
$clients = array(
 "client 1" => array("nom 1" => "Lesfer", "ville 1" => "Casablanca", "age 1" => "35"),
 "client 2" => array("nom 2" => "Karimi", "ville 2" => "Rabat", "age 2" => "47"),
 "client 3" => array("nom 3" => "Nawi", "ville 3" => "Tours", "age 3" => "58")
);
function afficher($t) {
    echo '<table border="1" cellpadding="9">';
    echo '<tr><th>Client</th><th>Nom</th><th>Ville</th><th>Age</th></tr>';
    foreach ($t as $reference => $infos) {
        echo "<tr><td>$reference</td>";
        foreach ($infos as $valeur) {
            echo "<td>$valeur</td>";
        }
        echo '</tr>';
    }
    echo '</table>';
}
afficher($clients);

$clients["client 7"] = array("nom 7" => "Zerktouni", "ville 7" => "Casablanca", "age 7" => "24");
afficher($clients);

function replace_key($tab) {
    $cles = array("nom", "ville", "age");
    $nouveau = array();
    foreach ($tab as $reference => $infos) {
        $i = 0;
        foreach ($infos as $valeur) {
            $nouveau[$reference][$cles[$i]] = $valeur;
            $i++;
        }
    }
    return $nouveau;
}
$clients = replace_key($clients);
echo '<pre>';
print_r($clients);
echo '</pre>';
?>

