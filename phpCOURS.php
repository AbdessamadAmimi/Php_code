<?php

/*echo 'Saisir une chaine de caractere : ';
$c = readline();
 var_dump($c); plus des info */

/*echo 'Saisir une chaine de caractere : ';
$c = readline();
$reverse = strtolower(strrev($c)) ;
if(strtolower(strrev($c)) == $reverse){echo "Vrai";}
else{echo "Faux";} on reverse le mot et si il reste le meme sens affichant Vrai */

//$notes = [10,20,13];
//
//array_push($notes,20,16);
//
//$reverseNotes = array_reverse($notes); //renverser les elements d un tableau
//print_r($reverseNotes);
//
//$croissantNotes = sort($notes);
//print_r($croissantNotes);
//
//print_r($notes);
//
//$n = count($notes); // number des elements du tableau
//$s = array_sum($notes); // somme des elements du tableau
//
//$moyenn = $s / $n;
//$moyenne = round($moyenn , 2); // nombre de nombre apres virgule
//echo $moyenne;

//while(true){
//    echo 'Saisir un mot : ';
//    $mot = readline();
//    if($mot == ''){
//        exit('Fin de programme');
//    }
//    $renverse = strtolower(strrev($mot));
//    if ($renverse == $mot){
//   echo "Vrai \n";}
// else { echo ("Faux \n"); }}


//$insultes = ["yes" , "no"];
//
//echo "Entrer une phrase : ";
//$phrase = readline();
//
//foreach ($insultes as $insulte) {
//   $taille  = strlen($insulte); //nombre de alphabet dans ce mot = $taille
//   $replace = str_repeat("*", $taille); // $replace = $taille * (*) \\ exemple : si ($taille = 6)  alors ($replace = ******)
//   $phrase  = str_replace($insulte, $replace, $phrase);
//   echo "$taille \n";
//}
//echo "$phrase";

//$insultes = ["fuck" , "shit"];
//echo "Entrer une phrase : ";
//$phrase1 = readline();
//
//$phrase = strtolower($phrase1); // de majuscule a miniscule
//
//foreach ($insultes as $insulte) {
//    $premier = substr($insulte , 0 ,1); // substr (le mot , le point de depart(depuis 0) , nombre des lettres)
//    $taille  = strlen($insulte) - 1;
//    $replace = $premier . str_repeat("*", $taille); // ecrire la lettre premiere et les autres lettres comme *
//    $phrase  = str_replace($insulte, $replace, $phrase);
//}
//$phrase2 = strtoupper($phrase); // de miniscule a majuscule
//echo $phrase2;

//echo "Ecrire une phrase : ";
//$text = readline();
//
//$nombre = str_word_count($text);
//
//echo $nombre;


//function trouverPGCD($a, $b)
//{
//    // Utilisation de l'algorithme d'Euclide
//    while ($b != 0) {
//        $temp = $b;
//        $b = $a % $b;
//        $a = $temp;
//    }
//    return $a;
//}
//
//// Exemple d'utilisation
//$nombre1 = readline();
//$nombre2 = readline();
//echo "Le PGCD de $nombre1 et $nombre2 est: " . trouverPGCD($nombre1, $nombre2);

//function bonjour($nom){
//    if($nom == null){
//        return "Bonjour \n";
//    }
//    else {return "Bonjour $nom \n";
//    }
//}
//$moi = readline();
//$salut = bonjour($moi);
//echo "$salut \n";

//function produit($a , $b ){
//    $p = $a * $b;
//    echo "Le produit de $a et $b est : ";
//    return $p;
//}
//{
//echo "Saisir un 1er entier : ";
//$x = readline();
//echo "Saisir un 2eme entier : ";
//$y = readline();
//$resultat = produit($x, $y);
//echo "$resultat";
//}

//function maximum($a , $b , $c)
//{
//    $max = $a;
//    if ($b > $max) { $max = $b; }
//    if ($c > $max) { $max = $c; }
//echo "Le max est : ";
//    return $max;
//}
//echo "Saisir un 1er entier : ";
//$x = readline();
//echo "Saisir un 2eme entier : ";
//$y = readline();
//echo "Saisir un 3eme entier : ";
//$z = readline();
//$resultat = maximum($y, $x, $z);
//echo $resultat;


//$creneaux = [];// tableau nome crenaux
//while (true) {
//    echo "Heure d ouverture : ";
//    $debut = (int)readline();
//    echo "Heure de fermeture : ";
//    $fin = (int)readline();
//    if ($debut >= $fin) {
//        echo "Ereur car l heure d ouverture : ($debut) est sup a l heure de fermeture : ($fin)";
//    } else {
//        $creneaux[] = [$debut, $fin];
//        echo "Voulez vous enregistrer un nouveau creneaux(o/n):";
//        $action = readline();
//        if ($action === 'n') {
//            break;
//        }
//    }
//}
//while (true) {
//    echo "A quel heure voulez vous visiter le magasin : ";
//    $heure = readline();
//    if ($heure == 'fin'){break;}
//    else {
//        $creneauxTrouve = false;
//        foreach ($creneaux as $creneau) {
//            if ($heure >= $creneau[0] && $heure <= $creneau[1]) {
//                $creneauxTrouve = true;
//                break;
//            }
//        }
//        if ($creneauxTrouve) {
//            echo "Le magasin sera ouvert \n";
//        } else {
//            echo "Le magasin sera ferme \n";
//        }
//    }
//
//}

$notes = [];
while(true){
    echo'Entrer une note : ';
    $action = readline();
    if($action === 'fin'){
        break;
    }else{
        $notes[]=(int)$action;
    }
}
foreach($notes as $note){
    echo"-$note\n";
}








