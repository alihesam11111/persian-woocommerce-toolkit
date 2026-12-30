<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 *
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'pwt-container pwt-section pwt-entry-content pwt-entry-content--wide' ); ?>>
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;
get_footer();
