# マイグレーション計画: 推し活管理アプリ

外部キーで参照される側のテーブルから順に作ります。

| 順 | 内容 | 参照するテーブル | 備考 |
|---|---|---|---|
| 1 | users を作る | なし | Laravel に最初から入っているものを使う |
| 2 | oshis を作る（create_oshis_table） | users | user_id は CASCADE |
| 3 | events を作る（create_events_table） | users、oshis | user_id は CASCADE、oshi_id は RESTRICT |

- **順番の理由:** events は oshis を参照するので、oshis より先に作るとエラーになる。
- **元に戻すとき:** 逆の順（events → oshis → users）で削除する。`php artisan migrate:rollback` は自動で逆の順に実行する。
- **テストデータ:** シーダーも同じ順（ユーザー → 推し → イベント）で作る。
- **カラムを後から追加するとき:** 実行済みのファイルは書き換えず、新しいマイグレーションを作る。

## 余裕があれば追加するもの

| 機能 | 変更の内容 |
|---|---|
| F-10 お気に入り | events に is_favorite（BOOLEAN、デフォルト false）を追加する |
| F-11 写真の複数枚登録 | event_images テーブルを作り、events.image_path の写真を移す |
| F-12 イベントの種類 | events に type（VARCHAR(20)、デフォルト event）を追加する。値は event（イベント）と deadline（期限） |
