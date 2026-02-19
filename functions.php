<?php
function my_theme_scripts()
{
    wp_enqueue_style('google-fonts-tinos', '', array(), null);

    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/src/assets/css/style.css',
        array('main-style'),
        filemtime(get_theme_file_path('/src/assets/css/style.css'))
    );

    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/js/script.js',
        array(),
        filemtime(get_theme_file_path('/js/script.js')),
        true
    );
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');
