<?php
require __DIR__ . '/../src/bootstrap.php';
exigerConnexion();
$repo = new PatientRepository($pdo);
$champs = ['nom' => 'Nom', 'prenom' => 'Prénom', 'date_naissance' => 'Date de naissance', 'telephone' => 'Téléphone', 'email' => 'E-mail'];
$id = (int)($_GET['id'] ?? 0);
$patient = $id ? $repo->trouver($id) : null;
if ($id && !$patient) rediriger('patients.php');
$saisie = $patient ?? [];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJeton();
    if (isset($_POST['supprimer'])) {
        try { $repo->supprimer((int)$_POST['supprimer']); rediriger('patients.php'); }
        catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $erreurs[] = 'Suppression impossible : ce patient a des rendez-vous.';
        }
    } else {
        foreach ($champs as $cle => $libelle) $saisie[$cle] = trim((string)($_POST[$cle] ?? ''));
        // Validation côté serveur
        foreach (['nom', 'prenom'] as $c)
            if ($saisie[$c] === '' || mb_strlen($saisie[$c]) > 80) $erreurs[] = "$champs[$c] obligatoire (80 caractères maximum).";
        $d = $saisie['date_naissance'];
        $date = DateTime::createFromFormat('!Y-m-d', $d);
        if ($d !== '' && (!$date || $date->format('Y-m-d') !== $d || $date > new DateTime())) $erreurs[] = 'Date de naissance invalide.';
        if (mb_strlen($saisie['telephone']) > 20) $erreurs[] = 'Téléphone trop long.';
        if ($saisie['email'] !== '' && (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) || strlen($saisie['email']) > 120)) $erreurs[] = 'E-mail invalide.';
        if (!$erreurs) {
            $donnees = array_intersect_key($saisie, $champs);
            $donnees['date_naissance'] = $d ?: null;
            $repo->enregistrer($donnees, $id);
            rediriger('patients.php');
        }
    }
}
$q = trim((string)($_GET['q'] ?? ''));
entete('Patients');
foreach ($erreurs as $err) echo '<p class="erreur">' . e($err) . '</p>';
?>
<form method="post" class="carte"><?= champJeton() ?>
<h2><?= $id ? 'Modifier le patient' : 'Nouveau patient' ?></h2>
<?php foreach ($champs as $cle => $libelle): $type = ['date_naissance' => 'date', 'email' => 'email'][$cle] ?? 'text'; ?>
<label><?= $libelle ?> <input type="<?= $type ?>" name="<?= $cle ?>" value="<?= e($saisie[$cle] ?? '') ?>"></label>
<?php endforeach ?>
<button>Enregistrer</button><?php if ($id): ?> <a href="patients.php">Annuler</a><?php endif ?>
</form>
<form class="recherche"><input name="q" value="<?= e($q) ?>" placeholder="Nom ou prénom"><button>Rechercher</button></form>
<div class="tableau"><table><tr><th>Patient</th><th>Naissance</th><th>Téléphone</th><th>E-mail</th><th>Actions</th></tr>
<?php foreach ($repo->rechercher($q) as $p): ?>
<tr><td><?= e($p['nom'] . ' ' . $p['prenom']) ?></td><td><?= e($p['date_naissance']) ?></td><td><?= e($p['telephone']) ?></td><td><?= e($p['email']) ?></td>
<td><a href="fiche.php?id=<?= (int)$p['id'] ?>">Historique</a> <a href="?id=<?= (int)$p['id'] ?>">Modifier</a>
<form method="post" data-confirmer="Supprimer ce patient ?"><?= champJeton() ?><button name="supprimer" value="<?= (int)$p['id'] ?>" class="danger">Supprimer</button></form></td></tr>
<?php endforeach ?>
</table></div>
<?php pied();
