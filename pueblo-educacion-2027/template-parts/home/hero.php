<?php
/**
 * Portada: encabezado.
 *
 * @package Pueblo_2027
 */

$pueblo_image    = pueblo_hero_image_urls();
$pueblo_cta_url  = pueblo_mod( 'pueblo_hero_cta_url' ) ? pueblo_mod( 'pueblo_hero_cta_url' ) : pueblo_catalog_url();
$pueblo_alt_url  = pueblo_mod( 'pueblo_hero_alt_url' ) ? pueblo_mod( 'pueblo_hero_alt_url' ) : pueblo_about_url();
$pueblo_label    = pueblo_mod( 'pueblo_hero_label' );
$pueblo_eyebrow  = pueblo_mod( 'pueblo_hero_eyebrow' );
$pueblo_title    = pueblo_mod( 'pueblo_hero_title' );
$pueblo_accent   = pueblo_mod( 'pueblo_hero_accent' );
?>
<section class="hero">
	<div class="hero-copy">
		<?php if ( $pueblo_eyebrow ) : ?>
			<span class="eyebrow"><?php echo esc_html( $pueblo_eyebrow ); ?></span>
		<?php endif; ?>
		<h1>
			<?php echo esc_html( $pueblo_title ); ?><br>
			<em><?php echo esc_html( $pueblo_accent ); ?></em>
		</h1>
		<p><?php echo esc_html( pueblo_mod( 'pueblo_hero_text' ) ); ?></p>

		<div class="hero-actions">
			<?php if ( pueblo_mod( 'pueblo_hero_cta_label' ) ) : ?>
				<a class="primary-button" href="<?php echo esc_url( $pueblo_cta_url ); ?>">
					<?php echo esc_html( pueblo_mod( 'pueblo_hero_cta_label' ) ); ?>
					<?php pueblo_the_icon( 'arrow' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( pueblo_mod( 'pueblo_hero_alt_label' ) ) : ?>
				<a class="text-link" href="<?php echo esc_url( $pueblo_alt_url ); ?>">
					<?php echo esc_html( pueblo_mod( 'pueblo_hero_alt_label' ) ); ?>
					<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<div class="hero-social">
			<span class="hero-social-label"><?php esc_html_e( 'Síguenos', 'pueblo-2027' ); ?></span>
			<?php pueblo_social_icons(); ?>
		</div>

		<div class="hero-stats">
			<?php for ( $pueblo_i = 1; $pueblo_i <= 3; $pueblo_i++ ) : ?>
				<?php if ( pueblo_mod( 'pueblo_stat_' . $pueblo_i . '_value' ) ) : ?>
					<span>
						<strong><?php echo esc_html( pueblo_mod( 'pueblo_stat_' . $pueblo_i . '_value' ) ); ?></strong>
						<small><?php echo esc_html( pueblo_mod( 'pueblo_stat_' . $pueblo_i . '_label' ) ); ?></small>
					</span>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</div>

	<div class="hero-art">
		<div class="hero-image-wrap">
			<?php if ( ! empty( $pueblo_image['is_local'] ) ) : ?>
				<picture>
					<source type="image/webp" srcset="<?php echo esc_attr( $pueblo_image['srcset'] ); ?>" sizes="(max-width: 720px) 92vw, (max-width: 1000px) 43vw, 515px">
					<img src="<?php echo esc_url( $pueblo_image['fallback'] ); ?>" alt="<?php echo esc_attr( $pueblo_image['alt'] ); ?>" width="<?php echo (int) $pueblo_image['width']; ?>" height="<?php echo (int) $pueblo_image['height']; ?>" fetchpriority="high" decoding="async">
				</picture>
			<?php else : ?>
				<img src="<?php echo esc_url( $pueblo_image['src'] ); ?>" <?php echo $pueblo_image['srcset'] ? 'srcset="' . esc_attr( $pueblo_image['srcset'] ) . '"' : ''; ?> sizes="(max-width: 720px) 92vw, (max-width: 1000px) 43vw, 515px" alt="<?php echo esc_attr( $pueblo_image['alt'] ); ?>" width="<?php echo (int) $pueblo_image['width']; ?>" height="<?php echo (int) $pueblo_image['height']; ?>" fetchpriority="high" decoding="async">
			<?php endif; ?>
			<?php if ( $pueblo_label ) : ?>
				<span class="image-label"><?php echo nl2br( esc_html( $pueblo_label ) ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( pueblo_mod( 'pueblo_hero_note' ) ) : ?>
			<div class="vertical-note"><?php echo esc_html( pueblo_mod( 'pueblo_hero_note' ) ); ?></div>
		<?php endif; ?>
	</div>
</section>
