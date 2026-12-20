<?php
/**
 * Boletín.
 *
 * @package Pueblo_2027
 */

$pueblo_privacy = pueblo_privacy_url();
?>
<section class="newsletter" id="boletin" aria-labelledby="boletin-title">
	<span class="eyebrow light"><?php echo esc_html( pueblo_mod( 'pueblo_newsletter_eyebrow' ) ); ?></span>
	<h2 id="boletin-title">
		<?php echo esc_html( pueblo_mod( 'pueblo_newsletter_title' ) ); ?><br>
		<em><?php echo esc_html( pueblo_mod( 'pueblo_newsletter_accent' ) ); ?></em>
	</h2>
	<?php pueblo_newsletter_form(); ?>
	<small>
		<?php echo esc_html( pueblo_mod( 'pueblo_newsletter_note' ) ); ?>
		<?php if ( $pueblo_privacy ) : ?>
			<a href="<?php echo esc_url( $pueblo_privacy ); ?>"><?php esc_html_e( 'política de privacidad', 'pueblo-2027' ); ?>.</a>
		<?php endif; ?>
	</small>
</section>
