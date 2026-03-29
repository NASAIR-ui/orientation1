<?php
require 'connexion.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$contact = $_POST['contact'];
$bts_visite = $_POST['bts_visite'];
$avis = $_POST['avis'];

$stmt = $pdo->prepare("INSERT INTO visiteurs (nom, prenom, contact, bts_visite, avis) VALUES (?, ?, ?, ?, ?)");
if ($stmt->execute([$nom, $prenom, $contact, $bts_visite, $avis])) {
$message = "Votre formulaire a été envoyé avec succès.";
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
<title>Formulaire Fin Parcours</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Fin du parcours</h2>
<?php if($message) echo '<p style="color:green;">'.$message.'</p>'; ?>
<form method="post" class="form-section">
<input type="text" name="nom" placeholder="Nom" required>
<input type="text" name="prenom" placeholder="Prénom" required>
<input type="text" name="contact" placeholder="Email ou Téléphone" required>
<select name="bts_visite" required>
<option value="">-- BTS Visité --</option>
<option value="CRSA">BTS CRSA</option>
<option value="CCST">BTS CCST</option>
<option value="ATI">BTS ATI</option>
<option value="CIELA">BTS CIEL A</option>
<option value="CIELB">BTS CIEL B</option>
</select>
<select name="avis" required>
<option value="">-- Avis --</option>
<option value="tres_satisfait">Très satisfait</option>
<option value="satisfait">Satisfait</option>
<option value="non_satisfait">Non satisfait</option>
</select>
<button type="submit" class="btn-submit">Envoyer</button>
</form>
<a href="index.php" class="btn-submit" style="background:#343a40;margin-top:10px;">Retour</a>
</div>
</body>
</html>
