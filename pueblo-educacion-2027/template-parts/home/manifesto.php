<?php
/**
 * Portada: propósito editorial.
 *
 * @package Pueblo_2027
 */

$pueblo_manifesto_url = pueblo_mod( 'pueblo_manifesto_url' ) ? pueblo_mod( 'pueblo_manifesto_url' ) : pueblo_about_url();
?>
<section class="manifesto" id="nosotros">
	<div class="manifesto-title">
		<?php if ( pueblo_mod( 'pueblo_manifesto_eyebrow' ) ) : ?>
			<span class="eyebrow light"><?php echo esc_html( pueblo_mod( 'pueblo_manifesto_eyebrow' ) ); ?></span>
		<?php endif; ?>
		<h2>
			<?php echo esc_html( pueblo_mod( 'pueblo_manifesto_title' ) ); ?><br>
			<em><?php echo esc_html( pueblo_mod( 'pueblo_manifesto_accent' ) ); ?></em><br>
			<?php echo esc_html( pueblo_mod( 'pueblo_manifesto_title_2' ) ); ?>
		</h2>
	</div>
	<div class="manifesto-copy">
		<p><?php echo esc_html( pueblo_mod( 'pueblo_manifesto_lead' ) ); ?></p>
		<p><?php echo esc_html( pueblo_mod( 'pueblo_manifesto_text' ) ); ?></p>
		<?php if ( pueblo_mod( 'pueblo_manifesto_link' ) ) : ?>
			<a href="<?php echo esc_url( $pueblo_manifesto_url ); ?>">
				<?php echo esc_html( pueblo_mod( 'pueblo_manifesto_link' ) ); ?>
				<?php pueblo_the_icon( 'arrow' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<div class="manifesto-pillars">
		<?php foreach ( pueblo_manifesto_pillars() as $pueblo_pillar ) : ?>
			<article class="manifesto-pillar">
				<span><?php echo esc_html( $pueblo_pillar['label'] ); ?></span>
				<p><?php echo esc_html( $pueblo_pillar['text'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>

	<?php if ( pueblo_mod( 'pueblo_manifesto_number' ) ) : ?>
		<span class="manifesto-number" data-number="<?php echo esc_attr( pueblo_mod( 'pueblo_manifesto_number' ) ); ?>" aria-hidden="true"></span>
	<?php endif; ?>
</section>
