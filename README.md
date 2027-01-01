# 推し活管理アプリ

推しがたくさんいる人が、推しごとに予定を管理し、参加したイベントを写真や感想と一緒に残せるアプリです。

**公開URL:** https://oshi.et-blog.com

![イベント一覧](docs/images/events-index.jpeg)

| イベント詳細 | スマホ |
|---|---|
| <img src="docs/images/events-show.jpeg" alt="イベント詳細" width="480"> | <img src="docs/images/events-mobile.png" alt="スマホの一覧" width="220"> |

スクリーンショット内のイラスト: [shigureni free illust](https://shigureni.com/)

## 作る理由

推し活の予定はカレンダーアプリ、写真は写真フォルダと、別々に管理していて、いつのイベントの写真か思い出せないことがありました。推しごとの予定と思い出を、1つの場所にまとめるために作りました。

## 主な機能

- 会員登録・ログイン・ログアウト
- 推しの登録・編集・削除（イベントが残っている推しは削除できない）
- イベントの登録・一覧・詳細・編集・削除
- 推しごとの絞り込み
- 写真のアップロードと感想の記録
- 参加予定・参加済みの切り替え（Ajax。ページの再読み込みなし）
- 権限管理（Policy）。推しとイベントは、登録した本人だけが見られる
- スマホ対応

## 使用技術

| 分類 | 技術 |
|---|---|
| バックエンド | PHP 8.2、Laravel 12、Laravel Breeze |
| フロントエンド | Blade、Tailwind CSS、Alpine.js |
| データベース | MySQL 8.4 |
| テスト | PHPUnit（41件）、Laravel Pint |
| インフラ | Docker、AWS（EC2、RDS）、Nginx、GitHub Actions、Docker Hub |
| 開発の補助 | Claude Code |

選んだ理由は [技術選定](docs/06_tech-selection/tech-selection.md) にあります。

## 工夫した点

- **一覧の並び順**: アプリを開いたとき、一番知りたいのは次の予定だと考えました。これからの予定を近い順で上に、終わった予定を新しい順で下に並べています。
- **自分だけの記録を守る**: 推しとイベントは、登録した本人だけが見られます。他人の予定のURLを直接開いても、403（権限がありません）のページが表示されます。
- **自動テストとデプロイ**: main にマージすると、GitHub Actions がテストを行い、成功したときだけ本番に反映します。テストが失敗するとそこで止まるので、本番は前の版のまま動き続けます。

## 苦労した点

- **本番環境の準備**: DNS、データベース、Nginx、SSL証明書、環境変数と、設定する場所が多く、いまどこで何をしているのか混乱しました。「手元のPC」と「EC2の中」のどちらの作業かを確かめながら、1つずつ結果を確認して進めました。
- **環境変数のコピー漏れ**: 本番の `APP_KEY` で、先頭の `base64:` が抜けていました。起動する前に文字数を確認して見つけ、直すことができました。この経験から、設定したら必ず確認してから次へ進むようにしています。

## セットアップ方法

Docker と Node.js が必要です。

### 1. コードを取得する

```bash
git clone https://github.com/erika1230s0125-cpu/oshikatsu-app.git
cd oshikatsu-app
cp .env.example .env
cp src/.env.example src/.env
```

### 2. `src/.env` を編集する

```ini
APP_URL=http://localhost:8001
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=secret
```

### 3. 起動する

```bash
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan storage:link
cd src
npm install
npm run dev
```

http://localhost:8001 を開きます。

### テスト

```bash
docker compose exec app php artisan test
```

## 今後の予定

- 1つのイベントに、写真を複数枚登録できるようにする
- 予定が近づいたら知らせるリマインド機能
- 参加状態での絞り込み
- パスワード再設定メールの送信（いまは本番でメールを送る設定をしていない）

## ドキュメント

| 文書 | 内容 |
|---|---|
| [設計概要](docs/00_overview.md) | 設計書の一覧と、大事にしたこと |
| [要件定義書](docs/requirements.md) | ペルソナ、MVP、機能、ユーザーストーリー |
| [画面設計](docs/01_screen-design/figma.md) | Figma のリンク、画面遷移図 |
| [DB設計](docs/02_database-design/table-definitions.md) | テーブル定義（[ER図](docs/02_database-design/er-diagram.md)） |
| [ルーティング設計](docs/03_routing-design/routing.md) | 画面と URL の一覧 |
| [インフラ構成図](docs/05_infrastructure/infrastructure.md) | 本番環境の構成 |
| [スプリント計画](docs/sprint-plan.md) | Week 22〜24 の計画 |
| [見積書](docs/estimate.md) | 工数と金額 |

## 学習記録

6か月間の学習の総合プロジェクトとして、要件定義から設計・実装・テスト・デプロイまで行いました。

| 時期 | 内容 |
|---|---|
| Week 18〜21 | 要件定義、設計、見積もり、スプリント計画 |
| Week 22 | 環境構築、ログイン、推しとイベントの登録、写真 |
| Week 23 | 編集・削除、権限管理、絞り込み、参加済みの切り替え、スマホ対応 |
| Week 24 | 自動テスト、デプロイ、README |

進み具合は [カンバンボード](https://github.com/users/erika1230s0125-cpu/projects/1) で管理しました。
