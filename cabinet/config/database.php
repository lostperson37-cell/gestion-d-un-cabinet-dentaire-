<?php
// database.local.php (facultatif) remplace ces valeurs XAMPP sur une machine donnée
if (is_file(__DIR__ . '/database.local.php')) return require __DIR__ . '/database.local.php';
return ['dsn' => 'mysql:host=127.0.0.1;dbname=cabinet;charset=utf8mb4', 'user' => 'root', 'password' => ''];
