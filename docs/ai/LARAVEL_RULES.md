# LARAVEL RULES

## 基本設計

- migration直接編集より新規migrationを優先する
- route / controller / model / blade の関係を確認する
- validation を確認する
- fillable / casts / relation を確認する
- N+1問題を意識する
- middleware / auth を確認する
- Request validation を確認する
- storage / public path を確認する
- .env依存を確認する
- Vite / build構成を確認する

---

## Route / Controller

- routes/web.php に処理ロジックを書かない
- Route closure は原則禁止
- routes/web.php は Controller へのルーティング定義のみ記載する
- DB取得・集計・保存処理は Controller に書く
- fat route を避ける
- controller名・method名は責務を明確にする
- 単一責務を意識する

---

## Controller

- Controller に巨大ロジックを書きすぎない
- 複数箇所で使う処理は Service / Action / Query クラス化を検討する
- validation は FormRequest を優先する
- transaction が必要な場合は DB::transaction を使用する
- redirect / response を明確に分離する

---

## Model

- Model には relation / accessor / mutator / scope を中心に書く
- 複雑な業務ロジックをModelへ詰め込みすぎない
- eager loading を意識する
- $fillable または guarded を必ず確認する
- casts を適切に設定する
- 日付カラムは Carbon を前提に扱う

---

## Blade

- Blade にDB取得処理を書かない
- Blade に複雑な条件分岐を書きすぎない
- View は表示責務のみにする
- JS/CSS の責務分離を意識する
- inline script を増やしすぎない

---

## Migration / DB

- 既存migrationの直接編集は極力避ける
- 本番運用を想定し、新規migrationで変更する
- index / unique 制約を意識する
- nullable の影響を確認する
- foreign key 制約を確認する
- SQLite / MySQL 差異を意識する

---

## Auth / Middleware

- middleware の適用範囲を確認する
- auth / guest のリダイレクトループに注意する
- session key を統一する
- role / permission を明確化する
- admin / user の責務分離を意識する

---

## Storage / Upload

- storage/app/public と public/storage の関係を確認する
- storage:link 前提を確認する
- upload時のdisk設定を確認する
- public URL生成方法を統一する