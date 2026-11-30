<?php
declare(strict_types=1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Frontend/SignUp.html');
    exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || strlen($username) > 50) {
    header('Location: ../Frontend/SignUp.html?status=invalid');
    exit;
}

require __DIR__ . '/config/database.php';

try {
    $pdo->beginTransaction();

    $check = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
    $check->execute(['username' => $username, 'email' => $email]);
    if ($check->fetch()) {
        $pdo->rollBack();
        header('Location: ../Frontend/SignUp.html?status=exists');
        exit;
    }

    $roleQuery = $pdo->prepare('SELECT id FROM roles WHERE name = :name LIMIT 1');
    $roleQuery->execute(['name' => 'user']);
    $role = $roleQuery->fetch();
    if (!$role) {
        throw new RuntimeException('Default user role is missing. Import database/ivera.sql first.');
    }

    // password_hash uses a salted, adaptive password hashing algorithm (not MD5).
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash, status) VALUES (:username, :email, :password_hash, :status)');
    $insert->execute([
        'username' => $username,
        'email' => $email,
        'password_hash' => $passwordHash,
        'status' => 'active',
    ]);
    $userId = (int)$pdo->lastInsertId();

    $assignRole = $pdo->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)');
    $assignRole->execute(['user_id' => $userId, 'role_id' => (int)$role['id']]);

    $pdo->commit();
    header('Location: ../Frontend/login.html?status=registered');
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('IVERA registration failed: ' . $e->getMessage());
    header('Location: ../Frontend/SignUp.html?status=error');
    exit;
}
