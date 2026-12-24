
<?php
declare(strict_types=1);

/**
 * CONFIGURATION GENERALE
 * MAIRIE DE DIENDE
 * Version en ligne InfinityFree
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

date_default_timezone_set('Africa/Dakar');

/*
|--------------------------------------------------------------------------
| URL DU SITE
|--------------------------------------------------------------------------
| Le site est installé directement dans htdocs.
*/

define('BASE_URL', '');

define('SITE_NAME', 'Mairie de Diendé');

/*
|--------------------------------------------------------------------------
| DOSSIER DES TELEVERSEMENTS
|--------------------------------------------------------------------------
*/

define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');

define('UPLOAD_URL', BASE_URL . '/uploads/');

/*
|--------------------------------------------------------------------------
| CONNEXION A LA BASE DE DONNEES
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/database.php';

/*
|--------------------------------------------------------------------------
| PROTECTION DES AFFICHAGES
|--------------------------------------------------------------------------
*/

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/*
|--------------------------------------------------------------------------
| GENERATION DES URL
|--------------------------------------------------------------------------
*/

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/*
|--------------------------------------------------------------------------
| REDIRECTION
|--------------------------------------------------------------------------
*/

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/*
|--------------------------------------------------------------------------
| PROTECTION CSRF
|--------------------------------------------------------------------------
*/

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function csrf_check(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $token = $_POST['_csrf'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals(csrf_token(), $token)
        ) {
            http_response_code(419);

            exit(
                'Session expirée. Rechargez la page et réessayez.'
            );
        }
    }
}

/*
|--------------------------------------------------------------------------
| MESSAGES DE NOTIFICATION
|--------------------------------------------------------------------------
*/

function flash(
    string $message,
    string $type = 'success'
): void {

    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $f;
}

/*
|--------------------------------------------------------------------------
| PARAMETRES DU SITE
|--------------------------------------------------------------------------
*/

function setting(
    PDO $pdo,
    string $key,
    string $default = ''
): string {

    $q = $pdo->prepare(
        'SELECT setting_value
         FROM settings
         WHERE setting_key = ?
         LIMIT 1'
    );

    $q->execute([$key]);

    $v = $q->fetchColumn();

    return $v === false ? $default : (string)$v;
}

/*
|--------------------------------------------------------------------------
| EXTRAIT DE TEXTE
|--------------------------------------------------------------------------
*/

function excerpt(
    string $text,
    int $length = 150
): string {

    $text = trim(strip_tags($text));

    return mb_strlen($text) > $length
        ? mb_substr($text, 0, $length) . '…'
        : $text;
}

/*
|--------------------------------------------------------------------------
| TELEVERSEMENT DES FICHIERS
|--------------------------------------------------------------------------
*/

function upload_file(
    array $file,
    string $kind = 'image'
): ?string {

    if (
        ($file['error'] ?? UPLOAD_ERR_NO_FILE)
        === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if (
        ($file['error'] ?? UPLOAD_ERR_OK)
        !== UPLOAD_ERR_OK
    ) {
        throw new RuntimeException(
            'Échec du téléversement.'
        );
    }

    if (($file['size'] ?? 0) > 8 * 1024 * 1024) {
        throw new RuntimeException(
            'Fichier trop volumineux (8 Mo maximum).'
        );
    }

    $allowed = $kind === 'pdf'
        ? [
            'application/pdf' => 'pdf'
        ]
        : [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

    $mime = (new finfo(FILEINFO_MIME_TYPE))
        ->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException(
            'Format de fichier non autorisé.'
        );
    }

    if (!is_dir(UPLOAD_DIR)) {
        if (!mkdir(UPLOAD_DIR, 0755, true)) {
            throw new RuntimeException(
                'Impossible de créer le dossier uploads.'
            );
        }
    }

    $name = bin2hex(random_bytes(16))
        . '.'
        . $allowed[$mime];

    if (
        !move_uploaded_file(
            $file['tmp_name'],
            UPLOAD_DIR . $name
        )
    ) {
        throw new RuntimeException(
            'Impossible d’enregistrer le fichier.'
        );
    }

    return $name;
}

/*
|--------------------------------------------------------------------------
| UTILISATEUR ADMINISTRATEUR
|--------------------------------------------------------------------------
*/

function admin_user(): ?array
{
    return $_SESSION['admin'] ?? null;
}

/*
|--------------------------------------------------------------------------
| VERIFICATION DE CONNEXION
|--------------------------------------------------------------------------
*/

function require_admin(): void
{
    if (!admin_user()) {
        redirect('admin/login.php');
    }
}

/*
|--------------------------------------------------------------------------
| VERIFICATION DES DROITS
|--------------------------------------------------------------------------
*/

function require_admin_role(
    string $role = 'admin'
): void {

    require_admin();

    if (
        $role === 'admin' &&
        (admin_user()['role'] ?? '') !== 'admin'
    ) {

        http_response_code(403);

        exit(
            'Accès réservé à l’administrateur.'
        );
    }
}

/*
|--------------------------------------------------------------------------
| GENERATION DES IDENTIFIANTS URL
|--------------------------------------------------------------------------
*/

function slugify(string $text): string
{
    $text = iconv(
        'UTF-8',
        'ASCII//TRANSLIT//IGNORE',
        $text
    ) ?: $text;

    $text = strtolower(
        preg_replace('/[^a-zA-Z0-9]+/', '-', $text)
    );

    return trim($text, '-')
        ?: bin2hex(random_bytes(4));
}
