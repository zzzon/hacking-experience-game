<?php
// F1 ログイン画面。設計書 §5 FLAG3 の伏線をここに置く。
// TODO: ログインフォーム（login_id / password → login.phpへPOST）を作る。
// TODO: 伏線1：画面下に小さく「パスワードは定期的に変更しましょう（未実施）」と表示する。
// TODO: 伏線2：HTMLコメントに <!-- TODO: adminのパスワード変更する --> を入れる。
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>顧客管理システム</title></head>
<body>
<h1>顧客管理システム</h1>
<!-- TODO: adminのパスワード変更する -->
<form method="POST" action="login.php">
    <label for="login_id">ログインID:</label>
    <input type="text" id="login_id" name="login_id" required>
    <br>
    <label for="password">パスワード:</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">ログイン</button>
</form>
<p>パスワードは定期的に変更しましょう（未実施）</p>
</body>
</html>
