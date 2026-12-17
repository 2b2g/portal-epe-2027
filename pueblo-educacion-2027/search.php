<?php
/**
 * Resultados de búsqueda.
 *
 * @package Pueblo_2027
 */

get_header();
?>
<main id="contenido" class="archive-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => __( 'Búsqueda', 'pueblo-2027' ),
			'title'   => sprintf( __( 'Resultados para «%s»', 'pueblo-2027' ), get_search_query() ),
			'text'    => '<p>' . esc_html( sprintf( _n( '%s coincidencia', '%s coincidencias', (int) $wp_query->found_posts, 'pueblo-2027' ), number_format_i18n( (int) $wp_query->found_posts ) ) ) . '</p>',
		)
	);
	?>
	<div class="archive-content">
		<div class="search-again"><?php get_search_form(); ?></div>
		<?php
		get_template_part(
			'template-parts/archive-loop',
			null,
			array(
				'featured' => false,
				'empty'    => __( 'No encontramos resultados. Prueba con otras palabras.', 'pueblo-2027' ),
			)
		);
		?>
	</div>
</main>
<?php
get_footer();
