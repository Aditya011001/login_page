<?php
// login.php (file-based sessions)
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'userdb';
$username = 'root';
$password = '';

$sessionsFile = __DIR__ . '/sessions.json';
$sessions = file_exists($sessionsFile) ? json_decode(file_get_contents($sessionsFile), true) : [];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $input = $_POST;
    $loginUser = trim($input['username'] ?? '');
    $pass = $input['password'] ?? '';

    if (empty($loginUser) || empty($pass)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$loginUser, $loginUser]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password'])) {
        $token = bin2hex(random_bytes(16));
        $sessions[$token] = ['userId' => $user['id'], 'expires' => time() + 3600];
        file_put_contents($sessionsFile, json_encode($sessions));
        echo json_encode(['success' => true, 'token' => $token]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>
