<?php
/**
 * Pie del sitio.
 *
 * @package Pueblo_2027
 */
?>
<footer class="site-footer">
	<div class="footer-top">
		<?php pueblo_brand( true ); ?>
		<p><?php echo nl2br( esc_html( pueblo_mod( 'pueblo_footer_tagline' ) ) ); ?></p>
		<?php $email = pueblo_mod( 'pueblo_email' ); ?>
		<?php if ( $email ) : ?>
			<a class="footer-mail" href="mailto:<?php echo esc_attr( $email ); ?>">
				<?php echo esc_html( $email ); ?>
				<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
			</a>
		<?php endif; ?>
	</div>

	<div class="footer-links">
		<div>
			<span><?php esc_html_e( 'Explora', 'pueblo-2027' ); ?></span>
			<?php
			pueblo_footer_menu(
				'footer_explora',
				array(
					__( 'Catálogo', 'pueblo-2027' )          => pueblo_catalog_url(),
					__( 'Servicios', 'pueblo-2027' )         => is_front_page() ? '#servicios' : home_url( '/#servicios' ),
					__( 'Ofertas de negocio', 'pueblo-2027' ) => pueblo_offer_archive_url(),
					__( 'Voces y saberes', 'pueblo-2027' )   => pueblo_journal_url(),
				)
			);
			?>
		</div>
		<div>
			<span><?php esc_html_e( 'Editorial', 'pueblo-2027' ); ?></span>
			<?php
			pueblo_footer_menu(
				'footer_editorial',
				array(
					__( 'La editorial', 'pueblo-2027' ) => pueblo_about_url(),
					__( 'Contacto', 'pueblo-2027' )     => pueblo_contact_url(),
					__( 'Distribución', 'pueblo-2027' ) => pueblo_contact_url(),
				)
			);
			?>
		</div>
		<div>
			<span><?php esc_html_e( 'Visítanos', 'pueblo-2027' ); ?></span>
			<address><?php echo nl2br( esc_html( pueblo_mod( 'pueblo_address' ) ) ); ?></address>
			<?php if ( pueblo_mod( 'pueblo_phone' ) ) : ?>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', pueblo_mod( 'pueblo_phone' ) ) ); ?>"><?php echo esc_html( pueblo_mod( 'pueblo_phone' ) ); ?></a>
			<?php endif; ?>
		</div>
		<div>
			<span><?php esc_html_e( 'Síguenos', 'pueblo-2027' ); ?></span>
			<?php foreach ( pueblo_social_links() as $social ) : ?>
				<a href="<?php echo esc_url( $social['url'] ); ?>" rel="noreferrer noopener" target="_blank">
					<?php echo esc_html( $social['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="footer-bottom">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
		<span><?php echo esc_html( pueblo_mod( 'pueblo_footer_credit' ) ); ?></span>
		<a href="#contenido"><?php esc_html_e( 'Volver arriba', 'pueblo-2027' ); ?> ↑</a>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
