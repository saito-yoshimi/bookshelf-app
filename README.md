# プロジェクト名

「BookShelf 書籍レビューアプリ」

# 概要

書籍レビューアプリケーション「BookShelf」を実装したLaravelプロジェクトです。
ユーザーは書籍を登録・閲覧し、レビューの投稿やお気に入り登録ができます。
ジャンルによる分類やレビューへのいいね機能、平均評価に基づくランキング機能も備えています。

## 作成者

齊藤香美

## 使用技術

- PHP 8.3.6
- Laravel 10.50.3
- MySQL 8.0
- Nginx
- Docker 29.1.3
- Docker Compose v5.3.1
- Laravel Sail
- Vite
- Alpine.js
- Laravel Fortify（認証）
- phpMyAdmin

## ER図

```mermaid
erDiagram

    USERS ||--o{ BOOKS : creates
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ FAVORITES : has
    USERS ||--o{ REVIEW_LIKES : likes
    USERS ||--o{ READING_PLANS : manages

    BOOKS ||--o{ REVIEWS : receives
    BOOKS ||--o{ FAVORITES : bookmarked
    BOOKS ||--o{ READING_PLANS : planned

    REVIEWS ||--o{ REVIEW_LIKES : liked

    BOOKS }o--o{ GENRES : categorizes

    USERS {
        bigint id
        string name
        string email
    }

    BOOKS {
        bigint id
        bigint user_id
        string title
        string author
        string isbn
    }

    REVIEWS {
        bigint id
        bigint user_id
        bigint book_id
        int rating
    }

    FAVORITES {
        bigint id
        bigint user_id
        bigint book_id
    }

    REVIEW_LIKES {
        bigint id
        bigint user_id
        bigint review_id
    }

    GENRES {
        bigint id
        string name
    }

    READING_PLANS {
        bigint id
        bigint user_id
        bigint book_id
        date due_date
        enum status
    }
```

## 開発環境URL

http://localhost

## 動作環境

- Docker
- Docker Compose

※ Windowsの場合はWSL2の利用を推奨します。

## 環境構築手順

1. リポジトリをクローン

```bash
https://github.com/saito-yoshimi/bookshelf-app.git
```

2. **.envファイルの準備**
   `.env.example` をコピーして `.env` を作成します。

    ```bash
    cp .env.example .env
    ```

    `.env` ファイル内の以下のDB接続情報を確認・設定します。`.env.example` のデフォルト値はSail向けではないため、以下のように変更してください。

    ```ini
    DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=laravel
    DB_USERNAME=sail
    DB_PASSWORD=password

    ```
    書籍登録＞ISBN検索で使用
    `.env` ファイル内の以下のAPP_KEYを確認・設定します。有効なGoogle CloudのAPIキーを追加してください。

    ```ini
    GOOGLE_API_KEY=XXXXXXXXXXXXXXXXXXXXXXXXXXXX
    ```

3. **Composer依存パッケージのインストール**

    プロジェクトの初回セットアップ時は、`vendor` ディレクトリが存在しないため `sail` コマンドを使用できません。
    以下のDockerコマンドを実行して、コンテナ内で `composer install` を実行します。

    ```bash
    docker run --rm \
        -u "$(id -u):$(id -g)" \
        -v "$(pwd):/var/www/html" \
        -w /var/www/html \
        laravelsail/php82-composer:latest \
        composer install --ignore-platform-reqs
    ```

4. **Laravel Sailの起動**

    以下のコマンドでDockerコンテナを起動します。

    ```bash
    ./vendor/bin/sail up -d
    ```

    > **エイリアスの設定（推奨）**
    >
    > 毎回 `./vendor/bin/sail` と入力するのは手間なので、エイリアスを設定すると便利です。
    >
    > ```bash
    > alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'
    > ```

5. **アプリケーションキーの生成**

    ```bash
    sail artisan key:generate
    ```

6. **データベースのマイグレーションと初期データ投入**

    以下のコマンドでテーブルを作成し、ダミーデータを投入します。

    ```bash
    sail artisan migrate:fresh --seed
    ```

    このコマンドの入力後、下記のエラーが表示されることがあります。

    ```bash
       Illuminate\Database\QueryException
      SQLSTATE[HY000] [1044] Access denied for user 'sail'@'%' to database 'laravel' (Connection: mysql, SQL: select table_name as `name`,         (data_length + index_length) as `size`, table_comment as `comment`, engine as `engine`, table_collation as `collation` from information_schema.tables where table_schema = 'bookshelf-app' and table_type in ('BASE TABLE', 'SYSTEM VERSIONED') order by table_name)

      at vendor/laravel/framework/src/Illuminate/Database/Connection.php:829
        825▕                     $this->getName(), $query, $this->prepareBindings($bindings), $e
        826▕                 );
        827▕             }
        828▕
      ➜ 829▕             throw new QueryException(
        830▕                 $this->getName(), $query, $this->prepareBindings($bindings), $e
        831▕             );
        832▕         }
        833▕     }

      +43 vendor frames

      44  artisan:35
          Illuminate\Foundation\Console\Kernel::handle()
    ```

    このエラーはコンテナ内にデータが残っており、エラーが生じているケースなどがあります。
    その場合は、以下のコマンドを順に実行して各コンテナを再起動して下さい。

    ```Bash
    sail down -v
    sail up -d　//コマンド実行後にSQLコンテナが立ち上がるまで時間がかかります。30秒ほどお待ちください。
    sail artisan migrate:fresh --seed
    ```

7. **フロントエンドのビルド**

    ```bash
    sail npm install
    sail npm install alpinejs
    sail npm run dev
    sail artisan schedule:work
    ```

    `npm run dev` と`artisan schedule:work` は開発中は起動したままにしてください。

8. **アプリケーションへのアクセス**

ブラウザで以下にアクセスします。

- アプリ: http://localhost
- phpMyAdmin: http://localhost:8080

## テスト実行

PHPUnitによるテストを実装しています。

```bash
sail artisan test
```

カバレッジ付きで実行する場合:

```bash
sail artisan test --coverage
```

- Tests: 96
- Assertions: 168
- Coverage: 72.8%

## 機能一覧

・認証
・ユーザー登録
・ログイン
・ログアウト
・パスワードリセット
・書籍管理
・書籍登録
・書籍編集
・書籍削除
・書籍詳細表示
・レビュー
・レビュー投稿
・レビュー編集
・レビュー削除
・星評価（1～5）
・お気に入り
・お気に入り登録
・お気に入り解除
・いいね
・レビューいいね
・いいね解除
・検索
・キーワード検索
・ジャンル検索
・ソート
・複合条件検索
・Google Books API
・ISBN検索
・書籍情報自動取得
・読書計画
・読書計画作成
・期限管理
・自動状態遷移
・リマインダー通知
・ランキング
・平均評価ランキング
・人気書籍ランキング
・マイ読書レポート
・読書冊数
・平均評価
・月別読書数
・API
・公開API
・Sanctum認証

## APIエンドポイント一覧

Laravel Sanctumを利用したAPIです。一部エンドポイントは認証が必要です。
全エンドポイントは `/api/v1` プレフィックス配下に定義されています。

### エンドポイント

/api/v1/books
| HTTPメソッド | URI | 説明 |
|------------|------------|------------|
| GET | /api/v1/books | 書籍一覧取得 |
| GET | /api/v1/books/{book} | 書籍詳細取得 |
| POST | /api/v1/books | 書籍登録 |
| PUT | /api/v1/books/{book} | 書籍更新 |
| DELETE | /api/v1/books/{book} | 書籍削除 |

### 認証

書き込み系APIにはLaravel Sanctumによる認証が必要です。
AuthorizationヘッダにAPIトークンを指定します。
Authorization: Bearer {token}

- 認証が必要なエンドポイント:
  ・POST /api/v1/books
  ・PUT /api/v1/books/{book}
  ・DELETE /api/v1/books/{book}

### レスポンス例

```json
{
    "data": [
        {
            "id": 1,
            "title": "Laravel実践開発",
            "author": "山田太郎",
            "isbn": "9781234567890",
            "average_rating": 4.5
        }
    ]
}
```
