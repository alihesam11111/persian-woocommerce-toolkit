<?php
/**
 * Single post template.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'pwt-container pwt-section pwt-entry-content' ); ?>>
<h1><?php the_title(); ?></h1><p class="pwt-meta"><?php echo esc_html( get_the_date() ); ?></p>
<?php if ( has_post_thumbnail() ) : ?><div class="pwt-featured-image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
<?php the_content(); ?>
<?php wp_link_pages( array( 'before' => '<nav class="pwt-page-links" aria-label="' . esc_attr__( 'صفحه‌های نوشته', 'persian-woocommerce-toolkit' ) . '">', 'after' => '</nav>' ) ); ?>
<?php if ( has_tag() ) : ?><p class="pwt-entry-tags"><?php the_tags( esc_html__( 'برچسب‌ها: ', 'persian-woocommerce-toolkit' ), '، ' ); ?></p><?php endif; ?>
<?php if ( comments_open() || get_comments_number() ) : ?>
	<?php comments_template(); ?>
<?php endif; ?>
</article>
<?php endwhile; get_footer(); ?>