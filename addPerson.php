<?php
// on reouvre la session pour pouvoir modifier persons (slide 125)
session_start();

// verif cote serveur, on ajoute seulement si les 3 champs sont remplis
if (isset($_POST["nom"]) && isset($_POST["prenom"]) && isset($_POST["points"])) {
	// recuperation des donnees envoyees en post (slide 92)
	$nom = trim($_POST["nom"]);
	$prenom = trim($_POST["prenom"]);
	$points = trim($_POST["points"]);

	if ($nom != "" && $prenom != "" && $points != "") {
		// ajout a la fin du tableau avec [] (slide 63), (int) pour avoir un nombre slide 130
		$_SESSION["persons"][] = ["nom" => $nom, "prenom" => $prenom, "points" => (int) $points];
	}
}

// retour vers la page principale
header('Location: index.php');
?>
