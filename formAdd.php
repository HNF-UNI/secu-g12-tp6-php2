<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Ajouter une personne</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="form_container">
			<!-- les donnees partent vers addPerson.php avec la methode post (slide 92) -->
			<form action="addPerson.php" method="post">
				<p>
					<label>Nom:</label>
					<input type="text" name="nom">
				</p>
				<p>
					<label>Prénom:</label>
					<input type="text" name="prenom">
				</p>
				<p>
					<label>Points:</label>
					<input type="number" name="points">
				</p>
				<button type="submit" class="btn-form">Ajouter</button>
			</form>
			<form action="index.php" method="get">
				<button class="btn-form">Annuler</button>
			</form>
		</div>
	</body>
</html>
