# ルーティング設計書: ToDoアプリ

| 画面・操作 | メソッド | URL | ルート名 | コントローラー@アクション | ログイン | 権限（Policy） |
|---|---|---|---|---|---|---|
| タスク一覧 | GET | /tasks | tasks.index | TaskController@index | 必要 | - |
| タスク作成フォーム | GET | /tasks/create | tasks.create | TaskController@create | 必要 | - |
| タスクの保存 | POST | /tasks | tasks.store | TaskController@store | 必要 | - |
| タスク詳細 | GET | /tasks/{task} | tasks.show | TaskController@show | 必要 | 自分のタスクだけ |
| タスク編集フォーム | GET | /tasks/{task}/edit | tasks.edit | TaskController@edit | 必要 | 自分のタスクだけ |
| タスクの更新 | PUT | /tasks/{task} | tasks.update | TaskController@update | 必要 | 自分のタスクだけ |
| タスクの削除 | DELETE | /tasks/{task} | tasks.destroy | TaskController@destroy | 必要 | 自分のタスクだけ |
| 完了の切り替え（Ajax） | PATCH | /tasks/{task}/toggle | tasks.toggle | TaskController@toggle | 必要 | 自分のタスクだけ |

※ 会員登録・ログイン・ログアウトの画面は Breeze が作るルートを使う
※ 完了の切り替え（Ajax）は画面を返さず、JSON（完了の状態）を返す
