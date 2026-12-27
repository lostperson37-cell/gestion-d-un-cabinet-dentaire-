<?php
require __DIR__ . '/../src/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { verifierJeton(); $_SESSION = []; session_destroy(); }
rediriger('login.php');
