<?php
/**
 * Formulario de búsqueda.
 *
 * @package Pueblo_2027
 */

$pueblo_search_id = wp_unique_id( 'search-' );
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="<?php echo esc_attr( $pueblo_search_id ); ?>"><?php esc_html_e( 'Buscar en el sitio', 'pueblo-2027' ); ?></label>
	<input id="<?php echo esc_attr( $pueblo_search_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Buscar…', 'pueblo-2027' ); ?>">
	<button type="submit" aria-label="<?php esc_attr_e( 'Buscar', 'pueblo-2027' ); ?>"><?php pueblo_the_icon( 'search' ); ?></button>
</form>
