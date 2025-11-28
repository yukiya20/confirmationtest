<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="/css/confirm.css">
</head>
<body>
    <header>
        <h1>FashionablyLate</h1>
    </header>

    <main>
        <div class="confirm-container">
            <h2>Confirm</h2>

            <form action="/thanks" method="POST">
                @csrf

                <table class="confirm-table">
                    <tr>
                        <th>お名前</th>
                        <td>{{ $inputs['last_name'] }}　{{ $inputs['first_name'] }}</td>
                    </tr>

                    <tr>
                        <th>性別</th>
                        <td>{{ $inputs['gender'] == 1 ? '男性' : ($inputs['gender'] == 2 ? '女性' : 'その他') }}</td>
                    </tr>

                    <tr>
                        <th>メールアドレス</th>
                        <td>{{ $inputs['email'] }}</td>
                    </tr>

                    <tr>
                        <th>電話番号</th>
                        <td>{{ $inputs['tel'] }}</td>
                    </tr>

                    <tr>
                        <th>住所</th>
                        <td>{{ $inputs['address'] }}</td>
                    </tr>

                    <tr>
                        <th>建物名</th>
                        <td>{{ $inputs['building'] ?? '（なし）' }}</td>
                    </tr>

                    <tr>
                        <th>お問い合わせの種類</th>
                        <td>{{ $category->contact }}</td>
                    </tr>

                    <tr>
                        <th class="top">お問い合わせ内容</th>
                        <td class="top">{{ $inputs['detail'] }}</td>
                    </tr>
                </table>

                @foreach($inputs as $key => $value)
                    @if($key !== '_token')
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach

                <div class="confirm-buttons">
                    <button type="submit" class="btn-main">送信</button>
                    <a href="{{ route('contact.index') }}" class="btn-sub">修正</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
