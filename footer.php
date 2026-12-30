<?php
/**
 * Footer template.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
</main>
<footer class="pwt-footer"><div class="pwt-container pwt-footer__inner">
<nav aria-label="<?php esc_attr_e( 'فهرست پایین صفحه', 'persian-woocommerce-toolkit' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false ) ); ?></nav>
<p><?php echo esc_html( get_bloginfo( 'name' ) ); ?> · <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body></html>