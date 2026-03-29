<<?php
require 'connexion.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$probleme = $_POST['probleme'];

$stmt = $pdo->prepare("INSERT INTO problemes (message) VALUES (?)");
if ($stmt->execute([$probleme])) {
$message = "Votre signalement a été envoyé avec succès.";
header("refresh:3;url=index.php");
} else {
$message = "Une erreur est survenue, veuillez réessayer.";
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signaler un problème</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Signaler un problème</h2>
<?php if($message) echo '<p style="color:green;">'.$message.'</p>'; ?>
<form method="post" class="form-section">
<textarea name="probleme" placeholder="Décrivez le problème rencontré" required></textarea>
<button type="submit" class="btn-submit">Envoyer</button>
</form>
<a href="index.php" class="btn-submit" style="background:#343a40;margin-top:10px;">Retour</a>
</div>
</body>
</html>
