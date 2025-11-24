<?php
// update_profile.php
header('Content-Type: application/json; charset=utf-8');
ob_start();

$sessionsFile = __DIR__ . '/sessions.json';

$sessions = file_exists($sessionsFile)
    ? json_decode(file_get_contents($sessionsFile), true)
    : [];

if (!is_array($sessions)) $sessions = [];

$token   = $_POST['token']   ?? null;
$age     = $_POST['age']     ?? null;
$dob     = $_POST['dob']     ?? null;
$contact = $_POST['contact'] ?? null;

// Validate session
if (!$token || !isset($sessions[$token]) || ($sessions[$token]['expires'] ?? 0) < time()) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid or expired session']);
    exit;
}

$userId = $sessions[$token]['userId'] ?? null;

try {
    $pdo = new PDO('mysql:host=localhost;dbname=userdb;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $sql = "UPDATE users SET age = ?, dob = ?, contact = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$age, $dob, $contact, $userId]);

    ob_end_clean();
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    exit;

} catch (Throwable $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}
?>