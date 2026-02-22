<?php get_header(); ?>

<div class="p-menu-fv">
    <div class="p-menu-fv__inner inner">

        <div class="p-menu-fv__content">

            <div class="p-menu-fv__title">
                <div class="p-menu-fv__title-main">メニュー</div>
            </div>

            <div class="p-menu-fv__text">こだわりの自家焙煎コーヒーと、厳選されたペストリーをお楽しみください</div>
        </div>

    </div>
</div>

<section class="p-recommendation">
    <div class="p-recommendation__inner inner">

        <div class="p-recommendation__title">
            <div class="p-recommendation__title-main">おすすめ</div>
            <div class="p-recommendation__title-sub">FEATURED SELECTIONS</div>
        </div>

        <div class="p-recommendation__cards">
            <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'category_name'  => 'featured',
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
                    $categories = get_the_category();
                    ?>

                    <div class="p-recommendation__card">
                        <div class="p-recommendation__card-image">
                            <div class="p-recommendation__card-tag">FEATURED</div>
                            <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title(); ?>の画像">
                        </div>

                        <div class="p-recommendation__card-textbox">
                            <div class="p-recommendation__card-text-kinds">
                                <?php
                                $kind = get_field_object('roduct_type');
                                if ($kind && $kind['value']):
                                    echo esc_html($kind['choices'][$kind['value']]);
                                endif;
                                ?>
                            </div>

                            <div class="p-recommendation__card-text-title"><?php the_title(); ?></div>

                            <?php if ($title_sub): ?>
                                <div class="p-recommendation__card-text-explanation"><?php echo esc_html($title_sub); ?></div>
                            <?php endif; ?>

                            <div class="p-recommendation__card-bottoms">
                                <div class="p-recommendation__card-text-money">
                                    <?php if ($money): ?>
                                        <span>¥</span><?php echo esc_html($money); ?>
                                    <?php endif; ?>
                                </div>
                                <button class="p-recommendation__card-cart-button">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/purs-icon.svg" alt="カートに入れる">
                                </button>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p>おすすめの商品が登録されていません</p>
            <?php endif; ?>
        </div>

    </div>
</section>

<div class="p-menu-discount">
    <div class="p-menu-discount__inner inner">

        <div class="p-menu-discount__contents">

            <div class="p-menu-discount__content">
                <div class="p-menu-discount__content-party-popper">
                    <img src="<?php echo get_template_directory_uri() ?>/img/party-popper-icon.png" alt="クラッカー">
                </div>

                <div class="p-menu-discount__content-texts">
                    <div class="p-menu-discount__content-title">セットでお得！</div>
                    <div class="p-menu-discount__content-title-sub">Set Meal Discount</div>
                </div>
            </div>

            <div class="p-menu-discount__content">

                <div class="p-menu-discount__content-texts">
                    <div class="p-menu-discount__content-off">15% OFF</div>
                    <div class="p-menu-discount__content-off-text">食べ物 + 飲み物で自動適用</div>
                </div>

            </div>

        </div>

    </div>
</div>

<?php get_footer(); ?>