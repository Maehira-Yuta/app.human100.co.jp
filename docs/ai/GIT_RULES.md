# Git Rules

## 基本方針

- main / master へ直接push禁止
- feature branch運用
- 小さいcommit単位を維持
- 関係ない変更を含めない

---

## branch命名

例：

- feature/chat-unread
- feature/admin-ui-fix
- fix/login-error
- hotfix/api-error
- chore/update-docs

---

## commitルール

- 1目的1commit
- 関係ない変更を含めない
- 大量format変更禁止
- commit前にdiff確認
- .env や秘密情報を含めない

---

## push前確認

- git status
- git diff
- debug code確認
- .env確認
- build file確認
- 不要ファイル確認

---

## AI禁止事項

AIは以下を勝手に行わない。

- force push
- history rewrite
- branch削除
- main merge
- tag削除
- remote変更

---

## PRルール

PRには以下を記載する。

- 概要
- 変更内容
- 変更ファイル
- 影響範囲
- 動作確認
- 注意事項
