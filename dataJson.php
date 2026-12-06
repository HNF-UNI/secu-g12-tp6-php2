<?php
// on reouvre la session pour lire persons (slide 125)
session_start();

$persons = [];
if (isset($_SESSION["persons"])) {
	$persons = $_SESSION["persons"];
}

// nombre de lignes avec count (slide 65)
$lignes = count($persons);

$points = 0;
foreach ($persons as $person) {
	$points += $person["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Console Tableau</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="json_container">
			<p>
				<?php
				// les 3 variables encodees en json (slide 132)
				echo json_encode([
					"data" => $persons,
					"lignes" => $lignes,
					"points" => $points
				], JSON_PRETTY_PRINT);
				?>
			</p>
			<form action="index.php" method="get">
				<button class="btn-form">Retour</button>
			</form>
		</div>
	</body>
</html>
