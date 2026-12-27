<?php
require __DIR__ . '/../src/bootstrap.php';
exigerConnexion();
$repo = new RendezVousRepository($pdo);
$id = (int)($_GET['id'] ?? 0);
$rdv = $repo->liste('r.id=' . $id)[0] ?? null;
// Une facture n'existe que pour un rendez-vous réalisé
entete($rdv && $rdv['statut'] === 'realise' ? "Facture n° $id" : 'Facture indisponible');
if (!$rdv || $rdv['statut'] !== 'realise'): ?>
<p>La facture est disponible quand le rendez-vous est « Réalisé ». <a href="rendez_vous.php">Retour</a></p>
<?php else: ?>
<p>Patient : <?= e($rdv['patient']) ?><br>Praticien : <?= e($rdv['praticien']) ?><br>Date : <?= e(date('d/m/Y H:i', strtotime($rdv['date_rdv']))) ?></p>
<div class="tableau"><table><tr><th>Soin</th><th>Tarif</th></tr>
<?php foreach ($repo->detailSoins($id) as $s): ?><tr><td><?= e($s['libelle']) ?></td><td><?= e($s['tarif']) ?> DA</td></tr><?php endforeach ?>
<tr><th>Total</th><th><?= e($rdv['total']) ?> DA</th></tr></table></div>
<p><button type="button" id="imprimer">Imprimer</button></p>
<?php endif; pied();
