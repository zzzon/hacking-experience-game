<?php
// F2 顧客検索。FLAG1（SQLインジェクション）の仕込み場所。設計書 §5 参照。
require __DIR__ . '/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$q = $_GET['q'] ?? '';
$rows = [];
if ($q !== '') {
    $sql =
        "SELECT
        *
        FROM
        customers
        WHERE
        owner_id = {$_SESSION['user_id']}
        AND name LIKE '%$q%'";
    $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);	
}
$stmt = $pdo->prepare('SELECT display_name FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>顧客検索</title></head>
<body>
<h1>顧客検索</h1>
<p>ようこそ <?= $me['display_name'] ?> さん</p>
<?php // ★意図的にエスケープしない（FLAG4 保存型XSS） ?>
<form method="GET" action="search.php">
    <input type="text" name="q" placeholder="顧客名で検索">
    <button type="submit">検索</button>
</form>

<?php if ($q !== ''): ?>
    <p><?= count($rows) ?> 件見つかりました</p>
    <ul>
    <?php foreach ($rows as $row): ?>
        <li>
            <a href="detail.php?id=<?= $row['id'] ?>">
                <?= htmlspecialchars($row['name']) ?>
            </a>
            （<?= htmlspecialchars($row['tel']) ?> / <?= htmlspecialchars($row['email']) ?>）
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p><a href="profile.php">プロフィール編集</a> | <a href="admin.php">管理者画面</a> 

<?php

?>

<a href="logout.php">ログアウト</a></p>
</body>
</html>
