<?php
// F5 画像URL取得。FLAG4（SSRF）の入口。設計書 §5 参照。
require __DIR__ . '/db.php';
// TODO: ログイン済みか確認（未ログインなら index.php へ）。
// TODO: フォームからURLを受け取り、file_get_contents($_GET['url']) の結果を表示するだけ。
//       ★意図的にURL制限を入れない（これが脆弱性）。
//       想定される解法：http://127.0.0.1:8081/metadata を入力 →
//       サーバー自身が内部メタデータを取得 → 認証情報が画面に表示される。
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>画像URL取得</title></head>
<body>
<h1>画像URL取得</h1>
<p>プロフィール画像のURLを入力すると、サーバーが取得して表示します。</p>
<!-- TODO: ここにURL入力フォームと取得結果の表示 -->
<p><a href="search.php">検索に戻る</a></p>
</body>
</html>
