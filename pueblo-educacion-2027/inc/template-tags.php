<?php
/**
 * Helpers de plantilla, iconos y tarjetas.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icono SVG en línea.
 *
 * @param string $name  Nombre del icono.
 * @param string $class Clase CSS.
 * @return string
 */
function pueblo_icon( $name, $class = '', $custom_svg = '' ) {
	$paths = array(
		'arrow'           => '<path d="M5 12h14m-5-5 5 5-5 5"/>',
		'arrow-diagonal'  => '<path d="M7 17 17 7M8 7h9v9"/>',
		'search'          => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/>',
		'edit'            => '<path d="M6 25h7L27 11l-6-6L7 19l-1 6Z"/><path d="m18 8 6 6M5 28h22"/>',
		'illustration'    => '<path d="M16 4C8 4 4 9 4 16s5 12 12 12h2a2.5 2.5 0 0 0 0-5h-1a2 2 0 0 1 0-4h5c4 0 6-3 6-6 0-5-5-9-12-9Z"/><circle cx="10" cy="12" r="1" fill="currentColor"/><circle cx="16" cy="9" r="1" fill="currentColor"/><circle cx="22" cy="12" r="1" fill="currentColor"/>',
		'print'           => '<path d="M9 11V4h14v7M8 23H5V12h22v11h-3"/><path d="M9 19h14v9H9zM23 15h1"/>',
		'digital'         => '<rect x="5" y="5" width="22" height="17" rx="2"/><path d="M11 28h10M16 22v6M12 11l7 3.5-7 3.5v-7Z"/>',
		'globe'           => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/>',
		'mail'            => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'cart'            => '<path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/>',
		'facebook'        => '<path d="M14 9h3V6h-3a4 4 0 0 0-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2a1 1 0 0 1 1-1Z" fill="currentColor" stroke="none"/>',
		'instagram'       => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/>',
		'x'               => '<path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z" fill="currentColor" stroke="none"/>',
		'youtube'         => '<rect x="3" y="6" width="18" height="12" rx="3"/><path d="m10 9 5 3-5 3V9Z" fill="currentColor" stroke="none"/>',
		'linkedin'        => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.124 2.062 2.062 0 0 1 0 4.124zM7.119 20.452H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" fill="currentColor" stroke="none"/>',
		'chevron-left'    => '<path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
		'chevron-right'   => '<path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
	'accessibility'   => '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M12 8v4M10 12h4M8 12h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>',
	'globe'           => '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20M12 2a15.3 15.3 0 0 0 0 20" stroke="currentColor" stroke-width="1.5"/>',
	'layers'          => '<rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/><rect x="7" y="7" width="10" height="10" rx="1" stroke="currentColor" stroke-width="1.5" fill="none"/><rect x="11" y="11" width="2" height="2" fill="currentColor"/>',
	'sparkles'        => '<path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 17.66l1.41-1.41M17.66 4.93l1.41-1.41" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" fill="none"/>',
	);

	// Custom SVG for service icons
	if ( 'custom' === $name && $custom_svg ) {
		$class_attr = $class ? ' class="' . esc_attr( $class ) . '"' : '';
		// Ensure the SVG has proper viewBox and aria-hidden
		if ( false === strpos( $custom_svg, 'viewBox' ) && false === strpos( $custom_svg, 'viewbox' ) ) {
			$custom_svg = str_replace( '<svg', '<svg viewBox="0 0 24 24"', $custom_svg );
		}
		$custom_svg = str_replace( '<svg', '<svg aria-hidden="true" focusable="false"', $custom_svg );
		return $custom_svg;
	}

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$class_attr = $class ? ' class="' . esc_attr( $class ) . '"' : '';

	return '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none"' . $class_attr . '>' . $paths[ $name ] . '</svg>';
}

/**
 * Imprime un icono.
 *
 * @param string $name  Nombre.
 * @param string $class Clase.
 */
function pueblo_the_icon( $name, $class = '' ) {
	echo pueblo_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG controlado.
}

/**
 * Marca del tema.
 *
 * @param bool $light Variante clara.
 */
function pueblo_brand( $light = false ) {
	$tag      = $light ? 'span' : 'a';
	$custom   = ! $light && has_custom_logo();
	$class    = 'brand' . ( $custom ? '' : ' brand--official' ) . ( $light ? ' brand-light' : '' );
	$href     = $light ? '' : ' href="' . esc_url( home_url( '/' ) ) . '"';
	$label    = $light ? '' : ' aria-label="' . esc_attr__( 'Pueblo y Educación, inicio', 'pueblo-2027' ) . '"';
	?>
	<<?php echo $tag; // phpcs:ignore ?> class="<?php echo esc_attr( $class ); ?>"<?php echo $href; // phpcs:ignore ?><?php echo $label; // phpcs:ignore ?>>
		<?php if ( $custom ) : ?>
			<span class="brand-logo"><?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'brand-logo-img', 'alt' => get_bloginfo( 'name' ) ) ); ?></span>
		<?php elseif ( $light ) : ?>
			<img class="brand-logo-img brand-logo-img--footer" src="<?php echo esc_url( PUEBLO_URI . '/assets/img/logo-light.svg' ); ?>" alt="<?php esc_attr_e( 'Editorial Pueblo y Educación', 'pueblo-2027' ); ?>" width="200" height="47" loading="lazy" decoding="async">
		<?php else : ?>
			<picture class="brand-lockup">
				<source media="(max-width: 720px)" srcset="<?php echo esc_url( PUEBLO_URI . '/assets/img/logo-stacked.svg' ); ?>">
				<img class="brand-logo-img brand-logo-img--header" src="<?php echo esc_url( PUEBLO_URI . '/assets/img/logo.svg' ); ?>" alt="" width="203" height="48" fetchpriority="high" decoding="async">
			</picture>
		<?php endif; ?>
	</<?php echo $tag; // phpcs:ignore ?>>
	<?php
}

/**
 * Datos de la imagen principal de portada.
 *
 * @return array
 */
function pueblo_hero_image_urls() {
	$id = (int) pueblo_mod( 'pueblo_hero_image' );

	if ( $id > 0 ) {
		$src = wp_get_attachment_image_url( $id, 'pueblo-hero' );
		if ( ! $src ) {
			$src = wp_get_attachment_image_url( $id, 'full' );
		}
		$meta = wp_get_attachment_metadata( $id );
		$alt  = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );

		return array(
			'src'      => $src,
			'srcset'   => (string) wp_get_attachment_image_srcset( $id, 'pueblo-hero' ),
			'fallback' => $src,
			'width'    => isset( $meta['width'] ) ? (int) $meta['width'] : 1024,
			'height'   => isset( $meta['height'] ) ? (int) $meta['height'] : 1280,
			'alt'      => $alt ? $alt : pueblo_mod( 'pueblo_hero_image_alt' ),
			'is_local' => false,
		);
	}

	$base = PUEBLO_URI . '/assets/img/hero';

	return array(
		'src'      => $base . '-1024.webp',
		'srcset'   => $base . '-640.webp 640w, ' . $base . '-1024.webp 1024w',
		'fallback' => $base . '-1024.jpg',
		'alt'      => pueblo_mod( 'pueblo_hero_image_alt' ),
		'width'    => 1024,
		'height'   => 1280,
		'is_local' => true,
	);
}

/**
 * URL del catálogo.
 *
 * @return string
 */
function pueblo_catalog_url() {
	$custom = pueblo_mod( 'pueblo_catalog_url' );
	$url    = $custom ? $custom : pueblo_catalog_base_url() . '/';

	return apply_filters( 'pueblo_catalog_url', $url );
}

/**
 * URL de «La editorial».
 *
 * @return string
 */
function pueblo_about_url() {
	$custom = pueblo_mod( 'pueblo_manifesto_url' );
	if ( $custom ) {
		return $custom;
	}

	foreach ( array( 'la-editorial', 'nosotros', 'editorial', 'quienes-somos' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post ) {
			return get_permalink( $page );
		}
	}

	return home_url( '/#nosotros' );
}

/**
 * URL de contacto.
 *
 * @return string
 */
function pueblo_contact_url() {
	$custom = pueblo_mod( 'pueblo_contact_url' );
	if ( $custom ) {
		return $custom;
	}

	foreach ( array( 'contacto', 'contact-2', 'contact', 'estamos-aqui' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post ) {
			return get_permalink( $page );
		}
	}

	$email = pueblo_mod( 'pueblo_email' );
	return $email ? 'mailto:' . $email : home_url( '/contacto/' );
}

/**
 * URL de Voces y saberes.
 *
 * @return string
 */
function pueblo_journal_url() {
	$custom = pueblo_mod( 'pueblo_journal_url' );
	if ( $custom ) {
		return $custom;
	}

	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id > 0 ) {
		return get_permalink( $page_id );
	}

	return home_url( '/voces-y-saberes/' );
}

/**
 * URL de la política de privacidad.
 *
 * @return string
 */
function pueblo_privacy_url() {
	$custom = pueblo_mod( 'pueblo_privacy_url' );
	if ( $custom ) {
		return $custom;
	}

	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $privacy_id > 0 ) {
		return get_permalink( $privacy_id );
	}

	foreach ( array( 'politica-de-privacidad', 'privacidad' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post ) {
			return get_permalink( $page );
		}
	}

	return '';
}

/**
 * Redes sociales configuradas.
 *
 * @return array
 */
function pueblo_social_links() {
	$networks = array(
		'facebook'  => array( 'label' => 'Facebook', 'icon' => 'facebook' ),
		'instagram' => array( 'label' => 'Instagram', 'icon' => 'instagram' ),
		'x'         => array( 'label' => 'X', 'icon' => 'x' ),
		'youtube'   => array( 'label' => 'YouTube', 'icon' => 'youtube' ),
		'linkedin'  => array( 'label' => 'LinkedIn', 'icon' => 'linkedin' ),
	);

	$links = array();
	foreach ( $networks as $key => $network ) {
		$url = pueblo_mod( 'pueblo_' . $key );
		if ( ! $url ) {
			continue;
		}
		$links[] = array(
			'url'   => $url,
			'label' => $network['label'],
			'icon'  => $network['icon'],
		);
	}

	return $links;
}

/**
 * Imprime los enlaces a redes sociales con el icono de cada red.
 *
 * @param string $class Clase CSS adicional.
 */
function pueblo_social_icons( $class = '' ) {
	$links = pueblo_social_links();

	if ( empty( $links ) ) {
		return;
	}

	$classes = trim( 'social-links ' . $class );
	echo '<div class="' . esc_attr( $classes ) . '">';
	foreach ( $links as $social ) {
		echo '<a class="social-link" href="' . esc_url( $social['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $social['label'] ) . '" title="' . esc_attr( $social['label'] ) . '">';
		pueblo_the_icon( $social['icon'] );
		echo '</a>';
	}
	echo '</div>';
}

/**
 * Imprime un encabezado de sección.
 *
 * @param string $eyebrow Antetítulo.
 * @param string $title   Titular.
 * @param string $accent  Titular en cursiva.
 * @param string $text    Entradilla.
 */
function pueblo_section_heading( $eyebrow, $title, $accent, $text = '' ) {
	?>
	<div class="section-heading">
		<div>
			<?php if ( $eyebrow ) : ?>
				<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $title ); ?><br><em><?php echo esc_html( $accent ); ?></em></h2>
		</div>
		<?php if ( $text ) : ?>
			<p><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Paleta para portadas generadas.
 *
 * @param int $index Índice.
 * @return array
 */
function pueblo_cover_palette( $index ) {
	$palettes = array(
		array( '#2278aa', '#93c3ce' ),
		array( '#33435e', '#aebdc8' ),
		array( '#1b668e', '#c6d8df' ),
		array( '#52677c', '#82afc2' ),
	);

	return $palettes[ $index % count( $palettes ) ];
}

/**
 * Primera palabra de un título para la portada generada.
 *
 * @param string $title Título.
 * @return string
 */
function pueblo_cover_word( $title ) {
	$words = preg_split( '/\s+/u', wp_strip_all_tags( $title ) );
	$word  = isset( $words[0] ) ? $words[0] : $title;

	return mb_strimwidth( $word, 0, 14, '…' );
}

/**
 * Tarjeta de libro (producto WooCommerce).
 *
 * @param WC_Product $product Producto.
 * @param int        $index   Índice.
 */
function pueblo_book_card( $product, $index = 0 ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'get_permalink' ) ) {
		return;
	}

	$title    = $product->get_name();
	$url      = $product->get_permalink();
	$image_id = (int) $product->get_image_id();
	$terms    = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
	$category = ! empty( $terms ) ? $terms[0] : __( 'Catálogo', 'pueblo-2027' );
	$palette  = pueblo_cover_palette( $index );
	?>
	<article class="book-card">
		<a class="book-visual" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( $image_id ) : ?>
				<?php
				echo wp_get_attachment_image(
					$image_id,
					'pueblo-cover',
					false,
					array(
						'class'    => 'book-image',
						'alt'      => '',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			<?php else : ?>
				<span class="book-cover cover-<?php echo (int) ( $index % 4 ); ?>" style="--cover:<?php echo esc_attr( $palette[0] ); ?>;--accent:<?php echo esc_attr( $palette[1] ); ?>">
					<small>PUEBLO Y EDUCACIÓN</small>
					<span><?php echo esc_html( pueblo_cover_word( $title ) ); ?></span>
					<i></i>
				</span>
			<?php endif; ?>
		</a>
		<div class="book-meta">
			<div>
				<span><?php echo esc_html( $category ); ?></span>
				<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h3>
			</div>
			<a class="book-arrow" href="<?php echo esc_url( $url ); ?>" aria-hidden="true" tabindex="-1">
				<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
			</a>
		</div>
	</article>
	<?php
}

/**
 * Tarjeta de artículo.
 *
 * @param bool $featured Destacado.
 */
function pueblo_post_card( $featured = false ) {
	$post_id  = get_the_ID();
	$url      = get_permalink( $post_id );
	$category = pueblo_post_category( $post_id );
	$date     = get_the_date( 'd.m.Y', $post_id );
	$iso      = get_the_date( 'c', $post_id );
	?>
	<article class="article-card<?php echo $featured ? ' featured' : ''; ?>">
		<a class="article-image" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php
				echo get_the_post_thumbnail(
					$post_id,
					$featured ? 'pueblo-wide' : 'pueblo-card',
					array(
						'alt'      => '',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			<?php else : ?>
				<span class="article-placeholder" aria-hidden="true"><?php echo pueblo_icon( 'edit' ); // phpcs:ignore ?></span>
			<?php endif; ?>
		</a>
		<div class="article-info">
			<div>
				<span><?php echo esc_html( $category ); ?></span>
				<time datetime="<?php echo esc_attr( $iso ); ?>"><?php echo esc_html( $date ); ?></time>
			</div>
			<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
			<a class="article-arrow" href="<?php echo esc_url( $url ); ?>" aria-hidden="true" tabindex="-1">
				<?php pueblo_the_icon( 'arrow' ); ?>
			</a>
		</div>
	</article>
	<?php
}

/**
 * Categoría principal de una entrada.
 *
 * @param int $post_id ID.
 * @return string
 */
function pueblo_post_category( $post_id ) {
	$categories = get_the_category( $post_id );
	if ( empty( $categories ) ) {
		return __( 'Voces y saberes', 'pueblo-2027' );
	}

	return $categories[0]->name;
}

/**
 * Tiempo de lectura estimado.
 *
 * @param int $post_id ID.
 * @return string
 */
function pueblo_reading_time( $post_id ) {
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	$minutes = max( 1, (int) ceil( $words / 220 ) );

	return sprintf(
		/* translators: %d: minutos. */
		_n( '%d min de lectura', '%d min de lectura', $minutes, 'pueblo-2027' ),
		$minutes
	);
}

/**
 * Paginación editorial.
 */
function pueblo_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => pueblo_icon( 'arrow' ) . '<span>' . esc_html__( 'Anterior', 'pueblo-2027' ) . '</span>',
			'next_text'          => '<span>' . esc_html__( 'Siguiente', 'pueblo-2027' ) . '</span>' . pueblo_icon( 'arrow' ),
			'screen_reader_text' => esc_html__( 'Navegación de páginas', 'pueblo-2027' ),
			'class'              => 'pagination',
		)
	);
}

/**
 * Enlace al carrito cuando WooCommerce está activo.
 */
function pueblo_cart_link() {
	if ( ! function_exists( 'wc_get_cart_url' ) ) {
		return;
	}

	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	?>
	<a class="cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Ver carrito', 'pueblo-2027' ); ?>">
		<?php pueblo_the_icon( 'cart' ); ?>
		<?php if ( $count > 0 ) : ?>
			<span class="cart-count" aria-hidden="true"><?php echo (int) $count; ?></span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Servicios por defecto cuando el CPT aún no tiene contenido.
 *
 * @return array
 */
function pueblo_service_defaults() {
	return array(
		array(
			'title'  => __( 'Edición y diseño', 'pueblo-2027' ),
			'text'   => __( 'Del manuscrito al libro: edición, corrección, diseño y composición de textos y materiales didácticos.', 'pueblo-2027' ),
			'icon'   => 'edit',
			'url'    => '',
			'points' => array(
				__( 'Libros de texto y materiales docentes', 'pueblo-2027' ),
				__( 'Corrección, edición y puesta en página', 'pueblo-2027' ),
			),
		),
		array(
			'title'  => __( 'Ilustración', 'pueblo-2027' ),
			'text'   => __( 'Portadas, ilustraciones y materiales gráficos para libros, revistas y folletos.', 'pueblo-2027' ),
			'icon'   => 'illustration',
			'url'    => '',
			'points' => array(
				__( 'Portadas e ilustración editorial', 'pueblo-2027' ),
				__( 'Revistas, folletos y materiales gráficos', 'pueblo-2027' ),
			),
		),
		array(
			'title'  => __( 'Impresión', 'pueblo-2027' ),
			'text'   => __( 'Impresión, acabado y encuadernación de publicaciones y materiales promocionales.', 'pueblo-2027' ),
			'icon'   => 'print',
			'url'    => '',
			'points' => array(
				__( 'Libros y folletos', 'pueblo-2027' ),
				__( 'Acabado y encuadernación', 'pueblo-2027' ),
			),
		),
		array(
			'title'  => __( 'Contenidos digitales', 'pueblo-2027' ),
			'text'   => __( 'Ebooks, audiolibros y recursos digitales para nuevas formas de enseñar y leer.', 'pueblo-2027' ),
			'icon'   => 'digital',
			'url'    => '',
			'points' => array(
				__( 'PDF, EPUB y audiolibros', 'pueblo-2027' ),
				__( 'Recursos para docentes y estudiantes', 'pueblo-2027' ),
			),
		),
		array(
			'title'  => __( 'Comercio exterior', 'pueblo-2027' ),
			'text'   => __( 'Derechos de autores cubanos y servicios editoriales para proyectos internacionales.', 'pueblo-2027' ),
			'icon'   => 'globe',
			'url'    => '',
			'points' => array(
				__( 'Comercialización de derechos', 'pueblo-2027' ),
				__( 'Proyectos editoriales en el exterior', 'pueblo-2027' ),
			),
		),
	);
}

/**
 * Pilares que acompañan el relato de la editorial en portada.
 *
 * @return array
 */
function pueblo_manifesto_pillars() {
	$pillars = array(
		array(
			'label' => __( 'Oficio editorial', 'pueblo-2027' ),
			'text'  => __( 'Redacción, corrección, ilustración, diseño y composición; impresión y acabado para parte de nuestra producción.', 'pueblo-2027' ),
		),
		array(
			'label' => __( 'Compromiso educativo', 'pueblo-2027' ),
			'text'  => __( 'Libros de texto y materiales del programa «Yo, sí puedo», junto al Ministerio de Educación y el Instituto Central de Ciencias Pedagógicas.', 'pueblo-2027' ),
		),
		array(
			'label' => __( 'Mirada internacional', 'pueblo-2027' ),
			'text'  => __( 'Derechos de autores cubanos, servicios editoriales y poligráficos, y colaboración en América Latina, el Caribe y África.', 'pueblo-2027' ),
		),
	);

	return apply_filters( 'pueblo_manifesto_pillars', $pillars );
}

/**
 * Lista de servicios: CPT si existe, valores del diseño si no.
 *
 * @return array
 */
function pueblo_services() {
	$items = array();

	$query = new WP_Query(
		array(
			'post_type'           => 'servicio',
			'posts_per_page'      => 6,
			'orderby'             => 'menu_order',
			'order'               => 'ASC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$icon       = (string) get_post_meta( get_the_ID(), '_pueblo_icon', true );
			$custom_svg = (string) get_post_meta( get_the_ID(), '_pueblo_custom_svg', true );
			$url        = (string) get_post_meta( get_the_ID(), '_pueblo_url', true );
			$points     = get_post_meta( get_the_ID(), '_pueblo_points', true );
			$text       = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 22, '…' );

			if ( ! is_array( $points ) ) {
				$points = preg_split( '/\r\n|\r|\n/', (string) $points );
			}
			$points = array_filter( array_map( 'sanitize_text_field', $points ) );

			$items[] = array(
				'title'       => get_the_title(),
				'text'        => $text,
				'icon'        => $icon ? $icon : 'edit',
				'custom_svg'  => $custom_svg,
				'url'         => $url ? $url : pueblo_contact_url(),
				'points'      => array_values( $points ),
			);
		}
		wp_reset_postdata();
	}

	if ( empty( $items ) ) {
		$items = pueblo_service_defaults();
		foreach ( $items as &$item ) {
			$item['url'] = pueblo_contact_url();
		}
		unset( $item );
	}

	return $items;
}

/**
 * Menú principal con respaldo si no hay uno asignado.
 */
function pueblo_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-list',
				'fallback_cb'    => false,
				'depth'          => 2,
			)
		);
		return;
	}

	$links = array(
		array( 'label' => __( 'La editorial', 'pueblo-2027' ), 'url' => pueblo_about_url() ),
		array( 'label' => __( 'Catálogo', 'pueblo-2027' ), 'url' => pueblo_catalog_url() ),
		array( 'label' => __( 'Servicios', 'pueblo-2027' ), 'url' => is_front_page() ? '#servicios' : home_url( '/#servicios' ) ),
		array( 'label' => __( 'Ofertas de negocio', 'pueblo-2027' ), 'url' => pueblo_offer_archive_url() ),
		array( 'label' => __( 'Voces y saberes', 'pueblo-2027' ), 'url' => pueblo_journal_url() ),
	);

	echo '<ul class="nav-list">';
	foreach ( $links as $link ) {
		echo '<li><a href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Quita el estado «actual» a los enlaces de menú que apuntan a un ancla.
 *
 * Un enlace como /#servicios comparte la URL de la portada y WordPress lo
 * marca como página actual, subrayándolo de forma incorrecta.
 *
 * @param array   $classes Clases del elemento.
 * @param WP_Post $item    Elemento de menú.
 * @return array
 */
function pueblo_anchor_menu_classes( $classes, $item ) {
	if ( is_admin() || empty( $item->url ) || false === strpos( $item->url, '#' ) ) {
		return $classes;
	}

	return array_diff(
		$classes,
		array(
			'current-menu-item',
			'current_page_item',
			'current-menu-ancestor',
			'current-menu-parent',
			'current_page_parent',
			'current_page_ancestor',
		)
	);
}
add_filter( 'nav_menu_css_class', 'pueblo_anchor_menu_classes', 10, 2 );

/**
 * Quita aria-current de los enlaces de menú que apuntan a un ancla.
 *
 * @param array   $atts Atributos del enlace.
 * @param WP_Post $item Elemento de menú.
 * @return array
 */
function pueblo_anchor_menu_attributes( $atts, $item ) {
	if ( is_admin() || empty( $item->url ) || false === strpos( $item->url, '#' ) ) {
		return $atts;
	}

	unset( $atts['aria-current'] );

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'pueblo_anchor_menu_attributes', 10, 2 );

/**
 * Menú del pie con respaldo.
 *
 * @param string $location Ubicación.
 * @param array  $fallback Enlaces de respaldo.
 */
function pueblo_footer_menu( $location, $fallback = array() ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		return;
	}

	if ( empty( $fallback ) ) {
		return;
	}

	echo '<ul class="footer-menu">';
	foreach ( $fallback as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Imagen de archivo con respaldo.
 *
 * @param string $size Tamaño.
 */
function pueblo_thumbnail( $size = 'pueblo-card' ) {
	if ( has_post_thumbnail() ) {
		echo get_the_post_thumbnail(
			get_the_ID(),
			$size,
			array(
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
		return;
	}

	echo '<span class="article-placeholder" aria-hidden="true">' . pueblo_icon( 'edit' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG controlado.
}
