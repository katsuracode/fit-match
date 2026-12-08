# Fit Match（フィットマッチ）

パーソナルトレーナーと利用者をマッチングし、セッションの検索から予約・キャンセルまでを一貫して行える Web アプリケーションです。  
**「一般会員」「トレーナー」「管理者」の3つのロールによる権限制御**と、**データの整合性を担保した予約管理（ダブルブッキング防止）**を意識して設計・実装しました。

---

## 主な機能

### 共通・ゲスト機能

- **トレーナー一覧・検索機能:** エリアやキーワードによる絞り込み検索、ページネーション表示
- **トレーナー詳細閲覧:** 料金、セッション時間、活動エリア、自己紹介メッセージの確認
- **新規会員登録・ログイン:** 登録時に「一般会員」または「トレーナー」を選択可能（トレーナー登録時はプロフィール作成画面へ自動誘導）

### 一般会員（`user`）機能

- **セッション予約:** 希望日と15分刻みの時間を選択して予約（既存の予約済み時間帯を画面上に事前案内）
- **予約履歴の確認・キャンセル:** 自分が予約した一覧・詳細の閲覧、未来日時の確定済み予約のキャンセル

### トレーナー（`trainer`）機能

- **プロフィール掲載・編集・削除:** 1アカウントにつき1件のトレーナープロフィールを作成・更新可能
- **予約管理:** 自分宛てに入った予約一覧・詳細の確認、および予約のキャンセル対応（自分自身のプロフィールへの予約は制限）

### 管理者（`admin`）機能

- **全データの管理:** すべてのトレーナー情報の作成・編集・削除、およびシステム全体の予約一覧・詳細の確認とキャンセル操作

---

## 使用技術

| カテゴリ           | 技術スタック                     |
| :----------------- | :------------------------------- |
| **バックエンド**   | PHP 8.x / Laravel 12             |
| **認証**           | Laravel Breeze                   |
| **フロントエンド** | Blade / Tailwind CSS / Alpine.js |
| **データベース**   | PostgreSQL                       |
| **開発環境**       | Docker (Laravel Sail) / Vite     |

---

## ER図

```mermaid
erDiagram
    users ||--o| trainers : "1対1（trainerロールのみ）"
    users ||--o{ reservations : "予約する"
    trainers ||--o{ reservations : "予約を受ける"

    users {
        bigint id PK
        string name "ユーザー名"
        string email UK "メールアドレス"
        string role "権限 (user / trainer / admin)"
        string password "パスワード"
        timestamp email_verified_at
        timestamps created_at_updated_at
    }

    trainers {
        bigint id PK
        bigint user_id FK "ユーザーID"
        string name "トレーナー名"
        string profile_image "プロフィール画像"
        string area "活動エリア"
        integer price "セッション料金"
        integer duration "セッション時間（分）"
        text message "自己紹介メッセージ"
        timestamps created_at_updated_at
    }

    reservations {
        bigint id PK
        bigint trainer_id FK "トレーナーID"
        bigint user_id FK "予約者ユーザーID"
        timestamp reserved_at "予約開始日時"
        string name "予約者名"
        string email "予約者メールアドレス"
        text note "要望・連絡事項"
        string status "ステータス (confirmed / cancelled)"
        timestamps created_at_updated_at
    }
```
