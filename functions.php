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
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');

// function register_custom_contents()
// {
//     $post_types = [
//         'service-content' => 'サービス内容詳細',
//         'skill_tool' => 'スキル_ツール',
//         'works' => '実績一覧',
//         'qualification' => '資格・認定'
//     ];
// }
// add_action('init', 'register_custom_contents');
