# テーブル定義書: 推し活管理アプリ

## テーブル一覧

| テーブル | 日本語名 | 役割 | 関係する機能 |
|---|---|---|---|
| users | ユーザー | 会員の情報（Breeze のものをそのまま使う） | F-01 |
| oshis | 推し | ユーザーが登録した推し | F-02、F-05 |
| events | イベント | 推し活の予定と記録 | F-03〜F-08 |

ER図: [er-diagram.md](er-diagram.md)

## users（ユーザー）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT | NO | AUTO | ユーザーID（PK） |
| name | VARCHAR(255) | NO | - | 名前 |
| email | VARCHAR(255) | NO | - | メールアドレス |
| email_verified_at | TIMESTAMP | YES | NULL | メール確認日時（今回は使わない） |
| password | VARCHAR(255) | NO | - | パスワード（ハッシュ化して保存） |
| remember_token | VARCHAR(100) | YES | NULL | ログイン状態を保持するためのトークン |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

- インデックス: PRIMARY KEY (id)、UNIQUE (email)
- 外部キー: なし

## oshis（推し）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT | NO | AUTO | 推しID（PK） |
| user_id | BIGINT | NO | - | 登録したユーザーのID（FK） |
| name | VARCHAR(50) | NO | - | 推しの名前 |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

- インデックス: PRIMARY KEY (id)、INDEX (user_id)
- 外部キー: user_id → users(id) ON DELETE CASCADE

## events（イベント）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT | NO | AUTO | イベントID（PK） |
| user_id | BIGINT | NO | - | 登録したユーザーのID（FK） |
| oshi_id | BIGINT | NO | - | 推しのID（FK） |
| title | VARCHAR(100) | NO | - | イベント名 |
| starts_at | DATETIME | NO | - | 開催日時 |
| location | VARCHAR(100) | YES | NULL | 場所 |
| description | TEXT | YES | NULL | 詳細 |
| comment | TEXT | YES | NULL | 感想（参加後に書き足す） |
| image_path | VARCHAR(255) | YES | NULL | 写真の保存場所（1枚） |
| is_attended | BOOLEAN | NO | false | 参加状態（false は参加予定、true は参加済み） |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

- インデックス: PRIMARY KEY (id)、INDEX (user_id, starts_at)、INDEX (oshi_id)
- 外部キー:
  - user_id → users(id) ON DELETE CASCADE
  - oshi_id → oshis(id) ON DELETE RESTRICT

## 設計の理由

- **oshi_id を RESTRICT にする:** イベントが残っている推しは削除できない、という要件（US-11）をデータベースでも守るため。画面では削除の前にイベントの有無を調べ、削除できない理由を表示する。
- **user_id を CASCADE にする:** 退会したとき、その人の推しとイベントをすべて消すため。
- **events にも user_id を持たせる:** 推しをたどれば持ち主は分かるが、本人かどうかの確認（Policy）と一覧の取得を簡単にするため。
- **(user_id, starts_at) にインデックスを付ける:** 自分のイベントを日時の順に並べて表示するため（これからの予定は近い順、終わったイベントは新しい順）。

## 実装で気をつけること

- **推しの持ち主の確認:** イベントを保存するとき、選ばれた推しが本人の推しかどうかをバリデーションで確認する。外部キーだけでは、他人の推しのIDも保存できてしまう。
- **退会の処理:** イベント → ユーザーの順に、1つのトランザクションで削除する。推しが先に消えようとすると、oshi_id の RESTRICT で失敗するおそれがある。
- **写真のファイル:** データベースの行を消しても、写真のファイルは残る。イベントの削除、写真の差し替え、退会のときは、ファイルも削除する。
