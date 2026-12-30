<?php
/**
 * Conservative WooCommerce integration helpers.
 *
 * Keep business rules and checkout behavior in plugins, not in this presentation theme.
 *
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep product archive layout predictable across WooCommerce versions.
 *
 * @param int $columns Number of product columns.
 * @return int
 */
function pwt_loop_columns( $columns ) {
	return 4;
}
add_filter( 'loop_shop_columns', 'pwt_loop_columns', 20 );

/**
 * Add theme-specific classes to the document body on WooCommerce pages.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function pwt_woocommerce_body_classes( $classes ) {
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$classes[] = 'pwt-shop-page';
	}
	return $classes;
}
add_filter( 'body_class', 'pwt_woocommerce_body_classes' );
