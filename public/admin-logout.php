<?php
require __DIR__ . '/api-bootstrap.php';

require_method('POST');
require_csrf();

$_SESSION = [];
session_regenerate_id(true);

json_response(['success' => true]);
