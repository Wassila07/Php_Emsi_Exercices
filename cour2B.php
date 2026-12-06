<?php
//Tableau indexe:
$notes=[14, 16, 12];
$notes[]=18;
echo "Premier : ". $notes[0];
echo "<br> Dernier: ". $notes[3];
echo "<br> Nombre: ". count($notes); 

//Boucle foreach:
$notes = [14, 16, 12];
foreach ($notes as $note) {
    echo $note . "<br>"; 
} 

//for et foreach
for($i=0; $i<count($notes); $i++) {
    echo $notes[$i];
} 

//count et array_sum:
$notes=[14, 16, 7, 19];
$nombre= count($notes);
$total= array_sum($notes);
$moyenne= $total / $nombre;
echo "Effectifs: " .$nombre;
echo "<br> Total: " .$total;
echo "<br> Moyenne: " .$moyenne; 

//Tableau associatif:
    $etudiant = ["nom" => "Ahmed", "age" => 21, "filiere" => "Informatique"];
    foreach ($etudiant as $cle => $valeur){
        echo "$cle: $valeur<br>";
    } 

//Ajouter,Modifier,Supprimer:
    $eleve = ["nom" => "Wissal", "age" => 21] ;
    $eleve["ville"] = "Casablanca";
    $eleve["age"] = 22;
    unset( $eleve["nom"] );
    foreach ($eleve as $cle => $valeur) {
    echo "$cle: $valeur<br>";
    } 

//Tableau multidimensionnel:
$classe=[
    ["nom" => "Ali", "note" => 19, "Ville" => "Sale"],
    ["nom" => "Wissal", "note" => 20, "Ville" => "Mohamadia"],
    ["nom" => "Lina", "note" => 15, "Ville" => "Midelt"]
]; 
foreach ($classe as $e){ 
    echo $e["nom"] . " : " .  $e["note"]  . "de" .  $e["Ville"];
    echo "<br>";
} 

//Tableau HTML:
 echo "<table><tr><th>Nom</th><th>Note</th></tr>";
foreach ($classe as $e) {
    echo "<tr><td>{$e['nom']}</td>";
    echo "<td>{$e['note']}</td></tr>";
}
echo "</table>"; 

//Fonction+Tableau
function moyenne($notes) {
    if (count($notes) === 0) {
        return null;
    }
    return array_sum($notes) / count($notes);
}
$notes = [14, 16, 12];
echo moyenne($notes);
?>