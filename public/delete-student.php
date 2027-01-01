<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

// Answer OPTIONS requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST requests are accepted']);
    exit();
}

try {
    // Read the POST body
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !isset($data['studentId'])) {
        throw new Exception('Student ID is missing');
    }
    
    // Check the CSRF token
    $providedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expectedToken = hash('sha256', 'iqbolshoh_academy_2025_' . date('Y-m-d'));
    
    if (!hash_equals($expectedToken, $providedToken)) {
        http_response_code(403);
        echo json_encode(['error' => 'Security error: invalid token']);
        exit();
    }
    
    $studentId = $data['studentId'];
    $studentsFile = __DIR__ . '/students.json';
    $students = [];
    
    // Read the existing data
    if (file_exists($studentsFile)) {
        $fileContent = file_get_contents($studentsFile);
        if ($fileContent) {
            $students = json_decode($fileContent, true);
            if (!is_array($students)) {
                $students = [];
            }
        }
    }
    
    // Find and remove the student
    $found = false;
    $students = array_filter($students, function($student) use ($studentId, &$found) {
        if ($student['id'] === $studentId) {
            $found = true;
            return false; // Remove
        }
        return true; // Keep
    });
    
    if (!$found) {
        throw new Exception('Student not found');
    }
    
    // Save to the file (array_values re-indexes the array)
    $result = file_put_contents($studentsFile, json_encode(array_values($students), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    if ($result === false) {
        throw new Exception('Failed to write the file');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Student data deleted'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error: ' . $e->getMessage()
    ]);
}
?>