<?php
function filtrerNotes ($notes) {
    $resultat = [];
    foreach ($notes as $note){
        if($note >= 10){
            $resultat[] = $note;
        }
    }
    return $resultat;
}
$notes = [15, 8, 12, 7, 18];
$notesFiltrees = filtrerNotes($notes);
echo "Les notes superieurs ou egales a 10 :";
echo "<br>";
foreach ($notesFiltrees as $note){
    echo $note . " ";
} 

    $note = [
        "Silaya" => 16,
        "Wassila" => 17,
        "Saad" => 10,
        "Sila" => 14,
        "Saif" => 8
        ];
        function moyenne ($note){
            $somme =0;
            foreach ($note as $nom => $note){
                $somme += $note;
            }
            return $somme / count($notes);
        }
        function filtrerNotes($notes) {
            $admis =[];
            foreach ($notes as $nom => $note){
                if($note >= 10){
                    $admis[$nom] =$note;
                }
            }
            return $admis;  
        }
        function rechercherEtudiant ($notes, $nom) {
            foreach ($notes as $etudiant => $note) {
                if ($etudiant === $nom)
                    return $note;
            }
        }
        return "Etudiant introuvable";

        echo "<h2>Gestion d'une classe</h2>";
        echo "<h3>Les étudiants admis</h3>";
        filtrerNotes ($notes);
?> 
