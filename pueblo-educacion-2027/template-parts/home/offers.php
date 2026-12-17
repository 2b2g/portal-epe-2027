<?php
/**
 * Portada: ofertas de negocio.
 *
 * @package Pueblo_2027
 */

$pueblo_limit = max( 1, (int) pueblo_mod( 'pueblo_offers_limit' ) );
$pueblo_offers = new WP_Query(
	array(
		'post_type'           => 'oferta',
		'posts_per_page'      => $pueblo_limit,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_query'          => array(
			'relation' => 'OR',
			'featured'  => array(
				'key'     => '_pueblo_offer_featured',
				'compare' => 'EXISTS',
			),
			'not_featured' => array(
				'key'     => '_pueblo_offer_featured',
				'compare' => 'NOT EXISTS',
			),
		),
		'orderby' => array(
			'featured'     => 'DESC',
			'date'         => 'DESC',
		),
	)
);

if ( ! $pueblo_offers->have_posts() ) {
	return;
}
?>
<section class="offers section" id="ofertas">
	<?php
	pueblo_section_heading(
		pueblo_mod( 'pueblo_offers_eyebrow' ),
		pueblo_mod( 'pueblo_offers_title' ),
		pueblo_mod( 'pueblo_offers_accent' ),
		pueblo_mod( 'pueblo_offers_text' )
	);
	?>
	<div class="offer-grid">
		<?php $pueblo_i = 0; ?>
		<?php while ( $pueblo_offers->have_posts() ) : ?>
			<?php
			$pueblo_offers->the_post();
			get_template_part( 'template-parts/offer-card', null, array( 'index' => $pueblo_i ) );
			$pueblo_i++;
			?>
		<?php endwhile; ?>
	</div>
	<div class="offers-more">
		<a class="text-link" href="<?php echo esc_url( pueblo_offer_archive_url() ); ?>">
			<?php echo esc_html( pueblo_mod( 'pueblo_offers_link' ) ); ?>
			<?php pueblo_the_icon( 'arrow' ); ?>
		</a>
	</div>
</section>
<?php
wp_reset_postdata();
