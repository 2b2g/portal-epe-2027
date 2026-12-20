<?php
/**
 * Portada editorial.
 *
 * @package Pueblo_2027
 */

get_header();
?>
<main id="contenido">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/catalog' );
	get_template_part( 'template-parts/home/manifesto' );
	get_template_part( 'template-parts/home/innovation' );
	get_template_part( 'template-parts/home/services' );
	get_template_part( 'template-parts/home/offers' );
	get_template_part( 'template-parts/home/journal' );
	?>
	<?php get_template_part( 'template-parts/newsletter' ); ?>
</main>
<?php
get_footer();
