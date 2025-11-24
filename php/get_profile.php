<?php
// php/get_profile.php – CLEAN VERSION
header('Content-Type: application/json; charset=utf-8');
ob_start();

$sessionsFile = __DIR__ . '/sessions.json';

if (file_exists($sessionsFile)) {
    $sessions = json_decode(file_get_contents($sessionsFile), true);
    $sessions = is_array($sessions) ? $sessions : [];
} else {
    $sessions = [];
}

$token = $_POST['token'] ?? null;

if (!$token || !isset($sessions[$token]) || ($sessions[$token]['expires'] ?? 0) < time()) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Session expired or invalid']);
    exit;
}

$userId = $sessions[$token]['userId'] ?? null;

try {
    $pdo = new PDO('mysql:host=localhost;dbname=userdb;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->prepare("SELECT age, dob, contact FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    ob_end_clean();
    echo json_encode([
        'success' => true,
        'profile' => [
            'age' => $profile['age'] ?? '',
            'dob' => $profile['dob'] ?? '',
            'contact' => $profile['contact'] ?? ''
        ]
    ]);
    exit;

} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}
?>
