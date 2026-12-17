<?php
/**
 * Archivos de categorías, etiquetas y fechas.
 *
 * @package Pueblo_2027
 */

get_header();

$pueblo_description = pueblo_archive_description();
?>
<main id="contenido" class="archive-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => is_category() || is_tag() || is_tax() ? __( 'Voces y saberes', 'pueblo-2027' ) : __( 'Archivo', 'pueblo-2027' ),
			'title'   => pueblo_archive_title(),
			'text'    => $pueblo_description ? wp_kses_post( $pueblo_description ) : '',
		)
	);
	?>
	<div class="archive-content">
		<?php get_template_part( 'template-parts/archive-loop', null, array( 'featured' => true ) ); ?>
	</div>
</main>
<?php
get_footer();
