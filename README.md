# AI_TEAM_CORE

AI開発チーム用の共通テンプレートです。

## 目的

新規案件・既存案件に共通のAI開発ルール、Git運用、deploy運用、Issue/PRテンプレートを導入する。

## 基本構成

- docs/ai: AI作業ルール
- docs/operations: deploy / rollback / backup / release flow
- templates: Issue / PR / Feature / Bug template
- .github/workflows: GitHub Actions template
- scripts: setup / deploy / rollback / backup script template
- .vscode: VSCode共通設定

## 導入手順

1. githubログイン
2. 「use this template」→ 「create a new repository」
3. Power shell → cd C:\Users\dell1\OneDrive\Desktop\Project
4. Power shell → git clone https://github.com/Maehira-Yuta/[リポジトリ名].git
5. Power shell → cd [リポジトリ名]
6. Power shell → code .
7. `templates/PROJECT_RULES_TEMPLATE.md` をもとに案件固有ルールを作成
8. AIに `docs/ai` と案件固有ルールを読ませる
9. feature branchで作業開始

## AIへの最初の指示例

```txt
docs/ai 配下の共通ルールを読んでください。
次に、このプロジェクトを解析し、PROJECT_RULES.md に入れるべき案件固有ルールを提案してください。
まだ実装は行わないでください。
```
