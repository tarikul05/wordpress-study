<?php
/**
 * Tarikul Theme Functions
 *
 * @package Tarikul_Theme
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue parent and child theme styles
 */
function tarikul_theme_enqueue_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style( 
        'parent-style', 
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version')
    );
    
    // Enqueue child theme stylesheet
    wp_enqueue_style( 
        'tarikul-theme-style',
        get_stylesheet_uri(),
        array( 'parent-style' ),
        wp_get_theme()->get('Version')
    );

    // Enqueue custom JavaScript
    wp_enqueue_script(
        'tarikul-theme-script',
        get_stylesheet_directory_uri() . '/js/custom.js',
        array( 'jquery' ),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'tarikul_theme_enqueue_styles' );

/**
 * Theme setup
 */
function tarikul_theme_setup() {
    // Add theme support for various features
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'tarikul-theme' ),
        'footer'  => __( 'Footer Menu', 'tarikul-theme' ),
    ) );
}
add_action( 'after_setup_theme', 'tarikul_theme_setup' );

/**
 * Register widget areas
 */
function tarikul_theme_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer Widget Area', 'tarikul-theme' ),
        'id'            => 'footer-1',
        'description'   => __( 'Add widgets here to appear in your footer.', 'tarikul-theme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'tarikul_theme_widgets_init' );

/**
 * Add custom body classes
 */
function tarikul_theme_body_classes( $classes ) {
    if ( is_front_page() ) {
        $classes[] = 'one-page-layout';
    }
    return $classes;
}
add_filter( 'body_class', 'tarikul_theme_body_classes' );

/**
 * Customize excerpt length
 */
function tarikul_theme_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'tarikul_theme_excerpt_length' );

/**
 * Customize excerpt more text
 */
function tarikul_theme_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'tarikul_theme_excerpt_more' );

/**
 * Add smooth scroll to anchor links
 */
function tarikul_theme_smooth_scroll() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const links = document.querySelectorAll('a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href') !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'tarikul_theme_smooth_scroll' );

/**
 * Custom template tags for this theme
 */
require get_stylesheet_directory() . '/inc/template-tags.php';
