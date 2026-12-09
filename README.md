# Fit Match（フィットマッチ）

パーソナルトレーナーと利用者を繋ぐ、オンラインセッション予約・マッチングプラットフォームです。  
ロール（一般会員・トレーナー・管理者）に応じた権限管理、排他制御を用いた重複予約防止、予約確定・会員登録時の自動メール通知機能を備えています。

---

## 主な機能

### 1. 認証・ロール別アカウント管理

- **ロール選択付き会員登録**: 登録時に「一般会員」または「トレーナー」を選択可能。トレーナー登録時は、完了後にプロフィール作成画面へ自動で誘導します。
- **ウェルカムメール自動送信**: 会員登録完了時に、会員種別に応じた案内と次のアクションリンクを含むHTMLメールを自動送信します。

### 2. トレーナー検索・プロフィール管理

- **複合検索機能**: エリア名およびキーワード（トレーナー名・活動エリア・紹介文）による部分一致検索（LIKEワイルドカードのエスケープ処理済み）。
- **プロフィール CRUD**: トレーナー本人のみが自身のプロフィール（画像アップロード・料金・セッション時間・活動エリア・自己紹介）を作成・編集・削除可能。
- **画像ライフサイクル管理**: プロフィール画像の更新・アカウント削除時に、ストレージ上の不要な旧画像ファイルを自動削除します。

### 3. セッション予約・重複防止・キャンセル機能

- **空き状況の可視化**: 予約画面にて該当トレーナーの確定済み予約時間帯を一覧表示し、15分刻みで希望日時を選択可能。
- **重複予約の排他制御**: 予約確定処理にトランザクションと悲観的ロック（`DB::transaction` + `lockForUpdate()`）を導入し、同時アクセスによるダブルブッキングを防止しています。
- **履歴整合性の保持**: 予約確定時点の終了時刻（`end_at`）をスナップショット保存することで、後日トレーナーがコース所要時間を変更しても過去の予約履歴に影響しない設計にしています。
- **予約管理・キャンセル**: 一般会員は自身の予約履歴、トレーナーは自身宛ての予約および自身が申し込んだ予約を一元管理でき、未来の確定済み予約のみキャンセルが可能です。
- **予約通知メール**: 予約確定時に「予約者向け確認メール」と「担当トレーナー向け新規予約通知メール」を自動送信します（送信障害時も予約処理がロールバックされないよう例外処理を実装）。

---

## 技術スタック

| カテゴリ        | 技術・バージョン                                 |
| :-------------- | :----------------------------------------------- |
| **Backend**     | PHP 8.3+ / Laravel 13                            |
| **Frontend**    | Blade / Tailwind CSS / Alpine.js / Vite          |
| **Database**    | PostgreSQL 18（テスト環境：SQLite / PostgreSQL） |
| **Infra / Dev** | Docker (Laravel Sail) / Mailpit                  |
| **Test**        | PHPUnit 12（Feature テスト）                     |

---

## 設計・実装上のこだわり

1. **Policy による厳格な認可制御**
    - `TrainerPolicy` / `ReservationPolicy` を実装し、「1トレーナーにつき1プロフィールまで」「自分自身のプロフィールへの予約禁止」「予約本人・担当トレーナー・管理者以外の閲覧およびキャンセル禁止」をサーバーサイドで担保しています。
2. **DB制約とアプリケーション層の二重防御**
    - アプリケーション側のバリデーションと PHP Enum（`UserRole`, `ReservationStatus`）による型安全な状態管理に加え、DB側でも外部キー制約・`trainers.user_id` の UNIQUE 制約・検索および重複判定用の複合インデックスを設定しています。
3. **自動テストによる品質担保**
    - 認証フロー、ロール別認可（403検証）、重複予約の境界値テスト（連続枠・キャンセル済み枠の再予約）、メール送信モック（`Mail::fake()`）を含む Feature テストを実装しています。

---

## 環境構築手順（ローカル開発）

### 1. リポジトリのクローン

```bash
git clone https://github.com/katsuracode/fit-match.git
cd fit-match
```

### 2. 環境変数ファイルの準備

```bash
cp .env.example .env
```

Laravel Sail（PostgreSQL）を使用する場合は、`.env` のデータベースおよびメール設定を以下のように変更してください。

```env
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=fit_match
DB_USERNAME=sail
DB_PASSWORD=password

MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
```

### 3. コンテナ起動・パッケージインストール

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php85-composer:latest \
    composer install --ignore-platform-reqs

./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```

### 4. マイグレーション・初期データ投入・フロントエンドビルド

```bash
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

### 5. 動作確認用アカウント

シーダー実行後、以下のテストアカウントですぐにログインして動作確認ができます（パスワードはすべて `password` です）。

| ロール         | 氏名            | メールアドレス    | パスワード |
| :------------- | :-------------- | :---------------- | :--------- |
| **管理者**     | 管理者 太郎     | `admin@test.com`  | `password` |
| **トレーナー** | トレーナー 健太 | `kenta@test.com`  | `password` |
| **一般会員**   | 会員 花子       | `hanako@test.com` | `password` |

- アプリケーション URL: `http://localhost`
- メール確認画面（Mailpit）: `http://localhost:8025`

---

## テストの実行

```bash
./vendor/bin/sail artisan test
```
