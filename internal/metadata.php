<?php
// FLAG4専用：メタデータ風エンドポイント。8081（別プロセス）で公開する。
// 設計書 §5 参照。ブラウザから直接開かれても通ってしまう点は運用で割り切る
// （当日は8081を参加者のブラウザから触らせない）。厳密化するなら
// fetch.php 経由でのみ付与される内部トークンを要求する方式へ発展させること。
// TODO: $_SERVER['REMOTE_ADDR'] が 127.0.0.1 の場合のみ、認証情報JSONを返す。
//       それ以外は 403 を返す。
header('Content-Type: application/json; charset=utf-8');
// TODO: ここにREMOTE_ADDRのチェックとJSON返却を書く。
