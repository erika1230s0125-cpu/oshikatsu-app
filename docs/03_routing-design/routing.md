# ルーティング設計書: 推し活管理アプリ

## イベント

| 画面・操作 | メソッド | URL | ルート名 | コントローラー@アクション | ログイン | 権限（Policy） |
|---|---|---|---|---|---|---|
| イベント一覧（推しで絞り込み） | GET | /events?oshi_id=... | events.index | EventController@index | 必要 | - |
| イベント登録フォーム | GET | /events/create | events.create | EventController@create | 必要 | - |
| イベントの保存 | POST | /events | events.store | EventController@store | 必要 | - |
| イベント詳細 | GET | /events/{event} | events.show | EventController@show | 必要 | 自分のイベントのみ |
| イベント編集フォーム（感想・写真） | GET | /events/{event}/edit | events.edit | EventController@edit | 必要 | 自分のイベントのみ |
| イベントの更新 | PUT | /events/{event} | events.update | EventController@update | 必要 | 自分のイベントのみ |
| イベントの削除 | DELETE | /events/{event} | events.destroy | EventController@destroy | 必要 | 自分のイベントのみ |
| 参加状態の切り替え（Ajax） | PATCH | /events/{event}/toggle | events.toggle | EventController@toggle | 必要 | 自分のイベントのみ |

## 推し

| 画面・操作 | メソッド | URL | ルート名 | コントローラー@アクション | ログイン | 権限（Policy） |
|---|---|---|---|---|---|---|
| 推し一覧 | GET | /oshis | oshis.index | OshiController@index | 必要 | - |
| 推し登録フォーム | GET | /oshis/create | oshis.create | OshiController@create | 必要 | - |
| 推しの保存 | POST | /oshis | oshis.store | OshiController@store | 必要 | - |
| 推し編集フォーム | GET | /oshis/{oshi}/edit | oshis.edit | OshiController@edit | 必要 | 自分の推しのみ |
| 推しの更新 | PUT | /oshis/{oshi} | oshis.update | OshiController@update | 必要 | 自分の推しのみ |
| 推しの削除 | DELETE | /oshis/{oshi} | oshis.destroy | OshiController@destroy | 必要 | 自分の推しのみ |

※ 会員登録・ログイン・ログアウトの画面は Breeze が作るルートを使う
※ ログイン・会員登録の後は、Breeze の /dashboard ではなくイベント一覧（events.index）に移動する
※ イベント一覧の並び順: 開催日時が今より後のものを近い順に並べ、その下に終わったものを新しい順に並べる。推しで絞り込んだときも同じ
※ 参加状態の切り替え（Ajax）は画面を返さず、JSON（参加状態）を返す
※ 推しの削除: OshiController@destroy で、削除する前にその推しのイベントがないかを確かめる。残っていたら削除せず、推し一覧に戻って理由を表示する
　 （DB でも events.oshi_id を RESTRICT にしているので、チェックを忘れても推しは消えない）
