<?php
/**
 * Accessible search form.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<form role="search" method="get" class="pwt-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
<label for="pwt-search-field"><?php esc_html_e( 'جست‌وجو', 'persian-woocommerce-toolkit' ); ?></label>
<input id="pwt-search-field" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'عبارت موردنظر...', 'persian-woocommerce-toolkit' ); ?>">
<button type="submit"><?php esc_html_e( 'جست‌وجو', 'persian-woocommerce-toolkit' ); ?></button>
</form>