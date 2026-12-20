<!DOCTYPE html>
<html lang="ja">
<head><meta charset="utf-8"><title>顧客管理システム</title></head>
<body>
<h1>顧客管理システム</h1>
<form method="POST" action="login.php">
    <label for="login_id">ログインID:</label>
    <input type="text" id="login_id" name="login_id" required>
    <br>
    <label for="password">パスワード:</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">ログイン</button>
</form>
<p>パスワードは定期的に変更しましょう</p>
<?php // ★対策済み：管理者パスワードは推測できないものにし、アカウント情報をコメントに書かない（FLAG3） ?>
</body>
</html>
