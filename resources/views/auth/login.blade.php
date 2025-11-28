<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="/css/login.css">
    
</head>
<body class="bg-cream">
    <header>
        FashionablyLate
        <div class="header-link">
            <a href="{{ route('register') }}" class="header-btn">register</a>
        </div>
    </header>

    <h2>Login</h2>

    <div class="login-container">
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="form-group">
                <label for="email" class="login-label">メールアドレス</label>
                <input type="email" name="email" id="email" placeholder="例: test@example.com" required>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="login-label">パスワード</label>
                <input type="password" name="password" id="password" placeholder="例: coachtech1106" required>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-main">ログイン</button>
        </form>
    </div>
</body>
</html>
