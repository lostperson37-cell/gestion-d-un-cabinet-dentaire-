<?php
require __DIR__ . '/../src/bootstrap.php';
exigerConnexion();
$repo = new RendezVousRepository($pdo);
$stats = $repo->parStatut();
entete('Tableau de bord'); ?>
<p class="actions"><a class="bouton" href="patients.php">+ Ajouter un patient</a> <a class="bouton secondaire" href="rendez_vous.php">+ Prendre un rendez-vous</a></p>
<div class="stats"><?php foreach (['prevu' => 'Rendez-vous prévus', 'realise' => 'Réalisés', 'annule' => 'Annulés'] as $s => $l): $n = (int)($stats[$s] ?? 0); ?>
<div class="stat <?= $s ?>"><span><?= $l ?></span><b><?= $n ?></b><progress max="<?= max(1, array_sum($stats)) ?>" value="<?= $n ?>"></progress></div><?php endforeach ?>
<div class="stat revenu"><span>Chiffre d’affaires du mois</span><b><?= number_format($repo->revenuDuMois(), 2, ',', ' ') ?> DA</b></div></div>
<h2>Agenda du jour par praticien</h2>
<?php $jour = $repo->liste("DATE(r.date_rdv) = '" . date('Y-m-d') . "'");
$groupes = [];
foreach ($jour as $r) $groupes[$r['praticien_id']][] = $r;
if (!$jour) echo '<p>Aucun rendez-vous aujourd’hui.</p>';
foreach ($groupes as $rdvs): ?><h3><?= e($rdvs[0]['praticien']) ?></h3><ul><?php foreach ($rdvs as $r): ?><li><?= e(substr($r['date_rdv'], 11, 5) . ' : ' . $r['patient'] . ' (' . ['prevu' => 'Prévu', 'realise' => 'Réalisé', 'annule' => 'Annulé'][$r['statut']] . ')') ?></li><?php endforeach ?></ul><?php endforeach ?>
<h2>Patients les plus fréquents</h2><ol><?php foreach ($repo->patientsFrequents() as $p): ?><li><?= e($p['patient']) ?> : <?= (int)$p['visites'] ?> visite(s)</li><?php endforeach ?></ol>
<?php pied();
