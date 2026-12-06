<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Supprimer une personne</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="form_container">
			<!-- l'id (le N° de la ligne) part vers deletePerson.php en post (slide 92) -->
			<form action="deletePerson.php" method="post">
				<p>
					<label>ID:</label>
					<input type="number" name="id">
				</p>
				<button type="submit" class="btn-form">Supprimer</button>
			</form>
			<form action="index.php" method="get">
				<button class="btn-form">Annuler</button>
			</form>
		</div>
	</body>
</html>
