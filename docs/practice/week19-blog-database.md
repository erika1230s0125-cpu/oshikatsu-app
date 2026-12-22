# DB設計書: ブログシステム

ユーザーが記事を投稿し、コメントとタグを付けられるブログのDB設計です。

## テーブル一覧

| テーブル | 日本語名 | 役割 |
|---|---|---|
| users | ユーザー | 会員の情報 |
| posts | 投稿 | ブログの記事 |
| comments | コメント | 投稿に付くコメント |
| tags | タグ | 投稿を分類する言葉 |
| post_tag | 投稿とタグ（中間テーブル） | どの投稿にどのタグが付いているか |

## ER図

```mermaid
erDiagram
  users ||--o{ posts : "投稿する"
  users ||--o{ comments : "書く"
  posts ||--o{ comments : "付く"
  posts ||--o{ post_tag : "持つ"
  tags ||--o{ post_tag : "使われる"

  users {
    bigint id PK
    varchar name
    varchar email UK
    varchar password
  }
  posts {
    bigint id PK
    bigint user_id FK
    varchar title
    text content
    boolean published
  }
  comments {
    bigint id PK
    bigint post_id FK
    bigint user_id FK
    text content
  }
  tags {
    bigint id PK
    varchar name UK
  }
  post_tag {
    bigint post_id PK, FK
    bigint tag_id PK, FK
  }
```

作成日時と更新日時は、図では省略しています。

## users（ユーザー）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT | NO | AUTO | ユーザーID（PK） |
| name | VARCHAR(50) | NO | - | ユーザー名 |
| email | VARCHAR(255) | NO | - | メールアドレス |
| password | VARCHAR(255) | NO | - | パスワード（ハッシュ化して保存） |
| created_at | TIMESTAMP | NO | CURRENT | 作成日時 |
| updated_at | TIMESTAMP | NO | CURRENT | 更新日時 |

- インデックス: PRIMARY KEY (id)、UNIQUE (email)
- 外部キー: なし

## posts（投稿）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT | NO | AUTO | 投稿ID（PK） |
| user_id | BIGINT | NO | - | 投稿したユーザーのID（FK） |
| title | VARCHAR(200) | NO | - | タイトル |
| content | TEXT | NO | - | 本文 |
| published | BOOLEAN | NO | false | 公開状態（false は下書き） |
| created_at | TIMESTAMP | NO | CURRENT | 作成日時 |
| updated_at | TIMESTAMP | NO | CURRENT | 更新日時 |

- インデックス: PRIMARY KEY (id)、INDEX (user_id)、INDEX (created_at)
- 外部キー: user_id → users(id) ON DELETE CASCADE

## comments（コメント）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT | NO | AUTO | コメントID（PK） |
| post_id | BIGINT | NO | - | コメントが付いた投稿のID（FK） |
| user_id | BIGINT | NO | - | コメントを書いたユーザーのID（FK） |
| content | TEXT | NO | - | コメントの本文 |
| created_at | TIMESTAMP | NO | CURRENT | 作成日時 |
| updated_at | TIMESTAMP | NO | CURRENT | 更新日時 |

- インデックス: PRIMARY KEY (id)、INDEX (post_id)、INDEX (user_id)
- 外部キー:
  - post_id → posts(id) ON DELETE CASCADE
  - user_id → users(id) ON DELETE CASCADE

## tags（タグ）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT | NO | AUTO | タグID（PK） |
| name | VARCHAR(50) | NO | - | タグ名 |
| created_at | TIMESTAMP | NO | CURRENT | 作成日時 |
| updated_at | TIMESTAMP | NO | CURRENT | 更新日時 |

- インデックス: PRIMARY KEY (id)、UNIQUE (name)
- 外部キー: なし

## post_tag（投稿とタグの中間テーブル）

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| post_id | BIGINT | NO | - | 投稿ID（PK、FK） |
| tag_id | BIGINT | NO | - | タグID（PK、FK） |

- インデックス: PRIMARY KEY (post_id, tag_id)、INDEX (tag_id)
- 外部キー:
  - post_id → posts(id) ON DELETE CASCADE
  - tag_id → tags(id) ON DELETE CASCADE

## 設計の理由

- **中間テーブル post_tag を作る:** 1つの投稿に複数のタグが付き、1つのタグも複数の投稿に付く（多対多）。posts に tag_id を1つ持たせる形では、タグを1つしか付けられない。
- **post_tag の主キーを2つのカラムの組み合わせにする:** 同じ投稿に同じタグが二重に付くのを防ぐため。
- **tags.name を UNIQUE にする:** 同じ名前のタグが2つできると、タグで探したときに結果が分かれてしまうため。
- **posts.created_at にインデックスを付ける:** 投稿一覧を新しい順に並べるため。
- **ON DELETE CASCADE にする:** 投稿を消したとき、持ち主のいないコメントやタグの紐づけを残さないため。タグを消しても、消えるのは紐づけだけで投稿は残る。
