<?php
require __DIR__ . '/api-bootstrap.php';

require_method('GET');

json_response(['success' => true, 'token' => csrf_token()]);
