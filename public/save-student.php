<?php
require __DIR__ . '/api-bootstrap.php';

require_method('POST');
require_csrf();

$data = read_json_body();
$info = is_array($data['personalInfo'] ?? null) ? $data['personalInfo'] : [];
$test = is_array($data['testResult'] ?? null) ? $data['testResult'] : [];

$fields = [
    'lastName', 'firstName', 'fatherName', 'age', 'phone', 'currentCourse',
    'direction', 'programmingLevel', 'languageLevel', 'desiredCourse', 'hasNotebook',
];

$personalInfo = [];
foreach ($fields as $field) {
    $value = $info[$field] ?? '';
    $value = is_scalar($value) ? trim((string) $value) : '';
    if ($value === '' || mb_strlen($value) > 100) {
        json_response(['error' => "Field \"$field\" is missing or too long"], 422);
    }
    // Stored as typed; React escapes it when it is shown.
    $personalInfo[$field] = $value;
}

$age = filter_var($personalInfo['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 10, 'max_range' => 100]]);
if ($age === false) {
    json_response(['error' => 'Age must be a whole number from 10 to 100'], 422);
}
if (strlen(preg_replace('/\D/', '', $personalInfo['phone'])) !== 12) {
    json_response(['error' => 'Phone number must have 12 digits'], 422);
}

$newStudent = [
    'id' => (string) time() . random_int(1000, 9999),
    'personalInfo' => $personalInfo,
    'testResult' => [
        'percentage' => (int) ($test['percentage'] ?? 0),
        'score' => (int) ($test['score'] ?? 0),
        'totalQuestions' => (int) ($test['totalQuestions'] ?? 0),
        'completedAt' => date('c'),
    ],
    'submittedAt' => date('c'),
    'ipAddress' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'userAgent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 300),
];

with_students(function (array $students) use ($newStudent): array {
    $students[] = $newStudent;

    return $students;
}, true);

json_response([
    'success' => true,
    'message' => 'Data saved successfully',
    'studentId' => $newStudent['id'],
]);
