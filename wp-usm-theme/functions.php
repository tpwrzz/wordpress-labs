<?php

function usm_theme_enqueue_styles()
{

    wp_enqueue_style(
        'usm-theme-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

}

add_action('wp_enqueue_scripts', 'usm_theme_enqueue_styles');

function usm_theme_widgets_init()
{

    register_sidebar(array(
        'name' => 'Main Sidebar',
        'id' => 'main-sidebar',
        'description' => 'Widgets displayed in the sidebar.',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));

}

add_action('widgets_init', 'usm_theme_widgets_init');
