# Security Rules

## 基本方針

- 認証仕様を不用意に変更しない
- .envをcommitしない
- tokenを出力しない
- secretをハードコードしない
- 個人情報を不用意にlog出力しない

---

## upload

- file validation確認
- mime type確認
- file size確認
- path traversal確認
- public/private保存先確認

---

## API

- auth確認
- csrf確認
- rate limit確認
- CORS確認
- error responseにsecretを含めない

---

## logging

- 個人情報を不用意にlog出力しない
- token/passwordをlog出力しない
- debug logは本番前に扱いを確認する
