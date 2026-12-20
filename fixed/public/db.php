<?php
// DB接続の共通部品。脆弱性の仕込みはここには入れない。
// 使い方：各画面の先頭で require __DIR__ . '/db.php'; と書くと $pdo が使える。
$pdo = new PDO('sqlite:' . __DIR__ . '/../data/app.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
session_start();
