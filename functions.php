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
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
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

function pwt_enqueue_assets() {
	wp_enqueue_style( 'pwt-theme-style', get_stylesheet_uri(), array(), PWT_VERSION );
	wp_enqueue_style( 'pwt-main', get_theme_file_uri( '/assets/css/main.css' ), array( 'pwt-theme-style' ), PWT_VERSION );
	wp_enqueue_script( 'pwt-navigation', get_theme_file_uri( '/assets/js/main.js' ), array(), PWT_VERSION, true );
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