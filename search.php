<?php
/**
 * Search results template.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$has_sidebar = is_active_sidebar( 'pwt-blog-sidebar' );
?>
<div class="pwt-container pwt-section<?php echo $has_sidebar ? ' pwt-content-layout' : ''; ?>">
<main class="pwt-content-main">
<header class="pwt-section__heading">
<h1><?php printf( esc_html__( 'نتایج جست‌وجو برای: %s', 'persian-woocommerce-toolkit' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
</header>
<?php if ( have_posts() ) : ?>
<div class="pwt-search-results">
<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'pwt-search-result' ); ?>>
<?php if ( has_post_thumbnail() ) : ?>
<a class="pwt-search-result__image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium' ); ?></a>
<?php endif; ?>
<div>
<h2 class="pwt-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<p class="pwt-meta"><?php echo esc_html( get_the_date() ); ?></p>
<?php the_excerpt(); ?>
</div>
</article>
<?php endwhile; ?>
</div>
<div class="pwt-pagination">
<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => esc_html__( 'قبلی', 'persian-woocommerce-toolkit' ), 'next_text' => esc_html__( 'بعدی', 'persian-woocommerce-toolkit' ) ) ); ?>
</div>
<?php else : ?>
<p><?php esc_html_e( 'نتیجه‌ای پیدا نشد. عبارت دیگری را جست‌وجو کنید.', 'persian-woocommerce-toolkit' ); ?></p>
<?php get_search_form(); ?>
<?php endif; ?>
</main>
<?php if ( $has_sidebar ) { get_sidebar(); } ?>
</div>
<?php get_footer(); ?>
