<?php
//Syntaxe minimale:
echo "Bonjour<br>";
echo "A tous<hr>"; 
echo "vive le php !";

//Variables:
$nom = "Sara"; 
$age = 20; 
$note = 14.5; 
echo "Nom : " . $nom; 
echo "<br>Age : " . $age; 
echo "<br>Note : " . $note;

//Conditions:
$note = 14; 
if ($note >= 16) { 
    echo "Tres bien"; 
    } elseif ($note >= 10) { 
        echo "Admis"; 
        } else { echo "Ajourne";
         }

 ?>
