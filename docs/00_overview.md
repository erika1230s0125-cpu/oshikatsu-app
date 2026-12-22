# 設計概要: 推し活管理アプリ

## どんなアプリか

推しがたくさんいる人が、推しごとに予定を管理し、参加したイベントを写真や感想と一緒に残せるアプリです。

## 設計書の一覧

| 設計書 | 内容 |
|---|---|
| [requirements.md](requirements.md) | 要件定義書（Week 18） |
| [figma.md](01_screen-design/figma.md) | 画面設計（Figma のリンク、画面遷移図） |
| [table-definitions.md](02_database-design/table-definitions.md) | テーブル定義 |
| [er-diagram.md](02_database-design/er-diagram.md) | ER図 |
| [migration-plan.md](02_database-design/migration-plan.md) | マイグレーション計画 |
| [routing.md](03_routing-design/routing.md) | 画面とURL・HTTPメソッドの一覧 |
| [workload.md](04_estimation/workload.md) | 工数見積もり |
| [schedule.md](04_estimation/schedule.md) | スケジュール |
| [infrastructure.md](05_infrastructure/infrastructure.md) | インフラ構成図 |

## 使う技術

| 分類 | 技術 |
|---|---|
| アプリ | Laravel、Blade、Breeze |
| データベース | MySQL 8.4（AWS RDS） |
| デプロイ先 | AWS EC2（Docker、GitHub Actions でデプロイ） |

## 設計で大事にしたこと

- 自分の推しとイベントは、本人だけが見られるようにする（Policy）
- イベントが残っている推しは削除できないようにし、記録が消えるのを防ぐ
- 予定に感想と写真を書き足すとそのまま記録になり、詳細画面で予定と記録を一緒に見られる

## Week 21 で決めること

- 同じ EC2 で、ブログと並べて動かすか、置き換えるか
