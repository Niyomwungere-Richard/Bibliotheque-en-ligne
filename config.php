<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'bibliotheque_en_ligne');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connexion à la base de données
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => true
        ]
    );
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Démarrer la session
session_start();

// Simuler un lecteur connecté (ID 1 par défaut)
if (!isset($_SESSION['lecteur_id'])) {
    $_SESSION['lecteur_id'] = 1;
}
?>