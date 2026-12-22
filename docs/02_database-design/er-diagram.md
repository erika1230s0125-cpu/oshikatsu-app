# ER図: 推し活管理アプリ

```mermaid
erDiagram
  users ||--o{ oshis : "登録する"
  users ||--o{ events : "登録する"
  oshis ||--o{ events : "選ばれる"

  users {
    bigint id PK
    varchar name "名前"
    varchar email UK "メールアドレス"
    varchar password "パスワード"
  }
  oshis {
    bigint id PK
    bigint user_id FK "ユーザーID"
    varchar name "推しの名前"
  }
  events {
    bigint id PK
    bigint user_id FK "ユーザーID"
    bigint oshi_id FK "推しID"
    varchar title "イベント名"
    datetime starts_at "開催日時"
    varchar location "場所（空でも可）"
    text description "詳細（空でも可）"
    text comment "感想（空でも可）"
    varchar image_path "写真（空でも可）"
    boolean is_attended "参加済みか"
  }
```

- 1人のユーザーは、推しを何人でも登録できる
- 1人のユーザーは、イベントをいくつでも登録できる
- 1つのイベントには、推しを1人だけ選ぶ

図では、作成日時・更新日時と、Breeze が使う一部のカラムを省略しています。
