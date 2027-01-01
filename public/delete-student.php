<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

// OPTIONS sörovini qaytariş
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Faqat POST sörovlarini qabul qiliş
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Faqat POST sörov qabul qilinadi']);
    exit();
}

try {
    // POST ma'lumotlarini oliş
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !isset($data['studentId'])) {
        throw new Exception('Student ID körsatilmagan');
    }
    
    // CSRF token tekşiriş
    $providedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expectedToken = hash('sha256', 'iqbolshoh_academy_2025_' . date('Y-m-d'));
    
    if (!hash_equals($expectedToken, $providedToken)) {
        http_response_code(403);
        echo json_encode(['error' => 'Xavfsizlik xatosi: Notöğri token']);
        exit();
    }
    
    $studentId = $data['studentId'];
    $studentsFile = __DIR__ . '/students.json';
    $students = [];
    
    // Mavjud ma'lumotlarni öqiş
    if (file_exists($studentsFile)) {
        $fileContent = file_get_contents($studentsFile);
        if ($fileContent) {
            $students = json_decode($fileContent, true);
            if (!is_array($students)) {
                $students = [];
            }
        }
    }
    
    // Talabani topiş va öçiriş
    $found = false;
    $students = array_filter($students, function($student) use ($studentId, &$found) {
        if ($student['id'] === $studentId) {
            $found = true;
            return false; // Öçiriş
        }
        return true; // Saqlaş
    });
    
    if (!$found) {
        throw new Exception('Talaba topilmadi');
    }
    
    // Faylga saqlaş (array_values işlatib indekslarni qayta tartibga soliş)
    $result = file_put_contents($studentsFile, json_encode(array_values($students), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    if ($result === false) {
        throw new Exception('Faylga yozişda xatolik');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Talaba ma\'lumotlari öçirildi'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Xatolik: ' . $e->getMessage()
    ]);
}
?>