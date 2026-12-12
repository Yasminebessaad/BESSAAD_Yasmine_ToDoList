<?php

/**
 * Retourne l'instance PDO unique de l'application (pattern Singleton
 * via une variable statique). La connexion n'est créée qu'au premier appel.
 *
 * @return PDO Connexion configurée en ERRMODE_EXCEPTION et utf8mb4
 */
function getDatabaseConnection(): PDO
{
    // Conservée entre les appels : une seule connexion par requête HTTP
    static $pdo = null;

    if ($pdo === null) {
        // Paramètres de connexion (à adapter selon l'installation locale)
        $host     = '127.0.0.1';
        $port     = '3310'; // Port MySQL personnalisé (3306 par défaut)
        $dbname   = 'todolist';
        $username = 'root';
        $password = '';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lève des exceptions en cas d'erreur SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Résultats en tableaux associatifs
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Vraies requêtes préparées côté MySQL
        ];

        try {
            $pdo = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            // Erreur 500 avec message échappé pour éviter toute injection HTML
            http_response_code(500);
            die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
        }
    }

    return $pdo;
}