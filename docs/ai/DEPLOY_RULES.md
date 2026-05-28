# Deploy Rules

## 基本方針

- 本番deployは承認制
- rollback可能状態を維持する
- deploy前に変更内容・影響範囲を確認する
- deploy対象ブランチを明確にする

---

## deploy前確認

- branch
- git status
- env差異
- migration有無
- cache影響
- build必要性
- rollback方法
- backup要否

---

## deploy後確認

- login
- main機能
- upload
- notification
- API
- 管理画面
- エラーログ
- ブラウザconsole

---

## 禁止事項

- env上書き
- migrate自動実行
- storage削除
- force deploy
- 未確認の本番反映
- secretのログ出力

---

## 推奨

deploy作業は scripts/deploy.sh などの固定スクリプトに寄せること。
AIに自由実行させるより、決まった手順を実行させる方が安全。
