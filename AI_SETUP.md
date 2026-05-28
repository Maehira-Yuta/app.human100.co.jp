# AI Setup

## 使用ツール

- VSCode
- Cline / Roo Code
- GPT / Claude
- GitHub Actions
- Docker

## 基本フロー

1. 解析
2. 方針提示
3. 実装
4. test
5. commit
6. PR
7. staging deploy
8. production deploy承認

## 基本ルール

- docs/ai を読むこと
- project rules を優先すること
- 最小変更を優先すること
- 不明点は確認すること
- 危険操作は勝手に実行しないこと

## Clineへの初回指示例

```txt
docs/ai 配下の共通AIルールを読んでください。
その後、このプロジェクト全体を解析し、案件固有の注意点を PROJECT_RULES.md 形式で提案してください。

まだ実装・修正・git操作・deployは行わないでください。
```
