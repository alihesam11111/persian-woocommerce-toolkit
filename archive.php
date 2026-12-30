<?php
/**
 * Archive template.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$has_sidebar = is_active_sidebar( 'pwt-blog-sidebar' );
?>
<div class="pwt-container pwt-section<?php echo $has_sidebar ? ' pwt-content-layout' : ''; ?>">
<main class="pwt-content-main">
<header class="pwt-section__heading"><h1><?php the_archive_title(); ?></h1><?php the_archive_description( '<div class="pwt-description">', '</div>' ); ?></header>
<?php if ( have_posts() ) : ?>
<div class="pwt-post-grid">
<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'pwt-card' ); ?>>
<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium' ); ?></a><?php endif; ?>
<h2 class="pwt-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<p class="pwt-meta"><?php echo esc_html( get_the_date() ); ?></p>
<?php the_excerpt(); ?>
</article>
<?php endwhile; ?>
</div>
<?php the_posts_pagination(); ?>
<?php else : ?>
<p><?php esc_html_e( 'موردی پیدا نشد.', 'persian-woocommerce-toolkit' ); ?></p>
<?php endif; ?>
</main>
<?php if ( $has_sidebar ) { get_sidebar(); } ?>
</div>
<?php get_footer(); ?>
