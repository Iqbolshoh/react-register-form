<?php
require __DIR__ . '/api-bootstrap.php';

require_method('POST');
require_csrf();

$config = app_config();
if ($config['admin_username'] === '' || $config['admin_password_hash'] === '') {
    json_response(['error' => 'Admin login is not configured'], 503);
}

$data = read_json_body();
$username = is_string($data['username'] ?? null) ? $data['username'] : '';
$password = is_string($data['password'] ?? null) ? $data['password'] : '';

$valid = hash_equals($config['admin_username'], $username)
    && password_verify($password, $config['admin_password_hash']);

if (!$valid) {
    sleep(1); // Slows down password guessing.
    json_response(['error' => 'Invalid username or password'], 401);
}

session_regenerate_id(true);
$_SESSION['is_admin'] = true;
unset($_SESSION['csrf_token']);

json_response(['success' => true, 'token' => csrf_token()]);
