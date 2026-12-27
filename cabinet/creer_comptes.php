<?php
// Crée les comptes ou réinitialise leur mot de passe : php creer_comptes.php
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/src/bootstrap.php';
$st = $pdo->prepare('INSERT INTO utilisateurs (email, mot_de_passe_hash, role) VALUES (:email, :hash, :role)
    ON DUPLICATE KEY UPDATE mot_de_passe_hash = :nouveau');
foreach (['secretaire', 'praticien'] as $role) {
    do {
        echo "Mot de passe pour $role@cabinet.test (8 caractères minimum) : ";
        $saisie = fgets(STDIN);
        if ($saisie === false) exit(1);
        $mdp = rtrim($saisie, "\r\n");
    } while (strlen($mdp) < 8 || strlen($mdp) > 72);
    $hash = password_hash($mdp, PASSWORD_DEFAULT);
    $st->execute(['email' => "$role@cabinet.test", 'hash' => $hash, 'role' => $role, 'nouveau' => $hash]);
    echo "Compte enregistré.\n";
}
