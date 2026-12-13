<?php
// F5 プロフィール編集。FLAG4（保存型XSS）の入口。
require __DIR__ . '/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT display_name FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['display_name'] ?? '';
    $stmt = $pdo->prepare('UPDATE users SET display_name = ? WHERE id = ?');
    $stmt->execute([$name, $_SESSION['user_id']]);
    header('Location: profile.php?saved=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>プロフィール編集</title></head>
<body>
<h1>プロフィール編集</h1>
<?php if (isset($_GET['saved'])): ?><p>保存しました</p><?php endif; ?>
<form method="POST" action="profile.php">
    <label>表示名：
        <input type="text" name="display_name" value="<?= htmlspecialchars($me['display_name']) ?>">
    </label>
    <button type="submit">保存</button>
</form>
<p><a href="search.php">検索に戻る</a></p>
</body>
</html>
