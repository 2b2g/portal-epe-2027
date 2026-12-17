<?php
/**
 * Portada: servicios (carousel).
 *
 * @package Pueblo_2027
 */

$pueblo_services = pueblo_services();
$pueblo_count    = count( $pueblo_services );
?>
<section class="services section" id="servicios">
	<?php
	pueblo_section_heading(
		pueblo_mod( 'pueblo_services_eyebrow' ),
		pueblo_mod( 'pueblo_services_title' ),
		pueblo_mod( 'pueblo_services_accent' ),
		pueblo_mod( 'pueblo_services_text' )
	);
	?>

	<div class="services-carousel" data-services-carousel
		data-services-autoplay="<?php echo esc_attr( pueblo_mod( 'pueblo_services_autoplay' ) ); ?>"
		data-services-autoplay-interval="<?php echo esc_attr( pueblo_mod( 'pueblo_services_autoplay_interval' ) ); ?>"
		data-services-show-arrows="<?php echo esc_attr( pueblo_mod( 'pueblo_services_show_arrows' ) ); ?>"
		data-services-show-dots="<?php echo esc_attr( pueblo_mod( 'pueblo_services_show_dots' ) ); ?>">
		<button class="services-carousel__nav services-carousel__nav--prev" type="button" data-services-prev aria-label="<?php esc_attr_e( 'Servicio anterior', 'pueblo-2027' ); ?>" aria-disabled="true" disabled>
			<?php pueblo_the_icon( 'chevron-left' ); ?>
			<span class="visually-hidden"><?php esc_html_e( 'Anterior', 'pueblo-2027' ); ?></span>
		</button>

		<div class="services-carousel__viewport">
			<div class="services-carousel__track" data-services-track role="list" aria-label="<?php esc_attr_e( 'Nuestros servicios', 'pueblo-2027' ); ?>">
				<?php foreach ( $pueblo_services as $pueblo_index => $pueblo_service ) : ?>
					<article class="services-carousel__slide" data-services-slide role="listitem" aria-hidden="true" tabindex="-1">
						<div class="service-card">
							<span class="service-card__number"><?php echo esc_html( sprintf( '%02d', $pueblo_index + 1 ) ); ?></span>
							<div class="service-card__icon"><?php echo pueblo_icon( $pueblo_service['icon'], 'service-svg', $pueblo_service['custom_svg'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG controlado. ?></div>
							<h3 class="service-card__title"><?php echo esc_html( $pueblo_service['title'] ); ?></h3>
							<div class="service-card__copy">
								<p><?php echo esc_html( $pueblo_service['text'] ); ?></p>
								<?php if ( ! empty( $pueblo_service['points'] ) ) : ?>
									<ul class="service-card__points">
										<?php foreach ( $pueblo_service['points'] as $pueblo_point ) : ?>
											<li><?php echo esc_html( $pueblo_point ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
							<a class="service-card__link" href="<?php echo esc_url( $pueblo_service['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Conocer más sobre %s', 'pueblo-2027' ), $pueblo_service['title'] ) ); ?>">
								<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<button class="services-carousel__nav services-carousel__nav--next" type="button" data-services-next aria-label="<?php esc_attr_e( 'Servicio siguiente', 'pueblo-2027' ); ?>">
			<?php pueblo_the_icon( 'chevron-right' ); ?>
			<span class="visually-hidden"><?php esc_html_e( 'Siguiente', 'pueblo-2027' ); ?></span>
		</button>

		<div class="services-carousel__dots" data-services-dots role="tablist" aria-label="<?php esc_attr_e( 'Navegación de servicios', 'pueblo-2027' ); ?>"></div>
	</div>

	<div class="service-note">
		<p><?php esc_html_e( 'También forman parte de nuestro trabajo la venta mayorista, la exportación de publicaciones y la revista Educación.', 'pueblo-2027' ); ?></p>
		<a class="text-link" href="<?php echo esc_url( pueblo_contact_url() ); ?>">
			<?php esc_html_e( 'Hablemos de tu proyecto', 'pueblo-2027' ); ?>
			<?php pueblo_the_icon( 'arrow' ); ?>
		</a>
	</div>
</section>