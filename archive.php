<?php
/**
 * Archive template.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<div class="pwt-container pwt-section pwt-content-layout">\n<main class="pwt-content-main">
<header class="pwt-section__heading"><h1><?php the_archive_title(); ?></h1><?php the_archive_description( '<div class="pwt-description">', '</div>' ); ?></header>
<?php if ( have_posts() ) : ?><div class="pwt-post-grid">
<?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'pwt-card' ); ?>><h2 class="pwt-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php endwhile; ?>
</div><?php the_posts_pagination(); ?>
<?php else : ?><p><?php esc_html_e( 'موردی پیدا نشد.', 'persian-woocommerce-toolkit' ); ?></p><?php endif; ?>
</div><?php get_footer(); ?>