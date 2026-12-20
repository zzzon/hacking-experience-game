<?php
// ログイン処理。設計書 §3 の users テーブルと突き合わせる。
require __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$login_id = $_POST['login_id'] ?? null;
$password = $_POST['password'] ?? null;

if (!is_string($login_id) || !is_string($password)) {
    http_response_code(400);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, login_id, password, role FROM users WHERE login_id = :login_id LIMIT 1'
);
$stmt->execute(['login_id' => $login_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    is_array($user)
    && is_string($user['password'] ?? null)
    && hash_equals($user['password'], $password)
) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['login_id'] = $user['login_id'];
    $_SESSION['role'] = $user['role'];
    header('Location: search.php');
    exit;
}

header('Location: index.php');
exit;
