<?php
/**
 * Comments template.
 *
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="pwt-comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php esc_html_e( 'دیدگاه‌ها', 'persian-woocommerce-toolkit' ); ?></h2>
		<ol>
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size'=> 48,
					'callback'   => 'pwt_comment_markup',
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p><?php esc_html_e( 'ثبت دیدگاه جدید غیرفعال است.', 'persian-woocommerce-toolkit' ); ?></p>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
