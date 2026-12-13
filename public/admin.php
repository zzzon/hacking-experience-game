<?php
// F4 管理者画面。FLAG3（admin / password123 で入る）の行き先。設計書 §5 参照。
require __DIR__ . '/db.php';
// TODO: ログイン済みか確認。role が 'admin' でなければ search.php へ戻す。
// TODO: 全顧客一覧と secrets テーブルの内容（給与テーブル・社長の秘密メモ）を表示する。
//       これが「一番困る情報」🏆の証拠になる。
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>管理者画面</title></head>
<body>
<h1>管理者画面</h1>
<!-- TODO: ここに全顧客と secrets の表示 -->
<p><a href="search.php">検索に戻る</a></p>
</body>
</html>
