<?php
require __DIR__ . '/api-bootstrap.php';

require_method('GET');
require_admin();

$students = with_students(fn (array $students): array => $students);

json_response(['success' => true, 'students' => array_values($students)]);
