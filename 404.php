<?php
/**
 * Not-found template.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="pwt-container pwt-section pwt-not-found"><p class="pwt-eyebrow">404</p>
<h1><?php esc_html_e( 'این صفحه پیدا نشد', 'persian-woocommerce-toolkit' ); ?></h1>
<p><?php esc_html_e( 'نشانی را بررسی کنید یا از جست‌وجو استفاده کنید.', 'persian-woocommerce-toolkit' ); ?></p>
<?php get_search_form(); ?>
<a class="pwt-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به خانه', 'persian-woocommerce-toolkit' ); ?></a></section>
<?php get_footer(); ?>