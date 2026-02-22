<?php get_header(); ?>

<div class="p-gift-fv p-page-fv-light">
    <div class="p-gift-fv__inner p-page-fv p-page-fv-light__inner inner">

        <div class="p-gift-fv__content p-page-fv-light__content">

            <div class="p-gift-fv__title p-page-fv-light__title">

                <div class="p-gift-fv__title-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/gift-box-icon.svg" alt="プレゼントボックスアイコン">
                </div>

                <div class="p-gift-fv__title-main p-page-fv-light__title-main">ギフト・贈り物</div>

                <div class="p-gift-fv__title-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/gift-box-icon.svg" alt="プレゼントボックスアイコン">
                </div>

            </div>

            <div class="p-gift-fv__text p-page-fv-light__text">大切な方への贈り物に。心を込めてラッピングしたギフトセットをご用意しております</div>
        </div>

    </div>
</div>

<div class="p-gift-cards">
    <div class="p-gift-cards__inner inner">

        <div class="p-gift__card">
            <div class="p-gift__card-img">
                <img src="" alt="">
            </div>

            <div class="p-gift__card-title"></div>
            <div class="p-gift__card-text"></div>
        </div>

        <div class="p-gift__card">
            <div class="p-gift__card-img">
                <img src="" alt="">
            </div>

            <div class="p-gift__card-title"></div>
            <div class="p-gift__card-text"></div>
        </div>

        <div class="p-gift__card">
            <div class="p-gift__card-img">
                <img src="" alt="">
            </div>

            <div class="p-gift__card-title"></div>
            <div class="p-gift__card-text"></div>
        </div>

    </div>
</div>

<section class="p-gift-all-menus">

    <div class="p-gift-all-menus__inner inner">

        <div class="p-gift-all-menus__cards">
            <?php
            $all_posts_query = new WP_Query(array(
                'post_type'      => 'gift',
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

                    $title_sub = get_field('gift-product-description');
                    $money     = get_field('gift-money');
                    $tags      = get_the_tags();

                    $current_kind_label = get_field('gift-product-type');
                    ?>

                    <div class="p-gift-all-menus__card" data-type="<?php echo esc_attr($current_kind_label); ?>">

                        <div class="p-gift-all-menus__card-img">
                            <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title(); ?>の画像">

                            <div class="p-gift-all-menus__card-category">
                                <?php echo esc_html($current_kind_label); ?>
                            </div>

                            <div class="p-gift-all-menus__card-tags">
                                <?php if ($tags) : ?>
                                    <?php foreach ($tags as $tag) : ?>
                                        <div class="p-gift-all-menus__card-tag"><?php echo esc_html($tag->name); ?></div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="p-gift-all-menus__card-textbox JS-height-target">
                            <div class="p-gift-all-menus__card-title"><?php the_title(); ?></div>
                            <div class="p-gift-all-menus__card-text">
                                <?php echo esc_html($title_sub); ?>
                            </div>

                            <div class="p-gift-all-menus__card-bottoms">
                                <div class="p-gift-all-menus__card-text-money">
                                    <?php if ($money): ?>
                                        <span>¥</span><?php echo esc_html($money); ?>
                                    <?php endif; ?>
                                </div>
                                <button class="p-gift-all-menus__card-cart-button">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/purs-icon.svg" alt="カートに入れる">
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

<?php get_footer(); ?>