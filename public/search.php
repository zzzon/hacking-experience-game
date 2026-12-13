<?php
// F2 顧客検索。FLAG1（SQLインジェクション）の仕込み場所。設計書 §5 参照。
require __DIR__ . '/db.php';
// TODO: ログイン済みか確認（未ログインなら index.php へ）。
// TODO: 検索キーワードを受け取り、文字列結合でSQLに埋め込んで customers を検索する。
//       ★意図的にプリペアドステートメントを使わない（これが脆弱性）。
//       例：' OR '1'='1 で全件表示、UNIONで secrets まで到達できる形にする。
// TODO: 結果一覧を表示し、各行から detail.php?id=N へリンクする。F5へのリンクも置く。
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>顧客検索</title></head>
<body>
<h1>顧客検索</h1>
<!-- TODO: ここに検索フォームと結果一覧 -->
<p><a href="fetch.php">画像URL取得</a> | <a href="admin.php">管理者画面</a> | <a href="logout.php">ログアウト</a></p>
</body>
</html>
