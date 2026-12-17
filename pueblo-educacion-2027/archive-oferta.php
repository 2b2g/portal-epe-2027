<?php
/**
 * Archivo de ofertas de negocio.
 *
 * @package Pueblo_2027
 */

get_header();
?>
<main id="contenido" class="archive-main offers-archive">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => __( 'Oportunidades de negocio', 'pueblo-2027' ),
			'title'   => __( 'Ofertas de negocio', 'pueblo-2027' ),
			'text'    => pueblo_mod( 'pueblo_offers_text' ),
			'class'   => 'offers-hero',
		)
	);
	?>
	<div class="archive-content offers-archive-content">
		<?php if ( have_posts() ) : ?>
			<div class="offer-grid offer-grid--archive">
				<?php $pueblo_i = 0; ?>
				<?php while ( have_posts() ) : ?>
					<?php
					the_post();
					get_template_part( 'template-parts/offer-card', null, array( 'index' => $pueblo_i ) );
					$pueblo_i++;
					?>
				<?php endwhile; ?>
			</div>
			<?php pueblo_pagination(); ?>
		<?php else : ?>
			<div class="archive-empty offers-empty">
				<span class="eyebrow"><?php esc_html_e( 'Nuevas oportunidades', 'pueblo-2027' ); ?></span>
				<p><?php esc_html_e( 'No hay ofertas publicadas en este momento. Escríbenos y cuéntanos qué tipo de colaboración buscas.', 'pueblo-2027' ); ?></p>
				<a class="outline-button" href="<?php echo esc_url( pueblo_contact_url() ); ?>">
					<?php esc_html_e( 'Hablar con la editorial', 'pueblo-2027' ); ?>
					<?php pueblo_the_icon( 'arrow' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
