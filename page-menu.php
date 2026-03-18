<?php get_header(); ?>

<main>
    <div class="p-menu-fv p-page-fv-light">
        <div class="p-menu-fv__inner p-page-fv p-page-fv-light__inner inner">

            <div class="p-menu-fv__content p-page-fv-light__content">

                <div class="p-menu-fv__title p-page-fv-light__title">

                    <div class="p-menu-fv__title-main p-page-fv-light__title-main js-fade-up">メニュー</div>

                </div>

                <div class="p-menu-fv__text p-page-fv-light__text js-fade-up">こだわりの自家焙煎コーヒーと、厳選されたペストリーをお楽しみください</div>
            </div>

        </div>
    </div>

    <section class="p-recommendation">
        <div class="p-recommendation__inner inner">

            <div class="p-recommendation__title">
                <div class="p-recommendation__title-main js-fade-up">おすすめ</div>
                <div class="p-recommendation__title-sub js-fade-up">FEATURED SELECTIONS</div>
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

                        <div class="p-recommendation__card js-card js-fade-up"
                            data-type="<?php echo esc_attr($current_kind_value); ?>"
                            data-id="<?php the_ID(); ?>"
                            data-name="<?php the_title(); ?>"
                            data-price="<?php echo esc_attr($money); ?>"
                            data-category="<?php echo esc_attr(get_field('product_type')); ?>">

                            <div class="p-recommendation__card-image">
                                <div class="p-recommendation__card-tag">FEATURED</div>
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title(); ?>の画像">
                            </div>

                            <div class="p-recommendation__card-textbox">
                                <div class="p-recommendation__card-text-kinds">
                                    <?php
                                    $kind = get_field_object('product_type');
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
                                    <button class="p-recommendation__card-cart-button js-add-cart" aria-label="カートに追加">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3.33203 7.99695H12.6618" stroke="#currentColor" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M7.99707 3.33203V12.6618" stroke="#currentColor" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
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
                        <div class="p-menu-discount__content-off">10% OFF</div>
                        <div class="p-menu-discount__content-off-text">食べ物 + 飲み物で自動適用</div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <section class="p-menu-all-menus">

        <div class="p-menu-all-menus__inner inner">

            <div class="p-menu-all-menus__category-buttons">
                <div class="p-menu-all-menus__category-texts">
                    <img src="<?php echo get_template_directory_uri() ?>/img/category-icon.svg" alt="カテゴリーのアイコン">
                    カテゴリー
                </div>

                <button class="p-menu-all-menus__category-button is-active" data-filter="all">すべて</button>
                <?php
                $field_info = acf_get_field('product_type');

                if ($field_info && isset($field_info['choices'])):
                    foreach ($field_info['choices'] as $value => $label): ?>
                        <button class="p-menu-all-menus__category-button" data-filter="<?php echo esc_attr($value); ?>">
                            <?php echo esc_html($label); ?>
                        </button>
                <?php endforeach;
                endif; ?>
            </div>

            <div class="p-menu-all-menus__cards">
                <?php
                $all_posts_query = new WP_Query(array(
                    'post_type'      => 'post',
                    'posts_per_page' => -1,
                ));

                $all_posts = $all_posts_query->posts;

                usort($all_posts, function ($a, $b) {
                    $a_featured = has_category('featured', $a->ID);
                    $b_featured = has_category('featured', $b->ID);
                    if ($a_featured && !$b_featured) return -1;
                    if (!$a_featured && $b_featured) return 1;
                    return strtotime($b->post_date) - strtotime($a->post_date);
                });
                ?>

                <?php if ($all_posts) : ?>
                    <?php foreach ($all_posts as $post) : setup_postdata($post); ?>

                        <?php
                        $img_url = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/img/no-image.png';
                        $title_sub = get_field('popular_title_sub');
                        $money     = get_field('popular_money');
                        $tags      = get_the_tags();

                        $current_kind_value = get_field('product_type');
                        $kind_object = get_field_object('product_type');
                        $current_kind_label = ($kind_object && $current_kind_value) ? $kind_object['choices'][$current_kind_value] : '';
                        ?>

                        <div
                            class="p-menu-all-menus__card js-card js-fade-up"
                            data-type="<?php echo esc_attr($current_kind_value); ?>"
                            data-id="<?php the_ID(); ?>"
                            data-name="<?php the_title(); ?>"
                            data-price="<?php echo esc_attr($money); ?>"
                            data-category="
                        <?php
                        $kind = get_field_object('product_type');
                        if ($kind && $kind['value']):
                            echo esc_html($kind['choices'][$kind['value']]);
                        endif;
                        ?>">

                            <div class="p-menu-all-menus__card-img">
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title(); ?>の画像">

                                <div class="p-menu-all-menus__card-category">
                                    <?php echo esc_html($current_kind_label); ?>
                                </div>

                                <div class="p-menu-all-menus__card-tags">
                                    <?php if ($tags) : ?>
                                        <?php foreach ($tags as $tag) : ?>
                                            <div class="p-menu-all-menus__card-tag"><?php echo esc_html($tag->name); ?></div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="p-menu-all-menus__card-textbox">
                                <div class="p-menu-all-menus__card-title"><?php the_title(); ?></div>
                                <div class="p-menu-all-menus__card-text"><?php echo esc_html($title_sub); ?></div>

                                <div class="p-menu-all-menus__card-bottoms">
                                    <div class="p-menu-all-menus__card-text-money">
                                        <?php if ($money): ?>
                                            <span>¥</span><?php echo esc_html($money); ?>
                                        <?php endif; ?>
                                    </div>
                                    <button class="p-menu-all-menus__card-cart-button js-add-cart" aria-label="カートに入れる">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3.33203 7.99695H12.6618" stroke="#currentColor" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M7.99707 3.33203V12.6618" stroke="#currentColor" stroke-width="1.33282" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                        </div>

                    <?php endforeach;
                    wp_reset_postdata(); ?>
                <?php else : ?>
                    <p>商品が登録されていません</p>
                <?php endif; ?>
            </div>

        </div>

    </section>
</main>

<?php get_footer(); ?>