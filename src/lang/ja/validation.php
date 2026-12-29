<?php

return [

    // ルールごとのメッセージ
    'required' => ':attributeは必須です。',
    'integer' => ':attributeは整数で入力してください。',
    'email' => ':attributeは正しい形式で入力してください。',
    'lowercase' => ':attributeは小文字で入力してください。',
    'unique' => 'この:attributeはすでに登録されています。',
    'confirmed' => ':attributeが確認用と一致しません。',
    'current_password' => 'パスワードが正しくありません。',
    'date' => ':attributeは正しい日時を入力してください。',
    'exists' => '選択された:attributeは存在しません。',
    'image' => ':attributeは画像ファイルを選んでください。',
    'mimes' => ':attributeは:values形式のファイルを選んでください。',
    'uploaded' => ':attributeのアップロードに失敗しました。',

    'max' => [
        'string' => ':attributeは:max文字以内で入力してください。',
        'numeric' => ':attributeは:max以下で入力してください。',
        'file' => ':attributeは:max KB以下のファイルを選んでください。',
    ],

    'min' => [
        'string' => ':attributeは:min文字以上で入力してください。',
        'numeric' => ':attributeは:min以上で入力してください。',
    ],

    // 項目名（name 属性）の日本語名
    'attributes' => [
        'name' => '名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'oshi_id' => '推し',
        'title' => 'イベント名',
        'starts_at' => '日時',
        'location' => '場所',
        'description' => '詳細',
        'image' => '写真',
        'comment' => '感想',
    ],

];
