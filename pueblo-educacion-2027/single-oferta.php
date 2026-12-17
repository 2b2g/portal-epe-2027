<?php
/**
 * Ficha de una oferta de negocio.
 *
 * @package Pueblo_2027
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pueblo_offer_id       = get_the_ID();
	$pueblo_offer_deadline = pueblo_offer_deadline( $pueblo_offer_id );
	$pueblo_offer_cta_url  = pueblo_offer_cta_url( $pueblo_offer_id );
	$pueblo_offer_cta      = pueblo_offer_cta_label( $pueblo_offer_id );
	?>
	<main id="contenido" class="single-main offer-single">
		<article <?php post_class( 'single-article offer-article' ); ?>>
			<header class="article-header offer-header">
				<div class="article-kicker">
					<a href="<?php echo esc_url( pueblo_offer_archive_url() ); ?>"><?php esc_html_e( 'Ofertas de negocio', 'pueblo-2027' ); ?></a>
					<span><?php echo esc_html( pueblo_offer_type_label( $pueblo_offer_id ) ); ?></span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time>
				</div>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="article-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-cover offer-cover">
					<?php
					echo get_the_post_thumbnail(
						$pueblo_offer_id,
						'pueblo-wide',
						array(
							'fetchpriority' => 'high',
							'decoding'      => 'async',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<div class="offer-layout">
				<div class="article-body prose offer-body">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Páginas:', 'pueblo-2027' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<aside class="offer-aside">
					<div class="offer-cta">
						<span class="eyebrow"><?php esc_html_e( 'Hablemos', 'pueblo-2027' ); ?></span>
						<h2><?php esc_html_e( '¿Te interesa esta oferta?', 'pueblo-2027' ); ?></h2>
						<?php if ( $pueblo_offer_deadline ) : ?>
							<p class="offer-deadline">
								<?php
								printf(
									/* translators: %s: deadline. */
									esc_html__( 'Vigente hasta el %s', 'pueblo-2027' ),
									esc_html( $pueblo_offer_deadline )
								);
								?>
							</p>
						<?php endif; ?>
						<a class="primary-button" href="<?php echo esc_url( $pueblo_offer_cta_url ); ?>">
							<?php echo esc_html( $pueblo_offer_cta ); ?>
							<?php pueblo_the_icon( 'arrow' ); ?>
						</a>
						<p class="offer-cta-note"><?php esc_html_e( 'Cuéntanos sobre tu proyecto y te responderemos con las condiciones de la oferta.', 'pueblo-2027' ); ?></p>
					</div>

					<a class="text-link offer-back" href="<?php echo esc_url( pueblo_offer_archive_url() ); ?>">
						<?php pueblo_the_icon( 'arrow' ); ?>
						<?php esc_html_e( 'Volver a todas las ofertas', 'pueblo-2027' ); ?>
					</a>
				</aside>
			</div>
		</article>
	</main>
	<?php
endwhile;

get_footer();
