<?php
/**
 * Integración con WooCommerce.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ajustes de WooCommerce.
 */
function pueblo_woo_setup() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );

	add_filter(
		'loop_shop_columns',
		static function () {
			return 4;
		}
	);

	add_filter(
		'loop_shop_per_page',
		static function () {
			return 12;
		},
		20
	);

	add_filter(
		'woocommerce_output_related_products_args',
		static function ( $args ) {
			$args['posts_per_page'] = 3;
			$args['columns']        = 3;

			return $args;
		}
	);

	add_filter( 'woocommerce_show_page_title', '__return_false' );

	add_filter(
		'woocommerce_product_tabs',
		static function ( $tabs ) {
			if ( isset( $tabs['reviews'] ) && ! comments_open() ) {
				unset( $tabs['reviews'] );
			}

			return $tabs;
		}
	);
}
add_action( 'after_setup_theme', 'pueblo_woo_setup', 20 );

/**
 * Actualiza el contador del carrito por AJAX.
 *
 * @param array $fragments Fragmentos.
 * @return array
 */
function pueblo_cart_fragments( $fragments ) {
	ob_start();
	pueblo_cart_link();
	$fragments['a.cart-link'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'pueblo_cart_fragments' );

/**
 * Clases del body para páginas de tienda.
 *
 * @param array $classes Clases.
 * @return array
 */
function pueblo_woo_body_class( $classes ) {
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$classes[] = 'is-woo';
	}

	return $classes;
}
add_filter( 'body_class', 'pueblo_woo_body_class' );

