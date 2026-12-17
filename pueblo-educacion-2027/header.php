<?php
/**
 * Cabecera del sitio.
 *
 * @package Pueblo_2027
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#contenido"><?php esc_html_e( 'Saltar al contenido', 'pueblo-2027' ); ?></a>

<header class="site-header" id="inicio">
	<div class="header-inner">
		<?php pueblo_brand(); ?>

		<nav class="main-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Navegación principal', 'pueblo-2027' ); ?>">
			<?php pueblo_primary_menu(); ?>
		</nav>

		<div class="header-actions">
			<?php if ( function_exists( 'WC' ) && WC()->cart && WC()->cart->get_cart_contents_count() > 0 ) : ?>
				<div class="header-cart"><?php pueblo_cart_link(); ?></div>
			<?php endif; ?>
			<button class="icon-button search-toggle" type="button" aria-expanded="false" aria-controls="site-search-panel" aria-label="<?php esc_attr_e( 'Buscar', 'pueblo-2027' ); ?>">
				<?php pueblo_the_icon( 'search' ); ?>
			</button>
			<a class="contact-link" href="<?php echo esc_url( pueblo_contact_url() ); ?>">
				<?php esc_html_e( 'Contáctanos', 'pueblo-2027' ); ?>
				<?php pueblo_the_icon( 'arrow' ); ?>
			</a>
			<button class="menu-button" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Abrir menú', 'pueblo-2027' ); ?>">
				<span></span>
				<span></span>
			</button>
		</div>
	</div>

	<div class="search-panel" id="site-search-panel" hidden>
		<form class="search-panel-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="site-search"><?php esc_html_e( '¿Qué deseas encontrar?', 'pueblo-2027' ); ?></label>
			<div>
				<input id="site-search" name="s" type="search" placeholder="<?php esc_attr_e( 'Libros, autores, recursos…', 'pueblo-2027' ); ?>" autocomplete="off">
				<button type="submit" aria-label="<?php esc_attr_e( 'Enviar búsqueda', 'pueblo-2027' ); ?>">
					<?php pueblo_the_icon( 'arrow' ); ?>
				</button>
			</div>
		</form>
		<button class="search-close" type="button" aria-label="<?php esc_attr_e( 'Cerrar búsqueda', 'pueblo-2027' ); ?>">
			<?php esc_html_e( 'Cerrar', 'pueblo-2027' ); ?>
		</button>
	</div>
</header>
