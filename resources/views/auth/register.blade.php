<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">

</head>
<body class="bg-cream">
    <header>
        FashionablyLate
            <a href="{{ route('login') }}" class="header-btn">login</a>
    </header>

    <h2>Register</h2>

    <div class="register-container">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <div>
                <div class="form-group">
                    <label for="name">お名前</label>
                    <input id="name" type="text" name="name"
                    placeholder="例: 山田  太郎"
                    value="{{ old('name') }}">
                    @error('name')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <div class="form-group">
                    <label for="email">メールアドレス</label>
                    <input id="email" type="email" name="email"
                    placeholder="例: test@exsample.com"
                    value="{{ old('email') }}">
                    @error('email')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div>
                <div class="form-group">
                    <label for="password">パスワード</label>
                    <input id="password" type="password" name="password"
                    placeholder="例: coachtech1106">
                    @error('password')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn-main">登録</button>
        </form>

    </div>
</body>
</html>
