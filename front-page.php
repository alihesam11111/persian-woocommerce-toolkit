<?php
/**
 * Generic WooCommerce-aware front page.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="pwt-hero"><div class="pwt-container">
<p class="pwt-eyebrow"><?php esc_html_e( 'فروشگاه آنلاین', 'persian-woocommerce-toolkit' ); ?></p>
<h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
<?php if ( class_exists( 'WooCommerce' ) ) : ?><a class="pwt-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'مشاهده فروشگاه', 'persian-woocommerce-toolkit' ); ?></a><?php endif; ?>
</div></section>
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<section class="pwt-container pwt-section"><header class="pwt-section__heading"><h2><?php esc_html_e( 'دسته‌بندی محصولات', 'persian-woocommerce-toolkit' ); ?></h2></header><?php echo do_shortcode( '[product_categories number="6" columns="3" hide_empty="0"]' ); ?></section>
<section class="pwt-container pwt-section"><header class="pwt-section__heading"><h2><?php esc_html_e( 'تازه‌ترین محصولات', 'persian-woocommerce-toolkit' ); ?></h2></header><?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?></section>
<?php endif; ?>
<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : ?><section class="pwt-container pwt-section pwt-entry-content"><?php the_content(); ?></section><?php endif; endwhile; ?>
<?php get_footer(); ?>