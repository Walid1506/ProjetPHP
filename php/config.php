<?php
/*
 * Configuration centrale de l'application GSB.
 *
 * Valeurs par défaut adaptées à WAMP/XAMPP (projet copié dans le dossier www/htdocs).
 * Pour les modifier sans toucher au code :
 *   - soit définir les variables d'environnement GSB_* ;
 *   - soit copier config.local.example.php en config.local.php (fichier ignoré par Git).
 */

$configLocale = __DIR__ . '/config.local.php';
if (file_exists($configLocale)) {
    require_once $configLocale;
}

function gsb_config(string $nom, string $env, string $defaut): void
{
    if (!defined($nom)) {
        $valeur = getenv($env);
        define($nom, $valeur !== false ? $valeur : $defaut);
    }
}

gsb_config('DB_HOST', 'GSB_DB_HOST', 'localhost');
gsb_config('DB_PORT', 'GSB_DB_PORT', '3306');
gsb_config('DB_NAME', 'GSB_DB_NAME', 'gsb');
gsb_config('DB_USER', 'GSB_DB_USER', 'root');
gsb_config('DB_PASSWORD', 'GSB_DB_PASSWORD', '');

// URL du dossier API telle que vue par le serveur web (avec la barre finale)
gsb_config('API_BASE_URL', 'GSB_API_BASE_URL', 'http://localhost/php/API/');

// Échappe une valeur avant affichage dans une page HTML
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}
