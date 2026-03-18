<?php
function my_setup()
{
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action("after_setup_theme", "my_setup");

/**
 * scriptタグにdefer属性を付与してレンダリングブロックを解消
 */
function add_defer_attribute($tag, $handle)
{
    // deferをつけたいスクリプトのハンドル名を配列に指定
    $scripts_to_defer = array('main-js', 'cart-js', 'order-js');

    foreach ($scripts_to_defer as $defer_script) {
        if ($defer_script === $handle) {
            return str_replace(' src', ' defer src', $tag);
        }
    }
    return $tag;
}
add_filter('script_loader_tag', 'add_defer_attribute', 10, 2);

function my_theme_preconnect()
{
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action('wp_head', 'my_theme_preconnect', 0); // 最優先で出力

function my_theme_scripts()
{
    // 2. フォントを1つのURLにまとめて &display=swap を追加
    $font_url = 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap';
    wp_enqueue_style('google-fonts', $font_url, array(), null);

    // style.css (そのまま)
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/public/assets/css/style.css',
        array(),
        filemtime(get_theme_file_path('/public/assets/css/style.css'))
    );

    // JS
    // mainJS
    wp_enqueue_script('main-js', get_template_directory_uri() . '/js/script.js', array('jquery'), filemtime(get_theme_file_path('/js/script.js')), true);
    // cartJS
    wp_enqueue_script('cart-js', get_template_directory_uri() . '/js/cart.js', array(), filemtime(get_theme_file_path('/js/cart.js')), true);
    // orderJS
    wp_enqueue_script('order-js', get_template_directory_uri() . '/js/order.js', array('jquery'), filemtime(get_theme_file_path('/js/order.js')), true);
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');

/**
 * 絵文字用のJS/CSSを削除（軽量化）
 */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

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
