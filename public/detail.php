<?php
// F3 顧客詳細。FLAG2（IDOR／認可欠如）の仕込み場所。設計書 §5 参照。
require __DIR__ . '/db.php';
// TODO: ログイン済みか確認（未ログインなら index.php へ）。
// TODO: $_GET['id'] をそのまま customers から1件検索して表示する。
//       ★意図的に「自分の顧客かどうか」のチェックを入れない（これが脆弱性）。
//       id を連番で書き換えると担当外の顧客（社長メモ付き）が見える形にする。
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>顧客詳細</title></head>
<body>
<h1>顧客詳細</h1>
<!-- TODO: ここに顧客1件の詳細（氏名・電話・メール・メモ） -->
<p><a href="search.php">検索に戻る</a></p>
</body>
</html>
