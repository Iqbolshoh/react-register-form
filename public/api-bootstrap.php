<?php
// Shared helpers for the JSON API. Every endpoint includes this file first.
declare(strict_types=1);

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'api-bootstrap.php') {
    http_response_code(404);
    exit();
}

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Strict',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

/**
 * Settings come from config.php next to the project root (outside the web root)
 * and can be overridden with environment variables.
 */
function app_config(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $file = dirname(__DIR__) . '/config.php';
    $fromFile = is_file($file) ? (array) require $file : [];

    $config = [
        'admin_username' => getenv('ADMIN_USERNAME') ?: ($fromFile['admin_username'] ?? ''),
        'admin_password_hash' => getenv('ADMIN_PASSWORD_HASH') ?: ($fromFile['admin_password_hash'] ?? ''),
        'students_file' => getenv('STUDENTS_FILE') ?: ($fromFile['students_file'] ?? dirname(__DIR__) . '/storage/students.json'),
    ];

    return $config;
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        json_response(['error' => "Only $method requests are accepted"], 405);
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function require_csrf(): void
{
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($provided) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $provided)) {
        json_response(['error' => 'Security error: invalid token'], 403);
    }
}

function is_admin(): bool
{
    return ($_SESSION['is_admin'] ?? false) === true;
}

function require_admin(): void
{
    if (!is_admin()) {
        json_response(['error' => 'Unauthorized'], 401);
    }
}

function read_json_body(): array
{
    $data = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($data)) {
        json_response(['error' => 'Invalid JSON format'], 400);
    }

    return $data;
}

/**
 * Runs $callback with the student list under an exclusive lock.
 * If the callback returns an array, it is written back to the file.
 */
function with_students(callable $callback, bool $write = false): mixed
{
    $file = app_config()['students_file'];
    $dir = dirname($file);
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        json_response(['error' => 'Storage folder is not writable'], 500);
    }

    $handle = fopen($file, $write ? 'c+' : (is_file($file) ? 'r' : 'c+'));
    if ($handle === false) {
        json_response(['error' => 'Failed to open the data file'], 500);
    }

    try {
        flock($handle, $write ? LOCK_EX : LOCK_SH);
        $content = stream_get_contents($handle);
        $students = json_decode($content ?: '[]', true);
        if (!is_array($students)) {
            $students = [];
        }

        $result = $callback($students);

        if ($write && is_array($result)) {
            ftruncate($handle, 0);
            rewind($handle);
            $json = json_encode(array_values($result), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            if ($json === false || fwrite($handle, $json) === false) {
                json_response(['error' => 'Failed to write the file'], 500);
            }
            fflush($handle);
        }

        return $result;
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
