<?php
// F4 管理者画面。FLAG3（admin / admin123 で入る）の行き先。設計書 §5 参照。
require __DIR__ . '/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
if ($_SESSION['role'] !== 'admin') {
    header('Location: search.php');
    exit;
}
$customers = $pdo->query('SELECT * FROM customers')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>管理者画面</title></head>
<body>
<h1>管理者画面</h1>
<h2>全顧客一覧</h2>
<ul>
<?php foreach ($customers as $c): ?>
    <li><?= htmlspecialchars($c['name']) ?>（<?= htmlspecialchars($c['tel']) ?> / <?= htmlspecialchars($c['email']) ?>）</li>
<?php endforeach; ?>
</ul>

<h2>社内資料（ダミーリンク）</h2>
<ul>
    <li><a href="#">全社員給与一覧.xlsx</a></li>
    <li><a href="#">役員報酬の内訳.pdf</a></li>
    <li><a href="#">未発表決算資料_社外秘.pdf</a></li>
    <li><a href="#">M&A検討メモ.docx</a></li>
    <li><a href="#">社内システム_パスワード一覧.txt</a></li>
</ul>
<p><a href="search.php">検索に戻る</a></p>
</body>
</html>
