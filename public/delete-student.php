<?php
require __DIR__ . '/api-bootstrap.php';

require_method('POST');
require_admin();
require_csrf();

$data = read_json_body();
$studentId = $data['studentId'] ?? null;
if (!is_string($studentId) || $studentId === '') {
    json_response(['error' => 'Student ID is missing'], 422);
}

$found = false;
with_students(function (array $students) use ($studentId, &$found): array {
    return array_filter($students, function ($student) use ($studentId, &$found) {
        if (($student['id'] ?? null) === $studentId) {
            $found = true;

            return false;
        }

        return true;
    });
}, true);

if (!$found) {
    json_response(['error' => 'Student not found'], 404);
}

json_response(['success' => true, 'message' => 'Student data deleted']);
