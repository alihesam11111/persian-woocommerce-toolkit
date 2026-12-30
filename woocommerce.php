<?php
/**
 * WooCommerce content wrapper.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<div class="pwt-container pwt-section pwt-shop-content"><?php woocommerce_content(); ?></div>
<?php get_footer(); ?>