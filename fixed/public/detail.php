<?php
require __DIR__ . '/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$id = $_GET['id'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);
// ★対策済み：所有者を確認し、他人の顧客は表示しない（FLAG2 IDOR）
if ($customer && $customer['owner_id'] != $_SESSION['user_id']) {
    $customer = null;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>顧客詳細</title></head>
<body>
<h1>顧客詳細</h1>
<?php if ($customer): ?>
    <p>氏名：<?= htmlspecialchars($customer['name']) ?></p>
    <p>電話：<?= htmlspecialchars($customer['tel']) ?></p>
    <p>メール：<?= htmlspecialchars($customer['email']) ?></p>
    <p>メモ：<?= htmlspecialchars($customer['memo']) ?></p>
<?php else: ?>
    <p>顧客が見つかりませんでした</p>
<?php endif; ?>
<p><a href="search.php">検索に戻る</a></p>
</body>
</html>
