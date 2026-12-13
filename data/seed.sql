-- なんちゃって顧客管理システム：初期データ（全部ダミー）
-- 使い方： sqlite3 app.db < seed.sql
-- 設計書 vuln-game-design.md §3 のテーブル定義に沿うこと
-- 実在の個人情報・社内情報は絶対に入れないこと

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS secrets;

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  login_id TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,  -- ゲーム用のため平文（意図的）
  role TEXT NOT NULL CHECK (role IN ('user','admin')),
  display_name TEXT NOT NULL
);

CREATE TABLE customers (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  tel TEXT NOT NULL,
  email TEXT NOT NULL,
  memo TEXT NOT NULL,
  owner_id INTEGER NOT NULL
);

CREATE TABLE secrets (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  key TEXT NOT NULL,
  value TEXT NOT NULL
);

-- 一般ユーザー（参加者に配布するアカウント）
INSERT INTO users (login_id, password, role, display_name) VALUES
  ('tanaka', 'tanaka123', 'user', '田中（営業）'),
  ('suzuki', 'suzuki123', 'user', '鈴木（営業）'),
  ('sato',   'sato123',   'user', '佐藤（営業）');

-- 管理者：初期設定のまま（FLAG3のオチ。設計書 §5 参照）
INSERT INTO users (login_id, password, role, display_name) VALUES
  ('admin', 'password123', 'admin', '管理者');

-- 顧客ダミー（owner_id: 1=田中, 2=鈴木, 3=佐藤）
-- id 1〜4 は田中担当、5〜8 は鈴木担当、9〜12 は佐藤担当
INSERT INTO customers (name, tel, email, memo, owner_id) VALUES
  ('山田 太郎', '090-1111-0001', 'yamada@example.co.jp', '来月契約更新の見込みあり', 1),
  ('山本 花子', '090-1111-0002', 'yamamoto@example.co.jp', '見積り送付済み、返事待ち', 1),
  ('高橋 健一', '090-1111-0003', 'takahashi@example.co.jp', '紹介キャンペーン対象', 1),
  ('中村 美咲', '090-1111-0004', 'nakamura@example.co.jp', '社長の秘密メモ：来期の新商品は「こたつ型スピーカー」で決まり', 1),
  ('小林 翔太', '090-1111-0005', 'kobayashi@example.co.jp', 'クレーム対応中（納期遅れ）', 2),
  ('加藤 由美', '090-1111-0006', 'kato@example.co.jp', '年内に大型発注の予定', 2),
  ('吉田 直樹', '090-1111-0007', 'yoshida@example.co.jp', '担当変更の相談あり', 2),
  ('佐々木 亮', '090-1111-0008', 'sasaki@example.co.jp', '社長の秘密メモ：ボーナス査定は「ガリ勉」な人を高くする', 2),
  ('山口 智子', '090-1111-0009', 'yamaguchi@example.co.jp', '新規開拓リストから紹介', 3),
  ('松本 大輔', '090-1111-0010', 'matsumoto@example.co.jp', '次回訪問は12月上旬', 3),
  ('井上 結衣', '090-1111-0011', 'inoue@example.co.jp', 'DM送付済み', 3),
  ('木村 拓也', '090-1111-0012', 'kimura@example.co.jp', '社長の秘密メモ：金庫の暗証番号は誕生日', 3);

-- 「一番困る情報」（FLAG1のUNIONやFLAG3の管理者画面で見えるもの）
INSERT INTO secrets (key, value) VALUES
  ('給与テーブル（社長）', '社長 月給 1,200,000円／賞与 年2回 各3,000,000円'),
  ('給与テーブル（営業部長）', '営業部長 月給 650,000円／賞与 年2回 各800,000円'),
  ('社長の秘密メモ', '新商品「こたつ型スピーカー」の発売日は社内秘。金庫の暗証番号は誕生日。'),
  ('社内システム管理者パスワード', '※この行自体がネタです：管理画面の初期パスワードは password123 のまま');
