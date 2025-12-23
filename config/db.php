<?php
// Centralized database connection and common helpers
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Lightweight .env loader (no external deps).
 */
function load_env(string $path): void
{
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }
        [$key, $value] = $parts;
        $key = trim($key);
        $value = trim($value);
        $value = trim($value, "\"'"); // remove surrounding quotes if any
        if ($key !== '') {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
        }
    }
}

// Load environment variables from project root .env if present
load_env(__DIR__ . '/../.env');

/**
 * Generate a UUID v4 using random_bytes (avoids DB extension dependency).
 */
function generate_uuid(): string
{
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40); // set version to 0100
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80); // set bits 6-7 to 10
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

/**
 * Escape output for safe rendering.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Flash message helpers.
 */
function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (!empty($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

/**
 * Build URLs that respect subdirectory deployment (e.g., /feedback).
 * Set BASE_PATH env var if different; defaults to '/feedback'.
 */
function base_url(string $path = ''): string
{
    $base = getenv('BASE_PATH') ?: '/feedback';
    $base = rtrim($base, '/');
    $path = ltrim($path, '/');
    return $base . ($path ? '/' . $path : '');
}

/**
 * Returns a shared PDO instance with SSL enabled (Aiven compatible).
 */
function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('PGHOST') ?: 'localhost';
    $port = getenv('PGPORT') ?: '5432';
    $db   = getenv('PGDATABASE') ?: 'feedback_app';
    $user = getenv('PGUSER') ?: 'postgres';
    $pass = getenv('PGPASSWORD') ?: '';
    $sslrootcert = getenv('PGSSLROOTCERT') ?: null;

    $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode=require";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    if ($sslrootcert && defined('PDO::PGSQL_ATTR_SSL_ROOT_CERT')) {
        // Aiven usually provides ca.pem path; pass through if available and supported.
        $options[PDO::PGSQL_ATTR_SSL_ROOT_CERT] = $sslrootcert;
    }

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        // TEMP: show detailed DB error to diagnose connection issues.
        exit('DB error: ' . $e->getMessage());
    }

    return $pdo;
}

