<?php
// Page CRUD partagée par praticiens.php et soins.php
function pageSimple(Repository $repo, string $titre, array $champs): void {
    $erreur = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verifierJeton();
        try {
            if (isset($_POST['supprimer'])) $repo->supprimer((int)$_POST['supprimer']);
            else {
                $d = [];
                foreach ($champs as $c => $libelle) {
                    $v = trim((string)($_POST[$c] ?? ''));
                    if ($v === '' || mb_strlen($v) > ($c === 'libelle' ? 120 : 80)) throw new InvalidArgumentException("$libelle : valeur obligatoire ou trop longue.");
                    if ($c === 'tarif' && !preg_match('/^\d{1,6}(\.\d{1,2})?$/', $v)) throw new InvalidArgumentException('Tarif invalide (exemple : 2500.50).');
                    $d[$c] = $v;
                }
                $repo->enregistrer($d, (int)($_POST['id'] ?? 0));
            }
            rediriger($_SERVER['SCRIPT_NAME']);
        } catch (InvalidArgumentException $e) { $erreur = $e->getMessage(); }
        catch (PDOException $e) { if ($e->getCode() !== '23000') throw $e; $erreur = 'Suppression impossible : élément utilisé par un rendez-vous.'; }
    }
    $lignes = $repo->tous();
    $edition = [];
    foreach ($lignes as $l) if ($l['id'] == ($_GET['id'] ?? 0)) $edition = $l;
    entete($titre);
    echo '<p class="erreur">' . e($erreur) . '</p><form method="post" class="carte">' . champJeton() . '<input type="hidden" name="id" value="' . (int)($edition['id'] ?? 0) . '">';
    foreach ($champs as $c => $libelle) echo "<label>$libelle <input name=\"$c\" value=\"" . e((string)($edition[$c] ?? '')) . '" required></label>';
    echo '<button>Enregistrer</button></form><div class="tableau"><table><tr>';
    foreach ($champs as $libelle) echo "<th>$libelle</th>";
    echo '<th>Actions</th></tr>';
    foreach ($lignes as $l) {
        echo '<tr>';
        foreach ($champs as $c => $libelle) echo '<td>' . e((string)$l[$c]) . '</td>';
        echo '<td><a href="?id=' . (int)$l['id'] . '">Modifier</a> <form method="post" data-confirmer="Supprimer ?">' . champJeton()
           . '<button class="danger" name="supprimer" value="' . (int)$l['id'] . '">Supprimer</button></form></td></tr>';
    }
    echo '</table></div>';
    pied();
}
