<?php
/**
 * Página no encontrada.
 *
 * @package Pueblo_2027
 */

get_header();
?>
<main id="contenido" class="error-main">
	<div class="error-inner">
		<span class="eyebrow"><?php esc_html_e( 'Error 404', 'pueblo-2027' ); ?></span>
		<h1><?php esc_html_e( 'Esta página se', 'pueblo-2027' ); ?> <br><em><?php esc_html_e( 'perdió entre las páginas.', 'pueblo-2027' ); ?></em></h1>
		<p><?php esc_html_e( 'Puede que el enlace haya cambiado o que el contenido ya no esté disponible. Te ayudamos a volver al camino.', 'pueblo-2027' ); ?></p>
		<div class="error-actions">
			<a class="primary-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ir a la portada', 'pueblo-2027' ); ?> <?php pueblo_the_icon( 'arrow' ); ?></a>
			<a class="text-link" href="<?php echo esc_url( pueblo_catalog_url() ); ?>"><?php esc_html_e( 'Explorar el catálogo', 'pueblo-2027' ); ?> <?php pueblo_the_icon( 'arrow-diagonal' ); ?></a>
		</div>
		<div class="error-search"><?php get_search_form(); ?></div>
	</div>
</main>
<?php
get_footer();
