<?php
// ログイン画面にPOSTを送って、返ってきたヘッダーを返す関数
function postLogin(string $id, string $pw): array {
    $data = http_build_query(['login_id' => $id, 'password' => $pw]);
    $ctx = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $data,
        'follow_location' => 0,   // リダイレクトを追わず、その場で止める
        'ignore_errors' => true,  // エラーでも中身を受け取る
    ]]);
    file_get_contents('http://localhost:8080/login.php', false, $ctx);
    return $http_response_header;  // ステータスやLocationが入る配列
}

// ヘッダーの中に指定の文字列を含む行があるか探す
function headerHas(array $headers, string $needle): bool {
    foreach ($headers as $h) {
        if (stripos($h, $needle) !== false) return true;
    }
    return false;
}

// ケース1: 正しいパスワード → 検索画面へリダイレクトされるはず
$h = postLogin('admin', 'password123');
echo headerHas($h, 'Location: search.php') ? "PASS: login ok\n" : "FAIL: login ok\n";

// ケース2: 間違ったパスワード → 検索画面へは行かないはず
$h = postLogin('ここにID', 'wrong-password');
echo !headerHas($h, 'Location: search.php') ? "PASS: wrong password rejected\n" : "FAIL: wrong password rejected\n";
