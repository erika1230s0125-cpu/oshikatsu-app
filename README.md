# 推し活管理アプリ

推しがたくさんいる人が、推しごとに予定を管理し、参加したイベントを写真や感想と一緒に残せるアプリです。

> 設計が終わり、Week 22 から実装を始めます。

## 作る理由

推し活の予定はカレンダーアプリ、写真は写真フォルダと、別々に管理していて、いつのイベントの写真か思い出せないことがありました。推しごとの予定と思い出を、1つの場所にまとめるために作ります。

## 主な機能（MVP）

- 会員登録・ログイン
- 推しの登録・編集・削除
- イベントの登録・編集・削除（グッズの予約締切などの期限も登録できる）
- 推しごとの絞り込み
- 写真と感想の登録
- 参加予定・参加済みの切り替え（ページの再読み込みなし）
- 推しとイベントは、登録した本人だけが見られる

## 使用技術

| 分類 | 技術 |
|---|---|
| バックエンド | PHP 8.2、Laravel 12、Laravel Breeze |
| フロントエンド | Blade、Tailwind CSS、Alpine.js |
| データベース | MySQL 8.4 |
| インフラ | Docker、AWS（EC2、RDS）、GitHub Actions |

選んだ理由は [技術選定](docs/06_tech-selection/tech-selection.md) にあります。

## 進み具合

[カンバンボード（GitHub Projects）](https://github.com/users/erika1230s0125-cpu/projects/1)で管理しています。

| 時期 | 内容 |
|---|---|
| Week 22 | 環境構築、ログイン、推しの管理、イベントの登録 |
| Week 23 | イベントの編集・削除、権限管理、絞り込み、写真、参加済みの切り替え |
| Week 24 | 見た目の調整、テスト、デプロイ |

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
