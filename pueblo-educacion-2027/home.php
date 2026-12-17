<?php
/**
 * Voces y saberes.
 *
 * @package Pueblo_2027
 */

get_header();

$pueblo_page_id = (int) get_option( 'page_for_posts' );
$pueblo_intro   = $pueblo_page_id ? get_post_field( 'post_content', $pueblo_page_id ) : '';
?>
<main id="contenido" class="archive-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => __( 'Voces y saberes', 'pueblo-2027' ),
			'title'   => $pueblo_page_id ? get_the_title( $pueblo_page_id ) : __( 'Voces y saberes', 'pueblo-2027' ),
			'text'    => $pueblo_intro ? wp_kses_post( wpautop( $pueblo_intro ) ) : '<p>' . esc_html__( 'El blog donde tradición y futuro se encuentran: contenidos, tendencias y voces que transforman la educación.', 'pueblo-2027' ) . '</p>',
		)
	);
	?>
	<div class="archive-content">
		<?php get_template_part( 'template-parts/archive-loop' ); ?>
	</div>
</main>
<?php
get_footer();
