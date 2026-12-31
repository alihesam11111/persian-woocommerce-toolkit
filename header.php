<?php
/**
 * Header template.
 * @package Persian_WooCommerce_Toolkit
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#pwt-main"><?php esc_html_e( 'رفتن به محتوای اصلی', 'persian-woocommerce-toolkit' ); ?></a>
<header class="pwt-header"><div class="pwt-container pwt-header__inner">
<div class="pwt-brand">
<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
<a class="pwt-brand__text" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
<?php } ?>
</div>
<button class="pwt-menu-toggle" type="button" aria-controls="pwt-navigation" aria-expanded="false"><span class="screen-reader-text"><?php esc_html_e( 'باز و بسته کردن فهرست', 'persian-woocommerce-toolkit' ); ?></span><span aria-hidden="true">☰</span></button>
<nav id="pwt-navigation" class="pwt-navigation" aria-label="<?php esc_attr_e( 'فهرست اصلی', 'persian-woocommerce-toolkit' ); ?>">
<?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_id' => 'pwt-primary-menu', 'container' => false, 'fallback_cb' => false ) ); ?>
</nav></div></header>
<main id="pwt-main" class="pwt-main">