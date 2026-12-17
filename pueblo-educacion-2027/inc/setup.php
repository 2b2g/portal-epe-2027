<?php
/**
 * Configuración base del tema.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra soportes, menús y tamaños de imagen.
 */
function pueblo_setup() {
	load_theme_textdomain( 'pueblo-2027', PUEBLO_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 280, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'         => __( 'Navegación principal', 'pueblo-2027' ),
			'footer_explora'  => __( 'Pie: Explora', 'pueblo-2027' ),
			'footer_editorial' => __( 'Pie: Editorial', 'pueblo-2027' ),
		)
	);

	add_image_size( 'pueblo-cover', 620, 900, true );
	add_image_size( 'pueblo-card', 900, 650, true );
	add_image_size( 'pueblo-hero', 1024, 1280, true );
	add_image_size( 'pueblo-wide', 1400, 900, true );
	add_image_size( 'pueblo-square', 600, 600, true );
}
add_action( 'after_setup_theme', 'pueblo_setup' );

/**
 * Ancho de contenido editorial.
 */
function pueblo_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'pueblo_content_width', 0 );

/**
 * Hojas de estilo y scripts.
 */
function pueblo_assets() {
	$css_path           = PUEBLO_DIR . '/assets/css/main.css';
	$js_path            = PUEBLO_DIR . '/assets/js/main.js';
	$catalog_js_path    = PUEBLO_DIR . '/assets/js/catalog.js';
	$services_js_path   = PUEBLO_DIR . '/assets/js/services-carousel.js';
	$css_ver            = file_exists( $css_path ) ? (string) filemtime( $css_path ) : PUEBLO_VERSION;
	$js_ver             = file_exists( $js_path ) ? (string) filemtime( $js_path ) : PUEBLO_VERSION;
	$catalog_js_ver     = file_exists( $catalog_js_path ) ? (string) filemtime( $catalog_js_path ) : PUEBLO_VERSION;
	$services_js_ver    = file_exists( $services_js_path ) ? (string) filemtime( $services_js_path ) : PUEBLO_VERSION;

	wp_enqueue_style( 'pueblo-main', PUEBLO_URI . '/assets/css/main.css', array(), $css_ver );
	wp_add_inline_style( 'pueblo-main', pueblo_font_faces_css() );

	wp_enqueue_script( 'pueblo-main', PUEBLO_URI . '/assets/js/main.js', array(), $js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_front_page() ) {
		wp_enqueue_script( 'pueblo-catalog', PUEBLO_URI . '/assets/js/catalog.js', array(), $catalog_js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_enqueue_script( 'pueblo-services', PUEBLO_URI . '/assets/js/services-carousel.js', array(), $services_js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// Editorial timeline en página "La editorial" (sin JS de animación - diseño estático del tema)
}
add_action( 'wp_enqueue_scripts', 'pueblo_assets' );

/**
 * Favicon de respaldo con la marca oficial.
 */
function pueblo_favicon() {
	if ( has_site_icon() ) {
		return;
	}

	printf(
		'<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
		esc_url( PUEBLO_URI . '/assets/img/logo-mark.svg' )
	);
}
add_action( 'wp_head', 'pueblo_favicon', 5 );

/**
 * Declaraciones @font-face con URL absolutas.
 *
 * Las rutas van en el head (no en main.css) para que los plugins de
 * seguridad que reescriben wp-content sigan resolviendo los archivos.
 *
 * @return string
 */
function pueblo_font_faces_css() {
	$fonts = PUEBLO_URI . '/assets/fonts';
	$css   = "/* DM Sans variable 400-600 */\n";
	$css  .= "@font-face{font-family:'DM Sans';font-style:normal;font-weight:400 600;font-display:swap;";
	$css  .= "src:url('{$fonts}/dm-sans-latin.woff2') format('woff2');}";
	$css  .= "@font-face{font-family:'DM Sans';font-style:normal;font-weight:400 600;font-display:swap;";
	$css  .= "src:url('{$fonts}/dm-sans-latin-ext.woff2') format('woff2');";
	$css  .= "unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;}\n";
	$css  .= "@font-face{font-family:'Newsreader';font-style:italic;font-weight:300 400;font-display:swap;";
	$css  .= "src:url('{$fonts}/newsreader-italic-latin.woff2') format('woff2');}";
	$css  .= "@font-face{font-family:'Newsreader';font-style:italic;font-weight:300 400;font-display:swap;";
	$css  .= "src:url('{$fonts}/newsreader-italic-latin-ext.woff2') format('woff2');";
	$css  .= "unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;}";

	return $css;
}

/**
 * Precarga de fuentes y de la imagen principal de portada.
 */
function pueblo_preloads() {
	$fonts = PUEBLO_URI . '/assets/fonts';
	$out   = '';
	$out  .= '<link rel="preload" href="' . esc_url( $fonts . '/dm-sans-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	$out  .= '<link rel="preload" href="' . esc_url( $fonts . '/newsreader-italic-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

	if ( is_front_page() ) {
		$image = pueblo_hero_image_urls();
		if ( ! empty( $image['src'] ) ) {
			$out .= '<link rel="preload" as="image" href="' . esc_url( $image['src'] ) . '" imagesrcset="' . esc_attr( $image['srcset'] ) . '" imagesizes="(max-width: 1000px) 92vw, 515px" fetchpriority="high">' . "\n";
		}
	}

	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URLs escapadas arriba.
}
add_action( 'wp_head', 'pueblo_preloads', 2 );

/**
 * Clases del body.
 *
 * @param array $classes Clases existentes.
 * @return array
 */
function pueblo_body_classes( $classes ) {
	$classes[] = 'pueblo-2027';

	if ( is_front_page() ) {
		$classes[] = 'is-home';
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'pueblo_body_classes' );

/**
 * Extracto del archivo editorial.
 *
 * @param int $length Palabras.
 * @return int
 */
function pueblo_excerpt_length( $length ) {
	return is_admin() ? $length : 28;
}
add_filter( 'excerpt_length', 'pueblo_excerpt_length', 20 );

/**
 * Puntos suspensivos del extracto.
 *
 * @return string
 */
function pueblo_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'pueblo_excerpt_more' );

/**
 * Limpieza de rendimiento y cabecera.
 */
function pueblo_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'pueblo_cleanup' );

/**
 * Oculta el enlace de salto duplicado de WordPress en el admin bar.
 *
 * @param string $output HTML.
 * @return string
 */
function pueblo_skip_link_focusable( $output ) {
	return $output;
}
add_filter( 'wp_skip_link_focusable', 'pueblo_skip_link_focusable' );

/**
 * Nombres legibles para los tamaños de imagen.
 *
 * @param array $sizes Tamaños.
 * @return array
 */
function pueblo_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'pueblo-cover'  => __( 'Portada de libro', 'pueblo-2027' ),
			'pueblo-card'   => __( 'Tarjeta editorial', 'pueblo-2027' ),
			'pueblo-hero'   => __( 'Imagen principal', 'pueblo-2027' ),
			'pueblo-wide'   => __( 'Ancho completo', 'pueblo-2027' ),
		)
	);
}
add_filter( 'image_size_names_choose', 'pueblo_image_size_names' );

/**
 * Título accesible para archivos.
 *
 * @return string
 */
function pueblo_archive_title() {
	if ( is_search() ) {
		return sprintf( __( 'Resultados para «%s»', 'pueblo-2027' ), get_search_query() );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		$author = get_queried_object();
		return $author instanceof WP_User ? $author->display_name : __( 'Autor', 'pueblo-2027' );
	}
	if ( is_year() ) {
		$year = (int) get_query_var( 'year' );
		return $year ? (string) $year : get_the_date( 'Y' );
	}
	if ( is_month() ) {
		global $wp_locale;
		$month = (int) get_query_var( 'monthnum' );
		$year  = (int) get_query_var( 'year' );
		if ( $month > 0 && $year > 0 ) {
			return $wp_locale->get_month( $month ) . ' ' . $year;
		}
		return get_the_date( 'F Y' );
	}
	if ( is_day() ) {
		return get_the_date( 'd.m.Y' );
	}
	if ( is_home() && ! is_front_page() ) {
		$page_id = (int) get_option( 'page_for_posts' );
		if ( $page_id ) {
			return get_the_title( $page_id );
		}
		return __( 'Voces y saberes', 'pueblo-2027' );
	}
	if ( is_post_type_archive() ) {
		return post_type_archive_title( '', false );
	}

	return __( 'Archivo', 'pueblo-2027' );
}

/**
 * Descripción del archivo actual.
 *
 * @return string
 */
function pueblo_archive_description() {
	if ( is_category() || is_tag() || is_tax() ) {
		return term_description();
	}
	if ( function_exists( 'wc_get_page_id' ) && is_post_type_archive( 'product' ) ) {
		$shop_id = (int) wc_get_page_id( 'shop' );
		return $shop_id > 0 ? wp_kses_post( get_post_field( 'post_content', $shop_id ) ) : '';
	}

	return '';
}
