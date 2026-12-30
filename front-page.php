<?php get_header(); ?>

<main>
    <div class="p-fv">
        <div class="p-fv__mask"></div>

        <div class="p-fv__inner inner">

            <div class="p-fv__texts">
                <div class="p-fv__title">香りに溺れ</div>
                <div class="p-fv__title">時間を忘れる</div>
                <div class="p-fv__title--sub">扉を開けた瞬間に広がる、焙煎の余韻</div>
                <div class="p-fv__text">一滴一滴に込めた情熱を、五感で味わう至福のひととき。</div>
                <div class="p-fv__text">こだわりのコーヒーと、心満たされる一皿を。</div>
                <div class="p-fv__text">いつでも、最高の一杯をお楽しみいただけます。</div>
            </div>

            <div class="p-fv__scroll">
                <div class="p-fv__scroll--text">スクロール</div>
                <div class="p-fv__scroll--icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99976 8.99963L11.9998 14.9996L17.9998 8.99963" stroke="#C8A882" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </div>


    </div>

    <div class="c-demo__banner">
        <div class="c-demo__banner--check">×</div>
        <div class="c-demo__banner--text">このサイトは実在しないサイトです<br>実際に注文などは行えません</div>
    </div>
    <style>
        main {
            position: relative;
        }

        .c-demo__banner {
            position: fixed;
            bottom: 3%;
            right: 0%;
            z-index: 9999;
            display: block;
            background: #3d2817;
            border: 1px solid #C8A882;
            color: #e8d5c4;
            font-size: 14px;
            text-align: center;
            padding: 5px 10px;
            max-width: 100%;
            width: fit-content;
            border-radius: 5px 0px 5px 5px;
        }

        .c-demo__banner--check {
            position: absolute;
            top: -20px;
            right: -1px;
            background: #3d2817;
            border: 1px solid #C8A882;
            font-size: 20px;
            width: 20px;
            height: 20px;
            text-align: center;
            align-items: center;
            display: flex;
            justify-content: center;
            cursor: pointer;
        }

        .c-demo__banner--text {
            -webkit-user-select: none;
            user-select: none;

        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const banner = document.querySelector('.c-demo__banner');
            const closeButton = document.querySelector('.c-demo__banner--check');

            closeButton.addEventListener('click', function() {
                banner.style.display = 'none';
            });
        });
    </script>

    <section class="p-be-particular-about">
        <div class="p-be-particular-about__inner inner">
            <h2 class="p-be-particular-about__title main-title js-fade-up">私たちのこだわり</h2>

            <div class="p-be-particular-about__cards">

                <div class="p-be-particular-about__card js-fade-up">
                    <div class="p-be-particular-about__card-img">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.9965 36.6602C29.1996 36.6602 36.6602 29.1996 36.6602 19.9965C36.6602 10.7934 29.1996 3.33276 19.9965 3.33276C10.7934 3.33276 3.33276 10.7934 3.33276 19.9965C3.33276 29.1996 10.7934 36.6602 19.9965 36.6602Z" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M19.9965 9.99817V19.9964L26.6619 23.3291" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="p-be-particular-about__card-title">24時間営業</div>
                    <div class="p-be-particular-about__card-text">朝も夜も、いつでも新鮮なコーヒーをお届けします</div>
                </div>

                <div class="p-be-particular-about__card js-fade-up">
                    <div class="p-be-particular-about__card-img">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.6637 3.33276V6.6655" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M23.3292 3.33276V6.6655" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M26.662 13.3309C27.1039 13.3309 27.5278 13.5065 27.8403 13.819C28.1528 14.1315 28.3283 14.5554 28.3283 14.9973V28.3283C28.3283 30.0961 27.6261 31.7915 26.3761 33.0415C25.126 34.2915 23.4306 34.9937 21.6628 34.9937H11.6646C9.89683 34.9937 8.20144 34.2915 6.95142 33.0415C5.7014 31.7915 4.99915 30.0961 4.99915 28.3283V14.9973C4.99915 14.5554 5.17471 14.1315 5.48721 13.819C5.79972 13.5065 6.22357 13.3309 6.66552 13.3309H29.9947C31.7625 13.3309 33.4579 14.0332 34.7079 15.2832C35.9579 16.5332 36.6602 18.2286 36.6602 19.9964C36.6602 21.7642 35.9579 23.4596 34.7079 24.7096C33.4579 25.9596 31.7625 26.6619 29.9947 26.6619H28.3283" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.99817 3.33276V6.6655" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>
                    <div class="p-be-particular-about__card-title">自家焙煎</div>
                    <div class="p-be-particular-about__card-text">店内で毎日焙煎する新鮮な豆を使用</div>
                </div>

                <div class="p-be-particular-about__card js-fade-up">
                    <div class="p-be-particular-about__card-img">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M25.7904 21.4795L28.3149 35.687C28.3432 35.8543 28.3197 36.0262 28.2476 36.1798C28.1756 36.3334 28.0583 36.4613 27.9115 36.5465C27.7648 36.6316 27.5955 36.6699 27.4264 36.6563C27.2573 36.6427 27.0964 36.5777 26.9652 36.4702L20.9996 31.9926C20.7116 31.7775 20.3617 31.6612 20.0022 31.6612C19.6427 31.6612 19.2929 31.7775 19.0049 31.9926L13.0293 36.4685C12.8982 36.5759 12.7375 36.6407 12.5685 36.6544C12.3996 36.668 12.2306 36.6298 12.0839 36.5449C11.9373 36.46 11.82 36.3324 11.7477 36.1791C11.6755 36.0258 11.6517 35.8541 11.6795 35.687L14.2024 21.4795" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M19.9964 23.3292C25.5183 23.3292 29.9946 18.8529 29.9946 13.331C29.9946 7.80912 25.5183 3.33276 19.9964 3.33276C14.4745 3.33276 9.99817 7.80912 9.99817 13.331C9.99817 18.8529 14.4745 23.3292 19.9964 23.3292Z" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>
                    <div class="p-be-particular-about__card-title">厳選された豆</div>
                    <div class="p-be-particular-about__card-text">世界中から選び抜いたスペシャルティコーヒー</div>
                </div>

                <div class="p-be-particular-about__card js-fade-up">
                    <div class="p-be-particular-about__card-img">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M31.6611 23.3292C34.1439 20.8963 36.6602 17.9802 36.6602 14.1642C36.6602 11.7335 35.6946 9.4023 33.9758 7.68352C32.257 5.96475 29.9258 4.99915 27.4951 4.99915C24.5623 4.99915 22.496 5.83233 19.9965 8.33189C17.4969 5.83233 15.4306 4.99915 12.4978 4.99915C10.0671 4.99915 7.73592 5.96475 6.01714 7.68352C4.29836 9.4023 3.33276 11.7335 3.33276 14.1642C3.33276 17.9968 5.83232 20.913 8.33187 23.3292L19.9965 34.9938L31.6611 23.3292Z" stroke="#C8A882" stroke-width="3.33274" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>
                    <div class="p-be-particular-about__card-title">職人の技</div>
                    <div class="p-be-particular-about__card-text">熟練バリスタが一杯一杯丁寧に淹れます</div>
                </div>

            </div>
        </div>
    </section>

    <section class="p-popular-items">
        <div class="p-popular-items__inner inner">
            <h2 class="p-popular-items__title main-title js-fade-up">人気商品</h2>
            <h3 class="p-popular-items__title-sub js-fade-up">多くのお客様に愛されている定番メニュー</h3>

            <div class="p-popular-items__cards">
                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                    'category_name'  => 'popular-items',
                );
                $the_query = new WP_Query($args);
                ?>

                <?php if ($the_query->have_posts()) : ?>
                    <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>

                        <?php
                        $img_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                        if (!$img_url) {
                            $img_url = get_template_directory_uri() . '/img/no-image.png';
                        }

                        $title_sub = get_field('popular_title_sub');
                        $money     = get_field('popular_money');
                        ?>

                        <div class="p-popular-items__card js-fade-up">
                            <div class="p-popular-items__card-img">
                                <img src="<?php echo esc_url($img_url); ?>" alt="人気商品画像">
                            </div>

                            <div class="p-popular-items__card-textbox">
                                <div class="p-popular-items__card-title"><?php the_title(); ?></div>

                                <?php if ($title_sub): ?>
                                    <div class="p-popular-items__card-title-sub"><?php echo esc_html($title_sub); ?></div>
                                <?php endif; ?>

                                <div class="p-popular-items__card-bottoms">
                                    <div class="p-popular-items__card-money">
                                        <?php if ($money): ?>
                                            <span>¥</span><?php echo esc_html($money); ?>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?php echo home_url('menu') ?>" class="p-popular-items__card-btn">詳細</a>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p>人気商品がまだ登録されていません。</p>
                <?php endif; ?>
            </div>

            <a href="<?php echo home_url('menu') ?>" class="p-popular-items__all-button">全てのメニューを見る</a>

        </div>
    </section>

    <section class="p-about">

        <div class="p-about__inner inner">

            <div class="p-about__contents">

                <div class="p-about__content js-fade-left">
                    <h2 class="p-about__content-title">時を超えて</h2>
                    <h2 class="p-about__content-title">受け継がれる味</h2>

                    <div class="p-about__content-texts">
                        <div class="p-about__content-text">THE BREW COLLECTIVEは、昼夜を問わずコーヒーの変革の瞬間を大切にしています。</div>
                        <div class="p-about__content-text">マスターロースターが時計と調和して作業し、いつご来店いただいても、すべての豆が最高の状態に達するよう心がけています。</div>
                    </div>

                    <a href="<?php echo home_url('gift_page') ?>" class="p-about__content-button">ギフトを見る</a>

                </div>

                <div class="p-about__image js-fade-right">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/milk-image.webp" alt="ミルクを注ぐ画像">
                </div>

            </div>

        </div>
    </section>
</main>


<?php get_footer(); ?>