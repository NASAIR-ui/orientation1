<?php
session_start();
require 'connexion.php';

if (isset($_POST['login']) && isset($_POST['password'])) {
$login = $_POST['login'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM admin WHERE login = ?");
$stmt->execute([$login]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin && password_verify($password, $admin['password'])) {
$_SESSION['admin_logged_in'] = true;
header("Location: admin.php");
exit;
} else {
$error = "Identifiant ou mot de passe incorrect";
}
}

if (!isset($_SESSION['admin_logged_in'])) {
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion Administrateur</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Accès Administrateur</h2>
<?php if(isset($error)) echo '<p style="color:red;">'.$error.'</p>'; ?>
<form action="admin.php" method="post">
<input type="text" name="login" placeholder="Identifiant" required>
<input type="password" name="password" placeholder="Mot de passe" required>
<button type="submit">Se connecter</button>
</form>
</div>
</body>
</html>

<?php
exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Tableau de bord</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Tableau de bord Administrateur</h2>

<div class="section">
<h3>Exporter les données en Excel</h3>
<a href="export.php" class="btn-submit">Télécharger export.xlsx</a>
</div>

<div class="section">
<h3>Déconnexion</h3>
<a href="logout.php" class="btn-submit">Se déconnecter</a>
</div>
</div>
</body>
</html>
