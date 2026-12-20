<?php
// セキュリティテスト
// 脆弱版（8080）では攻撃が成功し、対策版（8081）では防げることを確認する
//
// ケース1・2: ログイン（正常系／異常系）
// ケース3・4: FLAG1 SQLインジェクション
// ケース5・6: FLAG2 IDOR（他人の顧客が見える）
// ケース7・8: FLAG3 弱い管理者パスワード
// ケース9・10: FLAG4 保存型XSS
// ログイン画面にPOSTを送って、返ってきたヘッダーを返す関数
function postLogin(string $base ,string $id, string $pw): array {
    $data = http_build_query(['login_id' => $id, 'password' => $pw]);
    $ctx = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $data,
        'follow_location' => 0,   // リダイレクトを追わず、その場で止める
        'ignore_errors' => true,  // エラーでも中身を受け取る
    ]]);
    file_get_contents($base  . '/login.php', false, $ctx);
    return $http_response_header;  // ステータスやLocationが入る配列
}

// ヘッダーの中に指定の文字列を含む行があるか探す
function headerHas(array $headers, string $needle): bool {
    foreach ($headers as $h) {
        if (stripos($h, $needle) !== false) return true;
    }
    return false;
}

// ヘッダーからセッションCookieを取り出す
function extractCookie(array $headers): string {
    foreach ($headers as $h) {
        if (stripos($h, 'Set-Cookie:') === 0) {
            $parts = explode(';', substr($h, strlen('Set-Cookie:')));
            return trim($parts[0]);  // PHPSESSID=... の部分
        }
    }
    return '';
}

// Cookieを付けてページを取得する
function getPage(string $url, string $cookie): string {
    $ctx = stream_context_create(['http' => [
        'method' => 'GET',
        'header' => "Cookie: $cookie\r\n",
        'ignore_errors' => true,
    ]]);
    return file_get_contents($url, false, $ctx);
}

// ケース1: 正しいパスワード → 検索画面へリダイレクトされるはず
$h = postLogin('http://localhost:8080', 'admin', 'admin123');
echo headerHas($h, 'Location: search.php') ? "PASS: login ok\n" : "FAIL: login ok\n";

// ケース2: 間違ったパスワード → 検索画面へは行かないはず
$h = postLogin('http://localhost:8080', 'admin', 'wrong-password');
echo !headerHas($h, 'Location: search.php') ? "PASS: wrong password rejected\n" : "FAIL: wrong password rejected\n";

// ケース3: FLAG1 SQLインジェクション（脆弱版）
// tanakaでログインし、検索に ' OR 1=1 -- を入れると
// 本来見えない他人の担当顧客まで表示されるはず
$h = postLogin('http://localhost:8080', 'tanaka', 'tanaka123');
$cookie = extractCookie($h);
$html = getPage('http://localhost:8080/search.php?q=' . urlencode("' OR 1=1 --"), $cookie);
echo str_contains($html, '山口') ? "PASS: FLAG1 vulnerable\n" : "FAIL: FLAG1 vulnerable\n";

// ケース4: FLAG1 SQLインジェクション（対策版8081）
// 同じ攻撃をしても、他人の担当顧客は表示されないはず
$h = postLogin('http://localhost:8081', 'tanaka', 'tanaka123');
$cookie = extractCookie($h);
$html = getPage('http://localhost:8081/search.php?q=' . urlencode("' OR 1=1 --"), $cookie);
echo !str_contains($html, '山口') ? "PASS: FLAG1 fixed\n" : "FAIL: FLAG1 fixed\n";

// ケース5: FLAG2 IDOR（脆弱版8080）
// tanakaでログインし、他人の担当顧客の詳細を直接開くと表示されるはず
$h = postLogin('http://localhost:8080', 'tanaka', 'tanaka123');
$cookie = extractCookie($h);
$html = getPage('http://localhost:8080/detail.php?id=9', $cookie);
echo str_contains($html, '山口') ? "PASS: FLAG2 vulnerable\n" : "FAIL: FLAG2 vulnerable\n";

// ケース6: FLAG2 IDOR（対策版8081）
// 同じURLを開いても、他人の担当顧客は表示されないはず
$h = postLogin('http://localhost:8081', 'tanaka', 'tanaka123');
$cookie = extractCookie($h);
$html = getPage('http://localhost:8081/detail.php?id=9', $cookie);
echo !str_contains($html, '山口') ? "PASS: FLAG2 fixed\n" : "FAIL: FLAG2 fixed\n";

// ケース7: FLAG3 弱い管理者パスワード（脆弱版8080）
// admin / admin123 でログインできてしまうはず
$h = postLogin('http://localhost:8080', 'admin', 'admin123');
echo headerHas($h, 'Location: search.php') ? "PASS: FLAG3 vulnerable\n" : "FAIL: FLAG3 vulnerable\n";

// ケース8: FLAG3 弱い管理者パスワード（対策版8081）
// admin / admin123 ではログインできないはず
$h = postLogin('http://localhost:8081', 'admin', 'admin123');
echo !headerHas($h, 'Location: search.php') ? "PASS: FLAG3 fixed\n" : "FAIL: FLAG3 fixed\n";

// Cookieを付けてフォームを送信する
function postPage(string $url, string $cookie, array $fields): string {
    $ctx = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\nCookie: $cookie\r\n",
        'content' => http_build_query($fields),
        'ignore_errors' => true,
    ]]);
    return file_get_contents($url, false, $ctx);
}

// ケース9: FLAG4 保存型XSS（脆弱版8080）
// 表示名にスクリプトを入れると、検索画面にそのまま出力されるはず
$h = postLogin('http://localhost:8080', 'tanaka', 'tanaka123');
$cookie = extractCookie($h);
postPage('http://localhost:8080/profile.php', $cookie, ['display_name' => '<script>alert(1)</script>']);
$html = getPage('http://localhost:8080/search.php', $cookie);
echo str_contains($html, '<script>alert(1)</script>') ? "PASS: FLAG4 vulnerable\n" : "FAIL: FLAG4 vulnerable\n";
postPage('http://localhost:8080/profile.php', $cookie, ['display_name' => '田中']);  // 元に戻す

// ケース10: FLAG4 保存型XSS（対策版8081）
// 表示名にスクリプトを入れても、エスケープされて文字として表示されるはず
$h = postLogin('http://localhost:8081', 'tanaka', 'tanaka123');
$cookie = extractCookie($h);
postPage('http://localhost:8081/profile.php', $cookie, ['display_name' => '<script>alert(1)</script>']);
$html = getPage('http://localhost:8081/search.php', $cookie);
echo str_contains($html, '&lt;script&gt;') ? "PASS: FLAG4 fixed\n" : "FAIL: FLAG4 fixed\n";
postPage('http://localhost:8081/profile.php', $cookie, ['display_name' => '田中']);  // 元に戻す
