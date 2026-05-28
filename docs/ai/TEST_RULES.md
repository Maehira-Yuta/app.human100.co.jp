# Test Rules

## 基本方針

- 実装後は可能な範囲で確認する
- テストできない場合は理由を明記する
- 本番反映前に最低限の手動確認を行う

---

## 実装後確認

- syntax error確認
- route確認
- frontend表示確認
- console error確認
- API response確認
- DB保存確認

---

## backend確認

- validation確認
- response確認
- DB保存確認
- 権限確認
- 例外時の挙動確認

---

## frontend確認

- PC/SP確認
- button click確認
- modal確認
- form送信確認
- realtime確認
- upload確認

---

## 禁止事項

- test未実行で本番deployしない
- 確認していないことを確認済みと書かない
