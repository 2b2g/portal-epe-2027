<?php
/**
 * Pueblo y Educación 2027: punto de entrada del tema.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PUEBLO_VERSION', '1.7.2' );
define( 'PUEBLO_DIR', get_template_directory() );
define( 'PUEBLO_URI', get_template_directory_uri() );

require_once PUEBLO_DIR . '/inc/setup.php';
require_once PUEBLO_DIR . '/inc/customizer.php';
require_once PUEBLO_DIR . '/inc/editorial.php';
require_once PUEBLO_DIR . '/inc/innovation.php';
require_once PUEBLO_DIR . '/inc/catalog.php';
require_once PUEBLO_DIR . '/inc/offers.php';
require_once PUEBLO_DIR . '/inc/newsletter.php';
require_once PUEBLO_DIR . '/inc/template-tags.php';
require_once PUEBLO_DIR . '/inc/post-types.php';
require_once PUEBLO_DIR . '/inc/woocommerce.php';
