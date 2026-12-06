<?php
// on lance la session avant le html (slide 125)
session_start();

// la 1ere fois persons n'existe pas encore dans la session, isset slide 130
if (!isset($_SESSION["persons"])) {
	// tableau de personnes, chaque personne est un tableau associatif (slide 64)
	$_SESSION["persons"] = [
		["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
		["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
		["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
	];
}

$persons = $_SESSION["persons"];
$lignes = 0;
$points = 0;
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>TP6 PHP part 2</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="table_container">
			<table>
				<tr>
					<th class="col_number">N°</th>
					<th class="col_text">Nom</th>
					<th class="col_text">Prénom</th>
					<th class="col_number">Points</th>
					<th class="col_chkbox">Select</th>
				</tr>
				<?php
				// php melange avec le html (slide 27), une ligne par personne avec foreach (slide 69)
				foreach ($persons as $person) {
					$lignes++;
					$points += $person["points"]; // operateurs slide 66
					echo "<tr class='row'>";
					echo "<td class='col_number'>" . $lignes . "</td>";
					echo "<td class='col_text'>" . $person["nom"] . "</td>";
					echo "<td class='col_text'>" . $person["prenom"] . "</td>";
					echo "<td class='col_number'>" . $person["points"] . "</td>";
					echo "<td class='col_chkbox'><input type='checkbox'></td>";
					echo "</tr>";
				}
				?>
			</table>
			<div id="container_summary">
				<p id="p1"><?php echo $lignes; ?> ligne(s)</p>
				<p id="p3">Total point(s)= <?php echo $points; ?></p>
			</div>
			<!-- chaque bouton est un petit formulaire qui envoie vers une autre page (slide 6) -->
			<div id="container_btn">
				<form action="dataJson.php" method="get">
					<button class="btn-consol">Console Tableau</button>
				</form>
				<form action="formDelete.php" method="get">
					<button class="btn-del">Supprimer</button>
				</form>
				<form action="formAdd.php" method="get">
					<button class="btn-add">Ajouter</button>
				</form>
			</div>
		</div>
	</body>
</html>
