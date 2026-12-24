
<?php
declare(strict_types=1);

/**
 * CONNEXION MYSQL
 * MAIRIE DE DIENDE
 * HEBERGEMENT INFINITYFREE
 */

// Serveur MySQL InfinityFree
$host = 'sql203.infinityfree.com';

// Nom exact de la base de données
$db = 'if0_43764072_mairie_diende_vitrine';

// Utilisateur MySQL
$user = 'if0_43764072';

// MOT DE PASSE MYSQL
// Remplacez cette valeur par votre véritable mot de passe
$pass = 'fode2026';

// Encodage
$charset = 'utf8mb4';

// Adresse de connexion
$dsn = "mysql:host={$host};port=3306;dbname={$db};charset={$charset}";

// Options PDO
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    PDO::ATTR_EMULATE_PREPARES => false
];

// Connexion
try {

    $pdo = new PDO(
        $dsn,
        $user,
        $pass,
        $options
    );

} catch (PDOException $e) {

    http_response_code(500);

    exit(
        'Connexion à la base de données impossible. ' .
        'Vérifiez les paramètres MySQL dans config/database.php.'
    );
}
