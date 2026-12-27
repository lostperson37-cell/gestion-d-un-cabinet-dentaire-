<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/pageSimple.php';
exigerConnexion();
pageSimple(new Repository($pdo, 'soins', ['libelle','tarif']), 'Soins et tarifs', ['libelle'=>'Libellé','tarif'=>'Tarif (DA)']);
