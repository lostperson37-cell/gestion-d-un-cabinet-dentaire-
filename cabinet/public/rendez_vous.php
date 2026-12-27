<?php
require __DIR__ . '/../src/bootstrap.php';
exigerConnexion();
$repo = new RendezVousRepository($pdo);
$statuts = ['prevu' => 'Prévu', 'realise' => 'Réalisé', 'annule' => 'Annulé'];
$id = (int)($_GET['id'] ?? 0);
$saisie = $id ? ($repo->liste('r.id=' . $id)[0] ?? null) : [];
if ($saisie === null) rediriger('rendez_vous.php');
$choisis = $id ? $repo->soinsDe($id) : [];
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJeton();
    if (isset($_POST['supprimer'])) { $repo->supprimer((int)$_POST['supprimer']); rediriger('rendez_vous.php'); }
    foreach (['patient_id', 'praticien_id', 'date_rdv', 'motif', 'statut'] as $c) $saisie[$c] = trim((string)($_POST[$c] ?? ''));
    $choisis = (array)($_POST['soins'] ?? []);
    $date = DateTime::createFromFormat('!Y-m-d\TH:i', $saisie['date_rdv']);
    if (!$date || $date->format('Y-m-d\TH:i') !== $saisie['date_rdv'] || !isset($statuts[$saisie['statut']]) || mb_strlen($saisie['motif']) > 200) {
        $erreur = 'Vérifiez la date, le statut et le motif (200 caractères maximum).';
    } else {
        $d = array_intersect_key($saisie, array_flip(['patient_id', 'praticien_id', 'motif', 'statut']));
        $d['date_rdv'] = $date->format('Y-m-d H:i:s');
        try { $repo->enregistrer($d, $choisis, $id); rediriger('rendez_vous.php'); }
        catch (ChevauchementException $e) { $erreur = $e->getMessage(); }
        catch (PDOException $e) { if ($e->getCode() !== '23000') throw $e; $erreur = 'Patient, praticien ou soin invalide.'; }
    }
}
$patients = array_map(fn($p) => new Patient((int)$p['id'], $p['nom'], $p['prenom']), (new PatientRepository($pdo))->rechercher(''));
$praticiens = array_map(fn($p) => new Praticien((int)$p['id'], $p['nom'], $p['specialite']), (new Repository($pdo, 'praticiens', ['nom']))->tous());
// Filtres : seules des valeurs contrôlées entrent dans la condition SQL
$jour = (string)($_GET['jour'] ?? '');
$medecin = (int)($_GET['medecin'] ?? 0);
$filtre = '1=1';
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $jour)) $filtre .= " AND DATE(r.date_rdv)='$jour'";
if ($medecin) $filtre .= " AND r.praticien_id=$medecin";
entete('Rendez-vous'); ?>
<p class="erreur"><?= e($erreur) ?></p>
<form method="post" class="carte"><?= champJeton() ?>
<label>Patient <select name="patient_id" required><?php foreach ($patients as $p): ?><option value="<?= $p->id ?>" <?= $p->id == ($saisie['patient_id'] ?? 0) ? 'selected' : '' ?>><?= e($p->nomComplet()) ?></option><?php endforeach ?></select></label>
<label>Praticien <select name="praticien_id" required><?php foreach ($praticiens as $p): ?><option value="<?= $p->id ?>" <?= $p->id == ($saisie['praticien_id'] ?? 0) ? 'selected' : '' ?>><?= e($p->libelle()) ?></option><?php endforeach ?></select></label>
<label>Date et heure <input type="datetime-local" name="date_rdv" required value="<?= e(str_replace(' ', 'T', substr($saisie['date_rdv'] ?? '', 0, 16))) ?>"></label>
<label>Motif <input name="motif" maxlength="200" value="<?= e($saisie['motif'] ?? '') ?>"></label>
<label>Statut <select name="statut"><?php foreach ($statuts as $v => $l): ?><option value="<?= $v ?>" <?= $v === ($saisie['statut'] ?? 'prevu') ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></label>
<fieldset><legend>Soins réalisés</legend><?php foreach ((new Repository($pdo, 'soins', ['libelle']))->tous() as $s): ?>
<div><input type="checkbox" name="soins[]" value="<?= (int)$s['id'] ?>" <?= in_array($s['id'], $choisis) ? 'checked' : '' ?>> <?= e($s['libelle']) ?> (<?= e($s['tarif']) ?> DA)</div><?php endforeach ?></fieldset>
<button>Enregistrer</button></form>
<form class="recherche"><input type="date" name="jour" value="<?= e($jour) ?>" aria-label="Date">
<select name="medecin" aria-label="Praticien"><option value="0">Tous les praticiens</option><?php foreach ($praticiens as $p): ?><option value="<?= $p->id ?>" <?= $p->id === $medecin ? 'selected' : '' ?>><?= e($p->libelle()) ?></option><?php endforeach ?></select>
<button>Filtrer</button><a href="rendez_vous.php">Réinitialiser</a></form>
<div class="tableau"><table><tr><th>Date</th><th>Patient</th><th>Praticien</th><th>Statut</th><th>Total</th><th></th></tr>
<?php foreach ($repo->liste($filtre) as $r): ?><tr><td><?= e($r['date_rdv']) ?></td><td><?= e($r['patient']) ?></td><td><?= e($r['praticien']) ?></td><td><span class="statut <?= e($r['statut']) ?>"><?= $statuts[$r['statut']] ?></span></td><td><?= e($r['total']) ?> DA</td><td><a href="?id=<?= (int)$r['id'] ?>">Modifier</a> <a href="facture.php?id=<?= (int)$r['id'] ?>">Facture</a> <form method="post" data-confirmer="Supprimer ce rendez-vous ?"><?= champJeton() ?><button class="danger" name="supprimer" value="<?= (int)$r['id'] ?>">Supprimer</button></form></td></tr><?php endforeach ?>
</table></div>
<?php pied();
