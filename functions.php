<?php
function my_setup()
{
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action("after_setup_theme", "my_setup");

function my_theme_scripts()
{
    // Google Fonts の読み込み
    wp_enqueue_style('google-fonts-tinos', 'https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap', array(), null);
    wp_enqueue_style('google-fonts-inter', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap', array(), null);

    // style.css の読み込み
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/public/assets/css/style.css',
        array(),
        filemtime(get_theme_file_path('/public/assets/css/style.css'))
    );

    // script.js の読み込み
    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/js/script.js',
        array('jquery'),
        filemtime(get_theme_file_path('/js/script.js')),
        true
    );

    // cart-js の読み込み
    wp_enqueue_script(
        'cart-js',
        get_template_directory_uri() . '/js/cart.js',
        array('jquery'),
        filemtime(get_theme_file_path('/js/cart.js')),
        true
    );

    wp_enqueue_script(
        'order-js',
        get_template_directory_uri() . '/js/order.js',
        array('jquery'),
        filemtime(get_theme_file_path('/js/order.js')),
        true
    );
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');

/**
 * カスタム投稿タイプ「ギフト」を追加
 */
function create_gift_post_type()
{
    register_post_type(
        'gift',
        array(
            'labels' => array(
                'name'          => 'ギフト',
                'singular_name' => 'ギフト',
                'add_new'       => '新規追加',
                'add_new_item'  => '新しいギフトを追加',
                'edit_item'     => 'ギフトを編集',
                'all_items'     => 'ギフト一覧',
                'search_items'  => 'ギフトを検索',
            ),
            'public'        => true,
            'has_archive'   => true,
            'menu_position' => 5,
            'hierarchical'  => false,
            'supports'      => array(
                'title',
                'editor',
                'thumbnail',
                'excerpt',
                'custom-fields'
            ),
            'show_in_rest'  => true,
        )
    );

    // ギフト専用のカテゴリー（タクソノミー)
    register_taxonomy('gift_category', 'gift', array(
        'labels' => array(
            'name' => 'ギフトカテゴリー',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'create_gift_post_type');
