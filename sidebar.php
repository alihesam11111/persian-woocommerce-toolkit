<?php
/**
 * Blog widget sidebar.
 *
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_active_sidebar( 'pwt-blog-sidebar' ) ) :
	?>
	<aside class="pwt-sidebar" aria-label="<?php esc_attr_e( 'ابزارک‌های وبلاگ', 'persian-woocommerce-toolkit' ); ?>">
		<?php dynamic_sidebar( 'pwt-blog-sidebar' ); ?>
	</aside>
	<?php
endif;
