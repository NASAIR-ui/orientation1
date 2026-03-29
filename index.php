<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Borne d'Orientation - Lycée Baldaccini</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="hero">
<h1>Borne d'Orientation et d'Information</h1>
<p>Lycée Baldaccini - Marseille</p>
</div>

<button class="menu-btn" id="openMenu">&#9776; Options</button>
<div class="menu-content" id="menuModal">
<div class="menu-inner">
<span class="close-menu" id="closeMenu">&times;</span>
<h2>Choisissez une action</h2>
<a href="formulair.php" class="btn-submit">Fin du parcours</a>
<a href="ticket.php" class="btn-submit">Signaler un problème</a>
</div>
</div>

<button class="admin-btn" id="openAdmin">Admin</button>
<div class="modal" id="adminModal">
<div class="modal-content">
<span class="close-modal" id="closeAdmin">&times;</span>
<h2>Accès Administrateur</h2>
<form action="admin.php" method="post" class="form-section">
<input type="text" name="login" placeholder="Identifiant" required>
<input type="password" name="password" placeholder="Mot de passe" required>
<button type="submit" class="btn-submit">Se connecter</button>
</form>
</div>
</div>

<div class="container">
<div class="section">
<h2>Choisissez votre BTS</h2>
<div class="bts-grid">
<a href="guidage.php?bts=CRSA" class="bts-card">BTS CRSA</a>
<a href="guidage.php?bts=CCST" class="bts-card">BTS CCST</a>
<a href="guidage.php?bts=ATI" class="bts-card">BTS ATI</a>
<a href="guidage.php?bts=CIELA" class="bts-card">BTS CIEL A</a>
<a href="guidage.php?bts=CIELB" class="bts-card">BTS CIEL B</a>
</div>
</div>
</div>

<div class="footer">
&copy; <?= date('Y') ?> Lycée Baldaccini - Orientation et Information
</div>

<script src="script.js"></script>

</body>
</html>
