<?php
// logout.php
header('Content-Type: application/json');
ob_start();

$sessionsFile = __DIR__ . '/sessions.json';
if (file_exists($sessionsFile)) {
    $sessions = json_decode(file_get_contents($sessionsFile), true);
    $token = $_POST['token'] ?? '';
    if (isset($sessions[$token])) {
        unset($sessions[$token]);
        file_put_contents($sessionsFile, json_encode($sessions, JSON_PRETTY_PRINT));
    }
}

ob_end_clean();
echo json_encode(['success' => true]);
exit;
?>