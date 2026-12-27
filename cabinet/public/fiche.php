<?php
require __DIR__ . '/../src/bootstrap.php';
exigerConnexion();
$patient = (new PatientRepository($pdo))->trouver((int)($_GET['id'] ?? 0));
if (!$patient) rediriger('patients.php');
$rdvs = (new RendezVousRepository($pdo))->liste('r.patient_id=' . (int)$patient['id']);
$total = 0;
foreach ($rdvs as $r) if ($r['statut'] === 'realise') $total += $r['total'];
entete('Historique : ' . $patient['nom'] . ' ' . $patient['prenom']); ?>
<p>Total des soins réalisés : <strong><?= number_format($total, 2, ',', ' ') ?> DA</strong></p>
<div class="tableau"><table><tr><th>Date</th><th>Praticien</th><th>Motif</th><th>Statut</th><th>Montant</th></tr>
<?php foreach (array_reverse($rdvs) as $r): ?><tr><td><?= e($r['date_rdv']) ?></td><td><?= e($r['praticien']) ?></td><td><?= e($r['motif']) ?></td><td><?= e(['prevu' => 'Prévu', 'realise' => 'Réalisé', 'annule' => 'Annulé'][$r['statut']]) ?></td><td><?= e($r['total']) ?> DA</td></tr><?php endforeach ?>
</table></div>
<?php pied();
