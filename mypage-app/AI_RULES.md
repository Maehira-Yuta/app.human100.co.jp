# AI開発ルール

## プロジェクト概要

このプロジェクトは Laravel 12 / PHP 8.2 を使用した業務システムです。

以下の機能を含みます。

- ユーザー画面
- 管理画面
- FastAPI連携認証
- リアルタイムチャット
- ファイル添付
- Broadcasting
- Web Push通知
- PWA対応

---

# システム構成上の重要事項

## 認証について

Laravel標準Authのみを前提にしないこと。

### ユーザー側セッション

以下のセッションキーを利用しています。

- auth.logged_in
- auth.userid
- auth.staff
- auth.staff.事業所コード

### 管理者側セッション

以下のセッションキーを利用しています。

- admin.logged_in
- admin.user_code
- admin.email
- admin.office_code
- admin.admin_user
- admin.token

### Middleware

`bootstrap/app.php` に以下のmiddleware aliasが登録されています。

- external.auth
- admin.auth
- internal.only

認証仕様変更は必ず事前確認を行うこと。

---

# ルーティング

## Web Routes

- routes/web.php

## API Routes

- routes/api.php

APIは `/vps/api` prefix でマウントされている。

## Broadcast Channels

- routes/channels.php

## 管理画面

- /admin

## メッセージ関連

- /message
- /message/send

ルーティング変更時は認証・Broadcasting影響を確認すること。

---

# メッセージ機能

## 関連ファイル

- app/Http/Controllers/MessageController.php
- app/Http/Controllers/Admin/MessageController.php
- app/Events/MessageSent.php
- app/Models/Message.php
- app/Models/MessageRoom.php
- app/Models/PushSubscription.php
- resources/views/message/index.blade.php
- resources/views/admin/message/index.blade.php
- resources/js/admin.js
- resources/js/bootstrap.js
- routes/channels.php

## MessageRoom識別ルール

message_room は以下の組み合わせで識別される。

- user_id
- office_code

`user_id` 単独で一意と決めつけないこと。

## メッセージカテゴリ

- contact
- notification

## sender_type

- user
- admin

## Broadcast設定

### Channel

- chat.room.{roomId}

### Event

- .message.sent

`MessageSent` は `ShouldBroadcastNow` を利用しており即時配信される。

Broadcast関連変更時は十分確認すること。

---

# 管理者チャット

## 重要事項

管理者チャットは以下に強く依存している。

- resources/views/admin/message/index.blade.php
- resources/js/admin.js

以下のDOM ID/classを不用意に変更しないこと。

- #admin-message-page
- #office
- #gender
- #staff-list
- #chat-message
- #new-message-indicator
- #chat-send-form
- #chat-body
- #chat-file
- #attached-file-area
- #file-drop-mask
- #file-select-btn
- #chat-file-modal

変更する場合は必ず admin.js 側も確認すること。

---

# ユーザーチャット

## View

- resources/views/message/index.blade.php

## 重要事項

このBladeには大量のinline JavaScriptが含まれている。

チャット挙動変更時は：

- Blade
- resources/js

両方確認すること。

## 現状仕様

### ユーザー側

- テキスト送信のみ

### 管理者側

- テキスト送信
- ファイル添付送信

### ユーザー表示

- 管理者添付ファイル表示対応済み

---

# ファイル添付

## 保存処理

```php
$file->store('chat_files', 'public');
```

## 公開URL

公開URLは以下前提。

```text
/storage/chat_files/...
```

## 重要事項

添付ファイル表示確認時は以下を確認すること。

```bash
php artisan storage:link
```

storage/public や symbolic link を不用意に変更しないこと。

---

# フロントエンドルール

## Vite

設定ファイル：

- vite.config.js

## Vite入力

- resources/css/app.css
- resources/css/scss/pc.scss
- resources/css/scss/sp.scss
- resources/css/scss/admin.scss
- resources/js/app.js
- resources/js/admin.js

## 重要事項

- app.js は bootstrap.js を import している
- bootstrap.js は Laravel Echo / Pusher 初期化を行う
- admin.js は管理チャットUI制御
- admin.scss は管理画面style
- ユーザーstyleは pc.scss / sp.scss が中心

## package.json

frontend build変更前に package.json の存在と場所を確認すること。

存在確認前に npm command を実行しないこと。

## フロント実装ルール

- 既存jQuery実装を維持すること
- Blade構成を維持すること
- React/Vueを勝手に導入しないこと
- inline script を不用意に分離しないこと
- 既存UIを崩さないこと
- 既存class名を不用意に変更しないこと

---

# Broadcasting / Pusher

## 関連ファイル

- config/broadcasting.php
- resources/js/bootstrap.js
- routes/channels.php

## 注意事項

bootstrap.js では Pusher cluster が `ap3` 固定。

Broadcast設定変更前には：

- .env
- 本番設定
- Pusher設定

を必ず確認すること。

---

# Push通知

## 関連ファイル

- app/Http/Controllers/MessageController.php
- app/Http/Controllers/Admin/MessageController.php
- app/Models/PushSubscription.php
- database/migrations/2026_05_19_145120_create_push_subscriptions_table.php
- public/sw.js
- public/manifest.json
- config/webpush.php

## Push通知依存要素

- Browser Push API
- Service Worker
- VAPID keys
- HTTPS/PWA
- push_subscriptions table

Push通知関連変更時は：

- Service Worker
- VAPID設定
- HTTPS
- Browser対応

を確認すること。

---

# External API / FastAPI

一部認証・テスト機能は外部/FastAPI連携に依存している。

## 注意ファイル

- config/services.php
- .env

## 注意事項

以下を不用意に変更しないこと。

- SSL verification
- SSH tunnel前提
- 外部API URL
- /test-auth

外部API連携は要件確認なしで削除・改修しないこと。

---

# Database

## 使用DB

現在 SQLite の可能性あり。

- database/database.sqlite

## Message関連テーブル

- message_rooms
- messages
- push_subscriptions

## DB変更ルール

- migration自動実行禁止
- 既存データ影響確認
- index影響確認
- old migration編集より新規migrationを優先
- 本番DB変更は必ず確認

---

# Git / 開発運用ルール

## ブランチ運用

main ブランチへ直接push禁止。

featureブランチを利用すること。

例：

- feature/unread-badge
- feature/chat-ui-fix

## 作業前

必ず以下を行うこと。

- 実装方針説明
- 変更予定ファイル一覧
- 影響範囲説明

## 作業後

必ず以下を行うこと。

- 変更ファイル一覧
- 変更理由
- 想定副作用
- 手動確認項目

---

# AIコーディングルール

## 実装前

以下を確認してから実装すること。

- route
- controller
- Blade
- JS
- model

対象が：

- user側
- admin側

どちらかを必ず確認すること。

## 重要ルール

- session key規約を維持すること
- JS依存DOM ID/classを不用意に変更しないこと
- Laravel標準Auth前提で実装しないこと
- message_room を user_id 単独で扱わないこと
- chat変更時は broadcasting / Ajax / duplicate render を確認すること
- file変更時は storage / public URL / fillable / preview logic を確認すること
- Push変更時は Service Worker / VAPID / browser requirement を確認すること
- debug用 alert / console.log / Log::info は勝手に削除しないこと

## 禁止事項

以下を勝手に実行しないこと。

- git push
- main merge
- deploy
- migrate
- DB削除
- 認証仕様変更
- broadcasting仕様変更
- 大規模リファクタ

## 基本方針

- 最小変更を優先すること
- 既存構成を尊重すること
- 推測で実装しないこと
- 不明点は確認すること
- 「綺麗な設計」より既存運用を優先すること
- 既存業務を壊さないことを最優先とすること

---

# 推奨確認コマンド

必要時のみ使用すること。

```bash
php artisan route:list
php artisan migrate:status
php artisan test
npm run build
```

package.json 未確認状態で npm command を実行しないこと。

---

# 今後優先確認事項

- package.json が存在しない理由
- message_rooms の unique index状態
- routes/web.php.good0306 と routes/web.php の差分
- public/sw.js のPush通知処理
- config/services.php / .env の外部API設定
- pc.scss / sp.scss のメッセージUI
- InternalOnly middleware
- ApiBridgeController 実装
```