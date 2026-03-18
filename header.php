<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex" />

    <title>THE BREW COLLECTIVE</title>

    <?php wp_head() ?>
</head>

<body>

    <header class="l-header">
        <div class="l-header__inner">

            <a href="<?php echo home_url(); ?>" class="l-header__logo">THE BREW<br class="br-pc"> COLLECTIVE</a>

            <nav class="l-header__nav">
                <ul class="l-header__nav-list">
                    <li class="l-header__nav-item <?php if (is_front_page()) echo 'is-active'; ?>">
                        <a href="<?php echo home_url(); ?>">ホーム</a>
                    </li>
                    <li class="l-header__nav-item <?php if (is_page('menu')) echo 'is-active'; ?>">
                        <a href="<?php echo home_url('menu'); ?>">メニュー</a>
                    </li>
                    <li class="l-header__nav-item <?php if (is_page('gift_page')) echo 'is-active'; ?>">
                        <a href="<?php echo home_url('gift_page'); ?>">ギフト</a>
                    </li>
                    <li class="l-header__nav-item <?php if (is_page('store-information')) echo 'is-active'; ?>">
                        <a href="<?php echo home_url('store-information'); ?>">店舗情報</a>
                    </li>
                    <li class="l-header__nav-item l-header__nav-item--cta <?php if (is_page('order')) echo 'is-active'; ?>">
                        <a href="<?php echo home_url('order'); ?>">オンライン注文</a>
                    </li>
                </ul>

                <button class="l-header__cart js-cart-order-button" aria-label="今すぐ注文する">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1_232)">
                            <path d="M5.33121 14.661C5.69925 14.661 5.99762 14.3627 5.99762 13.9946C5.99762 13.6266 5.69925 13.3282 5.33121 13.3282C4.96316 13.3282 4.66479 13.6266 4.66479 13.9946C4.66479 14.3627 4.96316 14.661 5.33121 14.661Z" stroke="#1A0F0A" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12.6618 14.661C13.0298 14.661 13.3282 14.3627 13.3282 13.9946C13.3282 13.6266 13.0298 13.3282 12.6618 13.3282C12.2937 13.3282 11.9954 13.6266 11.9954 13.9946C11.9954 14.3627 12.2937 14.661 12.6618 14.661Z" stroke="#1A0F0A" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M1.36621 1.36615H2.69903L4.47168 9.64297C4.53671 9.94609 4.70537 10.2171 4.94864 10.4092C5.19191 10.6014 5.49456 10.7028 5.80451 10.6959H12.322C12.6253 10.6954 12.9194 10.5915 13.1557 10.4012C13.392 10.211 13.5563 9.94587 13.6215 9.64963L14.7211 4.6982H3.41209" stroke="#1A0F0A" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                            <clipPath id="clip0_1_232">
                                <rect width="15.9939" height="15.9939" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>今すぐ注文
                    <span class="l-header__cart-number js-cart-badge">0</span>
                </button>

            </nav>

            <button class="l-header__lines" id="js-l-header__lines" aria-label="ドロワーを開く">
                <span class="l-header__line"></span>
                <span class="l-header__line"></span>
                <span class="l-header__line"></span>
                <span class="l-header__lines-number js-cart-badge">0</span>
            </button>

        </div>
    </header>

    <nav class="l-header__nav-drawer" id="js-l-header__nav-drawer">
        <div class="l-header__nav-drawer--head">
            <div class="l-header__nav-drawer--title">Menu</div>

            <button class="l-header__close-btn" id="js-l-header__close" aria-label="ドロワーを閉じる">
                <span></span>
                <span></span>
            </button>

        </div>
        <ul class="l-header__nav-drawer--list">
            <li>
                <a class="l-header__nav-item <?php if (is_front_page()) echo 'is-active'; ?>" href="<?php echo home_url(); ?>">ホーム</a>
            </li>
            <li>
                <a class="l-header__nav-item <?php if (is_page('menu')) echo 'is-active'; ?>" href="<?php echo home_url('menu'); ?>">メニュー</a>
            </li>
            <li>
                <a class="l-header__nav-item <?php if (is_page('gift_page')) echo 'is-active'; ?>" href="<?php echo home_url('gift_page'); ?>">ギフト</a>
            </li>
            <li>
                <a class="l-header__nav-item <?php if (is_page('store-information')) echo 'is-active'; ?>" href="<?php echo home_url('store-information'); ?>">店舗情報</a>
            </li>
            <li>
                <a class="l-header__nav-item l-header__nav-item--cta <?php if (is_page('order')) echo 'is-active'; ?>" href="<?php echo home_url('order'); ?>">オンライン注文</a>
            </li>

            <button class="l-header__cart--sp js-cart-order-button" aria-label="今すぐ注文する">
                <div class="l-header__cart--sp-div">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1_232)">
                            <path d="M5.33121 14.661C5.69925 14.661 5.99762 14.3627 5.99762 13.9946C5.99762 13.6266 5.69925 13.3282 5.33121 13.3282C4.96316 13.3282 4.66479 13.6266 4.66479 13.9946C4.66479 14.3627 4.96316 14.661 5.33121 14.661Z" stroke="#1A0F0A" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12.6618 14.661C13.0298 14.661 13.3282 14.3627 13.3282 13.9946C13.3282 13.6266 13.0298 13.3282 12.6618 13.3282C12.2937 13.3282 11.9954 13.6266 11.9954 13.9946C11.9954 14.3627 12.2937 14.661 12.6618 14.661Z" stroke="#1A0F0A" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M1.36621 1.36615H2.69903L4.47168 9.64297C4.53671 9.94609 4.70537 10.2171 4.94864 10.4092C5.19191 10.6014 5.49456 10.7028 5.80451 10.6959H12.322C12.6253 10.6954 12.9194 10.5915 13.1557 10.4012C13.392 10.211 13.5563 9.94587 13.6215 9.64963L14.7211 4.6982H3.41209" stroke="#1A0F0A" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                            <clipPath id="clip0_1_232">
                                <rect width="15.9939" height="16" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>今すぐ注文
                </div>
            </button>

        </ul>
    </nav>

    <!-- 購入アイコン -->
    <div class="c-floating-cart js-cart-floating">
        <button class="c-floating-cart__btn" aria-label="カートの中身を見る">
            <svg width="28" height="28" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_1_232)">
                    <path d="M5.33121 14.661C5.69925 14.661 5.99762 14.3627 5.99762 13.9946C5.99762 13.6266 5.69925 13.3282 5.33121 13.3282C4.96316 13.3282 4.66479 13.6266 4.66479 13.9946C4.66479 14.3627 4.96316 14.661 5.33121 14.661Z" stroke="#F5F5DC" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12.6618 14.661C13.0298 14.661 13.3282 14.3627 13.3282 13.9946C13.3282 13.6266 13.0298 13.3282 12.6618 13.3282C12.2937 13.3282 11.9954 13.6266 11.9954 13.9946C11.9954 14.3627 12.2937 14.661 12.6618 14.661Z" stroke="#F5F5DC" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M1.36621 1.36615H2.69903L4.47168 9.64297C4.53671 9.94609 4.70537 10.2171 4.94864 10.4092C5.19191 10.6014 5.49456 10.7028 5.80451 10.6959H12.322C12.6253 10.6954 12.9194 10.5915 13.1557 10.4012C13.392 10.211 13.5563 9.94587 13.6215 9.64963L14.7211 4.6982H3.41209" stroke="#F5F5DC" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_1_232">
                        <rect width="15.9939" height="15.9939" fill="white" />
                    </clipPath>
                </defs>
            </svg>

            <span class="c-floating-cart__count js-cart-badge">0</span>
        </button>
    </div>

    <!-- 購入カート内 -->
    <div class="p-order-modal js-cart-modal">
        <div class="p-order-modal__inner">

            <!-- header -->
            <div class="p-order-modal__head">

                <div class="p-order-modal__head--title">
                    <div class="p-order-modal__head-cart">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_1_232)">
                                <path d="M5.33121 14.661C5.69925 14.661 5.99762 14.3627 5.99762 13.9946C5.99762 13.6266 5.69925 13.3282 5.33121 13.3282C4.96316 13.3282 4.66479 13.6266 4.66479 13.9946C4.66479 14.3627 4.96316 14.661 5.33121 14.661Z" stroke="#F5F5DC" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.6618 14.661C13.0298 14.661 13.3282 14.3627 13.3282 13.9946C13.3282 13.6266 13.0298 13.3282 12.6618 13.3282C12.2937 13.3282 11.9954 13.6266 11.9954 13.9946C11.9954 14.3627 12.2937 14.661 12.6618 14.661Z" stroke="#F5F5DC" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M1.36621 1.36615H2.69903L4.47168 9.64297C4.53671 9.94609 4.70537 10.2171 4.94864 10.4092C5.19191 10.6014 5.49456 10.7028 5.80451 10.6959H12.322C12.6253 10.6954 12.9194 10.5915 13.1557 10.4012C13.392 10.211 13.5563 9.94587 13.6215 9.64963L14.7211 4.6982H3.41209" stroke="#F5F5DC" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_1_232">
                                    <rect width="15.9939" height="15.9939" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>

                    <div class="p-order-modal__head-title">
                        <div class="p-order-modal__head-title-main">ご注文内容</div>

                        <!-- 商品数 -->
                        <div class="p-order-modal__head-title-sub js-cart-count">
                            0点の商品
                        </div>
                    </div>
                </div>

                <!-- 閉じる -->
                <button class="p-order-modal__x js-close-cart" aria-label="カートを閉じる">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 12 12" fill="none">
                        <path d="M2.5 5.99976H9.49972" stroke="#F5F5DC" stroke-width="0.99996" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6 2.49988V9.4996" stroke="#F5F5DC" stroke-width="0.99996" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

            </div>


            <!-- 商品一覧 -->
            <div class="p-order-modal__content">

                <!-- ここにJSで商品を描画 -->
                <div class="p-order-modal__content-merchandise-box js-cart-items"></div>


                <!-- 会計 -->
                <div class="p-order-modal__content-accounting">

                    <div class="p-order-modal__content-accounting-lists">

                        <div class="p-order-modal__content-accounting-list">
                            <div>小計</div>
                            <div class="js-cart-subtotal">￥0</div>
                        </div>

                        <div class="p-order-modal__content-accounting-list">
                            <div>消費税（10%）</div>
                            <div class="js-cart-tax">￥0</div>
                        </div>

                        <div class="p-order-modal__price-row p-order-modal__content-accounting-list">

                            <span>セット割引 (10%OFF)</span>
                            <span class="js-cart-discount">￥0</span>
                        </div>

                    </div>

                    <div class="p-order-modal__content-accounting-total">
                        合計
                        <div class="p-order-modal__content-accounting-totalmoney js-cart-total">
                            ￥0
                        </div>
                    </div>

                    <div class="p-order-modal__content-buttons">

                        <button class="p-order-modal__content-button p-order-modal__content-button--confirmed js-cart-order-button" aria-label="注文をする">
                            注文を確定する
                        </button>

                        <!-- 全削除 -->
                        <button class="p-order-modal__content-button p-order-modal__content-button--cancel js-cart-clear" aria-label="全て取り消す">
                            すべて取り消す
                        </button>

                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="p-gift-modal js-gift-modal">
        <div class="p-gift-modal__inner">

            <div class="p-gift-modal__title">
                <div class="p-gift-modal__title-img">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M7.9 20C9.80858 20.9791 12.0041 21.2443 14.0909 20.7478C16.1777 20.2514 18.0186 19.0259 19.2818 17.2922C20.545 15.5586 21.1474 13.4308 20.9806 11.2922C20.8137 9.15366 19.8886 7.14502 18.3718 5.62824C16.855 4.11146 14.8464 3.1863 12.7078 3.01946C10.5693 2.85263 8.44147 3.45509 6.70782 4.71829C4.97417 5.98149 3.74869 7.82236 3.25222 9.90916C2.75575 11.996 3.02094 14.1915 4 16.1L2 22L7.9 20Z" stroke="#1A0F0A" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="p-gift-modal__title-text">
                    <div class="p-gift-modal__title-text-main">メッセージカード</div>
                    <div class="p-gift-modal__title-text-sub js-gift-title"></div>
                </div>
            </div>

            <div class="p-gift-modal__message">

                <div class="p-gift-modal__message-title">メッセージ内容（任意）</div>

                <textarea class="js-gift-text" placeholder="メッセージを入力してください..." name="gift-textarea"></textarea>


                <div class="p-gift-modal__message-bottom">
                    <div class="p-gift-modal__message-character-limit">0/150文字</div>
                    <div class="p-gift-modal__message-text">空白の場合はデフォルトメッセージを使用</div>
                </div>
            </div>

            <div class="p-gift-modal__default-messages">
                <div class="p-gift-modal__default-message">デフォルトメッセージ：</div>
                <div class="p-gift-modal__default-message-text">"あなたにとってこの一年がいい年になりますように"</div>
            </div>

            <div class="p-gift-modal__js-buttons">
                <button class="js-gift-cancel" aria-label="キャンセルする">キャンセル</button>
                <button class="js-gift-add" aria-label="カートに入れる">カートに追加</button>
            </div>

        </div>
    </div>