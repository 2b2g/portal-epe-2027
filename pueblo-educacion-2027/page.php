<?php
/**
 * Página.
 *
 * @package Pueblo_2027
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pueblo_is_woo    = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
	$pueblo_is_elementor = class_exists( '\Elementor\Plugin' ) && 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
	?>
	<main id="contenido" class="page-main<?php echo $pueblo_is_woo ? ' woo-page' : ''; ?>">
		<?php
		if ( ! $pueblo_is_woo && ! $pueblo_is_elementor ) {
			get_template_part(
				'template-parts/page-hero',
				null,
				array(
					'eyebrow' => __( 'Editorial Pueblo y Educación', 'pueblo-2027' ),
					'title'   => get_the_title(),
				)
			);
		}
		?>
		<div class="page-content<?php echo $pueblo_is_elementor ? ' is-elementor' : ' prose'; ?><?php echo $pueblo_is_woo ? ' woo-content' : ''; ?>">
			<?php if ( $pueblo_is_woo ) : ?>
				<h1 class="woo-page-title"><?php the_title(); ?></h1>
			<?php endif; ?>
			<?php the_content(); ?>
		</div>
	</main>
	<?php
endwhile;

get_footer();
