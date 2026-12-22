# インフラ構成図: 推し活管理アプリ

デプロイ先: A（AWS を使い続ける）

```mermaid
graph TB
    Client[ブラウザ] -->|HTTPS 443| HostNginx
    subgraph AWS[AWS シドニーリージョン]
        subgraph EC2[EC2 Ubuntu]
            HostNginx[Nginx<br>SSL証明書] -->|127.0.0.1:8000| WebNginx[nginx コンテナ]
            WebNginx --> App[app コンテナ<br>Laravel]
            App --> Storage[(storage ボリューム<br>画像の保存先)]
        end
        App -->|TCP 3306| RDS[(RDS<br>MySQL 8.4)]
    end
    GitHub[GitHub] -->|main に push| Actions[GitHub Actions]
    Actions -->|イメージを push| DockerHub[Docker Hub]
    Actions -->|SSH でデプロイ| EC2
    DockerHub -->|イメージを pull| EC2
```

## 通信の流れ

1. ブラウザからの通信は、EC2 の Nginx が HTTPS で受け取る。HTTP（80）で来たときは HTTPS に転送する
2. EC2 の Nginx が、Docker の nginx コンテナに渡す。8000番は EC2 の中からだけ使えるので、外からは直接つながらない
3. app コンテナの Laravel が処理し、データは RDS、画像は storage ボリュームに保存する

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

## 制約と注意

- RDSは停止しても7日で自動で起動する
- 無料プランは作成から6か月かクレジットを使い切ると終了する
- ブログとの共存はWeek 21で決める
