<?php
/**
 * Archivo principal.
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
			'eyebrow' => __( 'Archivo', 'pueblo-2027' ),
			'title'   => pueblo_archive_title(),
		)
	);
	?>
	<div class="archive-content">
		<?php get_template_part( 'template-parts/archive-loop', null, array( 'featured' => true ) ); ?>
	</div>
</main>
<?php
get_footer();
