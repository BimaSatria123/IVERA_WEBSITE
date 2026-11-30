<?php
declare(strict_types=1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Frontend/login.html');
    exit;
}

$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    header('Location: ../Frontend/login.html?status=required');
    exit;
}

require __DIR__ . '/config/database.php';

try {
    $stmt = $pdo->prepare(
        'SELECT u.id, u.username, u.email, u.password_hash, u.status, r.name AS role_name
         FROM users u
         LEFT JOIN user_roles ur ON ur.user_id = u.id
         LEFT JOIN roles r ON r.id = ur.role_id
         WHERE u.email = :email LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password_hash'])) {
        header('Location: ../Frontend/login.html?status=invalid');
        exit;
    }

    // Refresh the stored hash automatically if PHP changes its default algorithm/cost.
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $update->execute(['hash' => $newHash, 'id' => $user['id']]);
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role' => $user['role_name'] ?? 'user',
    ];

    header('Location: ../Frontend/User/user.html');
    exit;
} catch (Throwable $e) {
    error_log('IVERA login failed: ' . $e->getMessage());
    header('Location: ../Frontend/login.html?status=error');
    exit;
}
