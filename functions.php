<?php
/**
 * Theme bootstrap and public presentation helpers.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'PWT_VERSION', '0.1.0' );

function pwt_setup() {
	load_theme_textdomain( 'persian-woocommerce-toolkit', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'custom-header', array( 'width' => 1600, 'height' => 400, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'custom-background', array( 'default-color' => 'f5f6f8' ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'persian-woocommerce-toolkit' ),
		'footer' => __( 'Footer Menu', 'persian-woocommerce-toolkit' ),
	) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'pwt_setup' );

function pwt_register_widget_areas() {
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'persian-woocommerce-toolkit' ),
		'id'            => 'pwt-blog-sidebar',
		'description'   => __( 'Widgets displayed beside blog content.', 'persian-woocommerce-toolkit' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'pwt_register_widget_areas' );

function pwt_register_block_assets() {
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style( 'core/button', array(
			'name'  => 'pwt-outline',
			'label' => __( 'Outline', 'persian-woocommerce-toolkit' ),
		) );
	}
	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern(
			'persian-woocommerce-toolkit/intro',
			array(
				'title'       => __( 'Intro section', 'persian-woocommerce-toolkit' ),
				'description' => __( 'A simple introduction section.', 'persian-woocommerce-toolkit' ),
				'content'     => '<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:heading --><h2 class="wp-block-heading">' . esc_html__( 'به وب‌سایت ما خوش آمدید', 'persian-woocommerce-toolkit' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'متن معرفی کسب‌وکار خود را اینجا بنویسید.', 'persian-woocommerce-toolkit' ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			)
		);
	}
}
add_action( 'init', 'pwt_register_block_assets' );

function pwt_enqueue_assets() {
	wp_enqueue_style( 'pwt-theme-style', get_stylesheet_uri(), array(), PWT_VERSION );
	wp_enqueue_style( 'pwt-main', get_theme_file_uri( '/assets/css/main.css' ), array( 'pwt-theme-style' ), PWT_VERSION );
	wp_enqueue_script( 'pwt-navigation', get_theme_file_uri( '/assets/js/main.js' ), array(), PWT_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'pwt-woocommerce', get_theme_file_uri( '/assets/css/woocommerce.css' ), array( 'pwt-main' ), PWT_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'pwt_enqueue_assets' );

function pwt_body_classes( $classes ) {
	if ( class_exists( 'WooCommerce' ) ) { $classes[] = 'pwt-woocommerce-active'; }
	return $classes;
}
add_filter( 'body_class', 'pwt_body_classes' );

require_once get_template_directory() . '/inc/woocommerce.php';