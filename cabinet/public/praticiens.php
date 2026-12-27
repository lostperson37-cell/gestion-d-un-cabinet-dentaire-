<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/pageSimple.php';
exigerConnexion();
pageSimple(new Repository($pdo, 'praticiens', ['nom','specialite']), 'Praticiens', ['nom'=>'Nom','specialite'=>'Spécialité']);
