# THE BREW COLLECTIVE

THE BREW COLLECTIVE のコーポレートサイト兼オンライン注文向けの WordPress テーマです。
カフェ紹介、メニュー、ギフト、店舗情報、カート機能を含みます。

## 主な機能

- トップページでこだわり、おすすめ商品、ギフト、店舗案内を紹介
- 投稿とカスタムフィールドを利用したメニュー・商品一覧
- カテゴリー別の商品絞り込み
- ブラウザのローカルストレージを利用したカート機能
- ギフト専用カスタム投稿タイプ
- スマートフォン向けドロワーメニュー
- SCSS の自動コンパイル、ベンダープレフィックス付与、メディアクエリ統合

## ページ構成

| ページ | WordPress テンプレート |
| --- | --- |
| ホーム | `front-page.php` |
| メニュー | `page-menu.php` |
| ギフト | `page-gift_page.php` |
| オンライン注文 | `page-order.php` |
| 店舗情報 | `page-store-information.php` |
| 共通ヘッダー・フッター | `header.php` / `footer.php` |

WordPress の固定ページは、テンプレート名と対応するスラッグを次のように設定してください。

- `menu`
- `gift_page`
- `store-information`
- `order`

## 必要な環境

- WordPress
- PHP
- Node.js
- npm
- Advanced Custom Fields（ACF）

商品・ギフト情報は ACF のカスタムフィールドを利用します。最低限必要なフィールドは次のとおりです。

| フィールド名 | 用途 |
| --- | --- |
| `popular_title_sub` | 商品の説明 |
| `popular_money` | 商品価格 |
| `product_type` | 商品カテゴリー |
| `product_genre` | 商品ジャンル |

ギフト投稿にはカスタム投稿タイプ `gift` とタクソノミー `gift_category` が登録されます。

## セットアップ

### 1. テーマとして配置

テーマフォルダごと WordPress のテーマディレクトリへ配置し、管理画面の「外観」→「テーマ」で有効化します。

```text
wp-content/themes/the-brew-collective/
```

### 2. 固定ページを作成

上記のスラッグで固定ページを作成します。ページテンプレートはテンプレート名を表すファイル名に対応します。

### 3. 商品を登録

投稿に商品名、アイキャッチ画像、カテゴリー、ACF フィールドを設定します。

- おすすめ商品: `featured` カテゴリーに分類
- 人気商品: `popular-items` カテゴリーに分類

### 4. フロントエンド開発環境を準備

テーマのルートディレクトリで依存パッケージをインストールします。

```bash
npm install
```

SCSS を監視して CSS を生成します。

```bash
npx gulp
```

変更後の生成先は `public/assets/css/style.css` です。WordPress テーマ側ではこのファイルを読み込みます。

## ディレクトリ構成

```text
.
├── functions.php                     # テーマ機能、スクリプト、カスタム投稿タイプ
├── header.php                        # 共通ヘッダー
├── footer.php                        # 共通フッター
├── front-page.php                    # トップページ
├── page-menu.php                     # メニューページ
├── page-gift_page.php                # ギフトページ
├── page-order.php                    # オンライン注文ページ
├── page-store-information.php        # 店舗情報ページ
├── gulpfile.js                       # SCSS コンパイル設定
├── package.json                      # npm 依存パッケージ
├── js/
│   ├── script.js                     # 共通・UI処理
│   ├── cart.js                       # カート処理
│   └── order.js                      # 注文ページ処理
├── src/assets/sass/
│   ├── style.scss                    # SCSS エントリーポイント
│   ├── foundation/                   # リセット、変数、mixin
│   ├── layout/                       # ヘッダー、フッター、レイアウト
│   └── object/                       # コンポーネント・プロジェクト・ユーティリティ
├── public/assets/css/style.css       # コンパイル済み CSS
└── img/                              # テーマ画像
```

## 開発時の注意

- 直接編集するスタイルは `src/assets/sass/` 配下の SCSS に行い、`npx gulp` で生成します。
- JavaScript は `js/` 配下に配置されています。
- `functions.php` の `wp_enqueue_style()` は `public/assets/css/style.css` を読み込みます。
- カート内容はブラウザのローカルストレージに保存されます。
- 商品データの表示には WordPress 投稿、カテゴリー、ACF フィールドが必要です。

## ライセンス

このリポジトリにはライセンス情報が明示されていません。公開・再配布する場合は、プロジェクトオーナー([rinku214](https://github.com/rinku214))へライセンスを確認してください。