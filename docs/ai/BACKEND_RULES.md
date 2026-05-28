# Backend Rules

## 基本方針

- 既存API仕様を維持する
- 既存DB構造を尊重する
- migration編集より新規migrationを優先する
- validation を確認する
- model の fillable / casts / relations を確認する
- 認証・権限・scope を確認する

---

## DB変更時

- index影響確認
- nullable影響確認
- default値確認
- 既存データ影響確認
- 本番データ移行の要否確認
- rollback方法確認

---

## API変更時

- request format確認
- response format確認
- status code確認
- frontend影響確認
- 外部連携影響確認
- 既存クライアント互換性確認

---

## Performance

- N+1確認
- loop内query確認
- cache影響確認
- pagination要否確認
- 大量データ処理時のメモリ使用量確認
