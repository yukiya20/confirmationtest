# 1. アプリケーション名

FashionablyLate - お問い合わせ管理アプリ
ECサイトを想定した「お問い合わせフォーム」と「管理画面」を実装した Laravel アプリです。

# 2. 環境構築

・git clone <リポジトリURL>
・cd confirmationtest
・cp .env.example .env
・docker-compose up -d --build
・docker-compose exec app bash
・composer install
・php artisan key:generate
・php artisan migrate --seed


# 3. 使用技術（実行環境）

・PHP 8.x
・Laravel 8.x
・MySQL 8.x
・Docker / docker-compose
・Laravel Fortify（認証）
・HTML / CSS
・Eloquent ORM

# 4. ER図

![ER図](./confirmtest.png)


# 5. URL

アクセスURL
・お問い合わせ:http://localhost:8080/
・ユーザー登録:http://localhost:8080/register
・管理画面　　:http://localhost:8080/admin