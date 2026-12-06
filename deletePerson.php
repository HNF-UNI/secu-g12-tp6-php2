<?php
// on reouvre la session (slide 125)
session_start();

if (isset($_SESSION["persons"]) && isset($_POST["id"]) && trim($_POST["id"]) != "") {
	// l'id recu en post (slide 92), converti en entier slide 130
	$id = (int) $_POST["id"];

	// verif que l'id existe bien dans le tableau, count slide 65
	if ($id >= 1 && $id <= count($_SESSION["persons"])) {
		// le N° commence a 1 mais l'indice a 0 donc id - 1, array_splice slide 65
		array_splice($_SESSION["persons"], $id - 1, 1);
	}
}

// retour vers la page principale
header('Location: index.php');
?>
