<?php
// ログアウト。セッションを破棄してログイン画面へ。
session_start();
session_destroy();
header('Location: index.php');
exit;
