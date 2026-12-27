<?php
declare(strict_types=1);
// Chargé par chaque page : session, connexion PDO et fonctions communes
session_start();
foreach (['PatientRepository','Repository','RendezVousRepository','Modeles'] as $f) require __DIR__ . "/$f.php";
date_default_timezone_set('Africa/Algiers');

set_exception_handler(function (Throwable $e): void {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Erreur serveur. Vérifiez MySQL et config/database.php.');
});

$config = require __DIR__ . '/../config/database.php';
$pdo = new PDO($config['dsn'], $config['user'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// Échappement contre les failles XSS
function e(?string $texte): string { return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8'); }
function rediriger(string $url): never {
    // Message de succès affiché après un formulaire
    if (($_POST['csrf'] ?? '') !== '' && !preg_match('/log(in|out)\.php$/', $_SERVER['SCRIPT_NAME'])) $_SESSION['message'] = 'Opération effectuée avec succès.';
    header("Location: $url"); exit; }
// Jeton CSRF : prouve que le formulaire vient bien de notre site
function jeton(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function champJeton(): string { return '<input type="hidden" name="csrf" value="' . jeton() . '">'; }
function verifierJeton(): void {
    $recu = $_POST['csrf'] ?? '';
    if (!is_string($recu) || !hash_equals(jeton(), $recu)) { http_response_code(403); exit('Requête refusée.'); }
}
function exigerConnexion(): void { if (!isset($_SESSION['utilisateur'])) rediriger('login.php'); }
// En-tête commun : menu latéral avec icônes (SVG intégrés, aucun fichier externe)
function entete(string $titre): void {
    $connecte = isset($_SESSION['utilisateur']);
    $svg = fn(string $d) => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . $d . '"/></svg>';
    $dent = 'M7 3C4 3 3 6 4 9c1 3 1.500 5 2 8 .500 4 3 5 3.500 1l1-4h3l1 4c.500 4 3 3 3.500-1 .500-3 1-5 2-8 1-3 0-6-3-6-2 0-3 1-5 1S9 3 7 3z';
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>' . e($titre) . ' | Cabinet dentaire</title><link rel="stylesheet" href="style.css?v=4"></head><body class="' . ($connecte ? 'app' : 'invite') . '">';
    if ($connecte) {
        $liens = ['index' => ['Tableau de bord', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
            'patients' => ['Patients', 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 4-6 8-6s8 2 8 6'],
            'praticiens' => ['Praticiens', $dent],
            'rendez_vous' => ['Rendez-vous', 'M4 6h16v15H4zM4 10h16M8 3v5M16 3v5'],
            'soins' => ['Soins et tarifs', 'M12 4v16M4 12h16'],
            'compte' => ['Mon compte', 'M6 11h12v10H6zM8 11V7a4 4 0 018 0v4']];
        echo '<aside><div class="marque">' . $svg($dent) . '<strong>DentaCab</strong></div><nav>';
        foreach ($liens as $page => [$nom, $trace]) {
            $actif = basename($_SERVER['SCRIPT_NAME']) === "$page.php" ? ' class="actif" aria-current="page"' : '';
            echo "<a href=\"$page.php\"$actif>" . $svg($trace) . "<span>$nom</span></a>";
        }
        echo '</nav><form method="post" action="logout.php">' . champJeton() . '<button>Se déconnecter</button></form></aside>';
    }
    echo '<main>' . ($connecte ? '' : '<div class="marque">' . $svg($dent) . '<strong>DentaCab</strong></div>') . '<h1>' . e($titre) . '</h1>';
    if (isset($_SESSION['message'])) { echo '<p class="succes" role="status">' . e($_SESSION['message']) . '</p>'; unset($_SESSION['message']); }
}
function pied(): void { echo '</main><script src="app.js?v=4"></script></body></html>'; }
