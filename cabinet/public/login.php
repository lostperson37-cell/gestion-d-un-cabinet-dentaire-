<?php
require __DIR__ . '/../src/bootstrap.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJeton();
    $st = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
    $st->execute([trim((string)($_POST['email'] ?? ''))]);
    $u = $st->fetch();
    if ($u && password_verify((string)($_POST['mot_de_passe'] ?? ''), $u['mot_de_passe_hash'])) {
        session_regenerate_id(true); // évite la fixation de session
        $_SESSION['utilisateur'] = ['id' => $u['id'], 'role' => $u['role']];
        rediriger('index.php');
    }
    $erreur = 'E-mail ou mot de passe incorrect.';
}
entete('Connexion'); ?>
<p class="erreur"><?= e($erreur) ?></p>
<form method="post" class="carte"><?= champJeton() ?>
<label>E-mail <input type="email" name="email" required></label>
<label>Mot de passe <input type="password" name="mot_de_passe" required></label>
<button>Se connecter</button></form>
<?php pied();
