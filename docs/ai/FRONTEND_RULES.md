# FRONTEND RULES

## 基本方針

- 既存UIを維持する
- 既存class名を維持する
- JavaScript依存のDOM ID/classを確認する
- 不要なframework追加をしない
- PC/SP両方の影響を確認する
- 既存デザインの余白・色・フォント感を尊重する
- 「綺麗に作り直す」より既存運用を優先する
- UI変更時は既存画面との統一感を維持する
- デザイン変更は必要最小限にする

---

## JavaScript

- inline JS を不用意に分離しない
- jQuery依存を確認する
- duplicate render を防ぐ
- Ajax response format を確認する
- event listener の重複登録に注意する
- console.log / alert は勝手に削除しない
- setInterval / setTimeout の多重起動を避ける
- DOM生成タイミングを確認する
- Ajax後の再描画影響を確認する
- 非同期処理の競合を確認する
- scroll / modal / tab切替影響を確認する
- websocket / polling / realtime処理を確認する
- JS依存class変更時は影響範囲を説明する
- hover / click / touch イベント差異を確認する

---

## jQuery

- jQuery version依存を確認する
- plugin依存を確認する
- jQueryとvanilla JS混在影響を確認する
- $(document).ready の重複を避ける
- dynamic DOMへのイベント委譲を確認する
- .on() / .off() の影響を確認する

---

## CSS / SCSS

- 既存命名規則を維持する
- global style 影響を確認する
- レスポンシブ影響を確認する
- z-index / modal / fixed要素の影響を確認する
- overflow / height / scroll影響を確認する
- 共通classを不用意に変更しない
- utility class乱立を避ける
- margin / padding 崩れを確認する
- position absolute/fixed の影響を確認する
- animation / transition の既存挙動を壊さない
- font-size / line-height の影響を確認する

---

## UI変更時

- 主要画面の表示崩れを確認する
- hover / active / disabled 状態を確認する
- form validation 表示を確認する
- 既存アニメーションやスクロール挙動を壊さない
- loading状態を確認する
- empty state を確認する
- table崩れを確認する
- modal開閉を確認する
- SP時のタップ領域を確認する
- fixed header/footer影響を確認する
- 一覧→詳細→戻る導線を確認する

---

## Blade / Template

- Blade に複雑ロジックを書きすぎない
- Blade にDB取得処理を書かない
- Viewは表示責務を優先する
- include / component の依存関係を確認する
- section / stack の構成を確認する
- layout崩れを確認する

---

## Build / Asset

- Vite構成を確認する
- build済み assets の存在を確認する
- npm run build / dev の違いを理解する
- cache影響を確認する
- manifest.json の存在を確認する
- asset path を確認する
- production build と dev build の差異を確認する

---

## AdminLTE

- AdminLTE系UIでは既存デザインを崩しすぎない
- sidebar / navbar / card構造を維持する
- AdminLTE component class を不用意に変更しない
- dark mode / theme影響を確認する
- plugin依存を確認する

---

## SPA / Realtime

- SPA的挙動時は状態保持を確認する
- scroll position を維持する
- websocket / echo / pusher のイベント重複を防ぐ
- append時の二重描画を防ぐ
- optimistic update影響を確認する

---

## デバッグ

- console error を確認する
- network error を確認する
- JSエラーを隠蔽しない
- 「表示されない」場合はCSS/JS両面を確認する
- 再現手順を確認する
- ブラウザ差異を確認する

---

## AI実装ルール

- 既存DOM構造を理解してから変更する
- 勝手にUIライブラリを追加しない
- class rename を不用意に行わない
- 既存JS依存を壊さない
- 大規模UI変更前に設計を提示する
- スクリーンショットなしで大規模UI変更を行わない
- 小分け修正を優先する
- フロント修正時は影響範囲を説明する