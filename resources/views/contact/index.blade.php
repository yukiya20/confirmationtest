<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="/css/contact.css">
</head>
<body>
    <header>
        FashionablyLate
    </header>
    
    <div class="contact-container">
        <h2>Contact</h2>

        <form action="/confirm" method="POST">
            @csrf

            <div class="form-group">
                <label>お名前 <span class="required">※</span></label>
                <div class="form-right">
                    <div class="name-fields">
                        <input type="text" name="last_name" placeholder="例：山田" value="{{ old('last_name') }}">
                        <input type="text" name="first_name" placeholder="例：太郎" value="{{ old('first_name') }}">
                    </div>
                    @error('last_name') <p class="error">{{ $message }}</p> @enderror
                    @error('first_name') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>性別 <span class="required">※</span></label>
                <div class="form-right">
                    <div class="gender-options">
                        <label><input type="radio" name="gender" value="1" {{ old('gender') == 1 ? 'checked' : '' }}> 男性</label>
                        <label><input type="radio" name="gender" value="2" {{ old('gender') == 2 ? 'checked' : '' }}> 女性</label>
                        <label><input type="radio" name="gender" value="3" {{ old('gender') == 3 ? 'checked' : '' }}>その他</label>
                    </div>
                    @error('gender')
                       <p class="error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>メールアドレス <span class="required">※</span></label>
                <div class="form-right">
                    <input type="text" name="email" class="wide" placeholder="例：test@example.com" value="{{ old('email') }}">
                    @error('email')
                       <p class="error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>電話番号 <span class="required">※</span></label>
                <div class="form-right">
                    <div class="tel-fields">
                        <input type="text" name="tel1" maxlength="6" placeholder="080" value="{{ old('tel1') }}">
                        <span class="tel-separator">-</span>
                        <input type="text" name="tel2" maxlength="6" placeholder="1234" value="{{ old('tel2') }}">
                        <span class="tel-separator">-</span>
                        <input type="text" name="tel3" maxlength="6" placeholder="5678" value="{{ old('tel3') }}">
                    </div>
                    @if ($errors->has('tel1'))
                        <p class="error">{{ $errors->first('tel1') }}</p>
                    @elseif ($errors->has('tel2'))
                        <p class="error">{{ $errors->first('tel2') }}</p>
                    @elseif ($errors->has('tel3'))
                        <p class="error">{{ $errors->first('tel3') }}</p>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label>住所 <span class="required">※</span></label>
                <div class="form-right">
                    <input type="text" name="address" class="wide" placeholder="例：東京都渋谷区1-2-3" value="{{ old('address') }}">
                      @error('address') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

            <div class="form-group">
                <label>建物名</label>
                <div class="form-right">
                    <input type="text" name="building" class="wide" placeholder="例：アパート名・部屋番号" value="{{ old('building') }}">
                </div>
            </div>

            <div class="form-group">
                <label>お問い合わせの種類 <span class="required">※</span></label>
                <div class="form-right">
                    <select name="category_id">
                        <option value="">選択してください</option>
                           @foreach ($categories as $category)
                           <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->contact }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>お問い合わせ内容 <span class="required">※</span></label>
                <div class="form-right">
                    <textarea name="detail" class="wide" placeholder="お問い合わせ内容を入力してください">{{ old('detail') }}</textarea>
                    @error('detail') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-group submit-btn">
                <button type="submit" class="btn-main">確認画面へ</button>
            </div>
        </form>
    </div>
</body>
</html>
