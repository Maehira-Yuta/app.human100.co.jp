# Rollback Operation

## 目的

deploy後に問題が起きた場合、安全に前状態へ戻す。

## 事前確認

- 直前のcommit hash
- tag
- backup
- DB変更有無
- build artifact有無

## 注意

DB migrationを伴う変更はrollback手順を必ず事前に決めること。
