# Deploy Operation

## 目的

安全にdeployするための共通手順。

## 基本フロー

1. 対象ブランチ確認
2. 変更内容確認
3. backup要否確認
4. build / test
5. deploy
6. 動作確認
7. 問題があればrollback

## 確認項目

- [ ] branch確認
- [ ] git status確認
- [ ] migration有無確認
- [ ] env変更有無確認
- [ ] build必要性確認
- [ ] rollback方法確認
