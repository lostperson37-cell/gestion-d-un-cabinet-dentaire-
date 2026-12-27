<?php
require __DIR__ . '/../src/bootstrap.php';
exigerConnexion();
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJeton();
    $ancien = (string)($_POST['ancien'] ?? '');
    $nouveau = (string)($_POST['nouveau'] ?? '');
    $st = $pdo->prepare('SELECT mot_de_passe_hash FROM utilisateurs WHERE id = ?');
    $st->execute([$_SESSION['utilisateur']['id']]);
    if (!password_verify($ancien, (string)$st->fetchColumn())) $erreur = 'Mot de passe actuel incorrect.';
    elseif (strlen($nouveau) < 8 || strlen($nouveau) > 72) $erreur = 'Le nouveau mot de passe doit contenir de 8 à 72 caractères.';
    elseif ($nouveau !== (string)($_POST['confirmation'] ?? '')) $erreur = 'La confirmation ne correspond pas.';
    else {
        $pdo->prepare('UPDATE utilisateurs SET mot_de_passe_hash = ? WHERE id = ?')
            ->execute([password_hash($nouveau, PASSWORD_DEFAULT), $_SESSION['utilisateur']['id']]);
        session_regenerate_id(true);
        rediriger('compte.php');
    }
}
entete('Mon compte'); ?>
<p class="erreur"><?= e($erreur) ?></p>
<form method="post" class="carte etroite"><?= champJeton() ?>
<h2>Changer le mot de passe</h2>
<label>Mot de passe actuel <input type="password" name="ancien" required autocomplete="current-password"></label>
<label>Nouveau (8 caractères minimum) <input type="password" name="nouveau" minlength="8" required autocomplete="new-password"></label>
<label>Confirmation <input type="password" name="confirmation" minlength="8" required autocomplete="new-password"></label>
<button>Enregistrer</button></form>
<?php pied();
