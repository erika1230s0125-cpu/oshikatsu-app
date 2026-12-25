# インフラ構成図: 推し活管理アプリ

デプロイ先: A（AWS を使い続ける）。選んだ理由は [tech-selection.md](../06_tech-selection/tech-selection.md) にあります。

ブログアプリと同じ EC2 で、並べて動かします。

```mermaid
graph TB
    Client[ブラウザ] -->|HTTPS 443| HostNginx
    subgraph AWS[AWS シドニーリージョン]
        subgraph EC2[EC2 Ubuntu]
            HostNginx[Nginx<br>SSL証明書]
            Blog[ブログのコンテナ]
            subgraph Oshi[推し活管理アプリ]
                WebNginx[nginx コンテナ] --> App[app コンテナ<br>Laravel]
                App --> Storage[(storage ボリューム<br>画像の保存先)]
            end
        end
        App -->|TCP 3306| RDS[(RDS MySQL 8.4<br>アプリごとにデータベースを分ける)]
        Blog -->|TCP 3306| RDS
    end
    HostNginx -->|oshi.et-blog.com<br>127.0.0.1:8001| WebNginx
    HostNginx -->|et-blog.com<br>127.0.0.1:8000| Blog
    GitHub[GitHub] -->|main に push| Actions[GitHub Actions]
    Actions -->|イメージを push| DockerHub[Docker Hub]
    Actions -->|SSH でデプロイ| EC2
    DockerHub -->|イメージを pull| EC2
```

## 通信の流れ

1. ブラウザからの通信は、EC2 の Nginx が HTTPS で受け取る。HTTP（80）で来たときは HTTPS に転送する
2. EC2 の Nginx が、アドレス（ドメイン名）を見て渡す先を決める。`oshi.et-blog.com` は推し活管理アプリの8001番、`et-blog.com` はブログの8000番に渡す。どちらの番号も EC2 の中からだけ使えるので、外からは直接つながらない
3. 推し活管理アプリの app コンテナの Laravel が処理し、データは RDS、画像は storage ボリュームに保存する

## デプロイの流れ

1. main に push すると、GitHub Actions がコードのチェックとテストをする
2. 成功したら Docker イメージを作り、Docker Hub に置く
3. GitHub Actions が EC2 に SSH で入り、新しいイメージを取得して起動し、マイグレーションを実行する

## セキュリティ

| ポート | 許可する相手 | 理由 |
|---|---|---|
| 22（SSH） | すべて（0.0.0.0/0） | GitHub Actions から EC2 に入ってデプロイするため。GitHub Actions の IP アドレスは毎回変わるので、1つに絞れない。ログインには秘密鍵を使い、鍵は GitHub の Secrets に保存する。今後、デプロイのときだけ許可する方式に変えたい |
| 80 / 443 | すべて（0.0.0.0/0） | 利用者の IP アドレスは前もって分からないため。80番は HTTPS への転送に使う |
| 3306（MySQL） | EC2 のセキュリティグループだけ | データベースに接続するのは EC2 の Laravel だけなので、インターネットからは直接つながらないようにする |

## ブログと並べて動かすための設定

| 項目 | ブログ | 推し活管理アプリ |
|---|---|---|
| アドレス | et-blog.com | oshi.et-blog.com（サブドメイン） |
| EC2 の中のポート | 8000 | 8001 |
| EC2 のフォルダと Docker Compose | 今のまま | 別のフォルダに分ける（コンテナと storage ボリュームも別になる） |
| RDS のデータベース | 今のまま | 同じ RDS の中に、新しいデータベースを作る |

Week 24 のデプロイで、次の順に設定します。

1. DNS に `oshi.et-blog.com` を追加し、EC2 の Elastic IP に向ける
2. RDS に、推し活管理アプリ用のデータベースとユーザーを作る
3. EC2 の Nginx に `oshi.et-blog.com` の設定を追加し、SSL 証明書を取る
4. 推し活管理アプリのコンテナを起動する

## 制約と注意

- RDSは停止しても7日で自動で起動する
- 無料プランは作成から6か月かクレジットを使い切ると終了する
- EC2 のメモリは2つのアプリで分け合う。デプロイの前に空きを確認し、足りなければブログのコンテナを止めて、推し活管理アプリだけを動かす
