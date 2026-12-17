<?php
/**
 * Tarjeta de oferta de negocio.
 *
 * @package Pueblo_2027
 */

$pueblo_args = wp_parse_args(
	$args ?? array(),
	array(
		'index' => 0,
	)
);

$pueblo_offer_id       = get_the_ID();
$pueblo_offer_type     = pueblo_offer_type_label( $pueblo_offer_id );
$pueblo_offer_deadline = pueblo_offer_deadline( $pueblo_offer_id );
$pueblo_offer_excerpt  = wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22, '…' );
$pueblo_offer_label    = sprintf(
	/* translators: %s: offer title. */
	__( 'Ver oferta: %s', 'pueblo-2027' ),
	get_the_title()
);
?>
<article <?php post_class( 'offer-card' ); ?>>
	<a class="offer-card-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $pueblo_offer_label ); ?>">
		<div class="offer-card-top">
			<span class="offer-number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', (int) $pueblo_args['index'] + 1 ) ); ?></span>
			<span class="offer-type"><?php echo esc_html( $pueblo_offer_type ); ?></span>
		</div>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="offer-image">
				<?php
				echo get_the_post_thumbnail(
					$pueblo_offer_id,
					'pueblo-card',
					array(
						'alt'      => '',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<h3><?php the_title(); ?></h3>

		<?php if ( $pueblo_offer_excerpt ) : ?>
			<p class="offer-excerpt"><?php echo esc_html( $pueblo_offer_excerpt ); ?></p>
		<?php endif; ?>

		<div class="offer-meta">
			<span>
				<?php
				if ( $pueblo_offer_deadline ) {
					printf(
						/* translators: %s: deadline. */
						esc_html__( 'Vigente hasta %s', 'pueblo-2027' ),
						esc_html( $pueblo_offer_deadline )
					);
				} else {
					esc_html_e( 'Oferta abierta', 'pueblo-2027' );
				}
				?>
			</span>
			<span class="offer-arrow" aria-hidden="true"><?php pueblo_the_icon( 'arrow-diagonal' ); ?></span>
		</div>
	</a>
</article>
