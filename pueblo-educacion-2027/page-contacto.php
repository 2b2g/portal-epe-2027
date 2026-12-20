<?php
/**
 * Página de Contacto.
 *
 * @package Pueblo_2027
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pueblo_contact_email   = 'epueblo@epe.gemined.cu';
	$pueblo_contact_address = __( 'Calle 3ra A #4601 entre 46 y 60, Miramar, Playa, La Habana, Cuba', 'pueblo-2027' );
	?>
	<main id="contenido" class="page-main">
		<?php
		get_template_part(
			'template-parts/page-hero',
			null,
			array(
				'eyebrow' => __( 'Editorial Pueblo y Educación', 'pueblo-2027' ),
				'title'   => get_the_title(),
			)
		);
		?>
		<section class="contact">
			<div class="contact-grid">
				<div class="contact-info">
					<h2><?php esc_html_e( 'Hablemos de tu proyecto', 'pueblo-2027' ); ?></h2>
					<p><?php esc_html_e( 'Escríbenos si buscas edición, ilustración, impresión, contenidos digitales o derechos de autores cubanos.', 'pueblo-2027' ); ?></p>
					<dl class="contact-list">
						<div>
							<dt><?php esc_html_e( 'Correo', 'pueblo-2027' ); ?></dt>
							<dd><a href="mailto:<?php echo esc_attr( $pueblo_contact_email ); ?>"><?php echo esc_html( antispambot( $pueblo_contact_email ) ); ?></a></dd>
						</div>
						<div>
							<dt><?php esc_html_e( 'Teléfono y WhatsApp', 'pueblo-2027' ); ?></dt>
							<dd><a href="tel:+5359945118">+53 5 9945118</a> · <a href="https://wa.me/5359945118" target="_blank" rel="noopener">WhatsApp</a></dd>
						</div>
						<div>
							<dt><?php esc_html_e( 'Dirección', 'pueblo-2027' ); ?></dt>
							<dd><?php echo esc_html( $pueblo_contact_address ); ?></dd>
						</div>
					</dl>
					<p class="contact-note"><?php esc_html_e( 'Respondemos en horario laboral, de lunes a viernes.', 'pueblo-2027' ); ?></p>
					<div class="contact-social">
						<span class="contact-social-label"><?php esc_html_e( 'Síguenos', 'pueblo-2027' ); ?></span>
						<?php pueblo_social_icons(); ?>
					</div>
				</div>

				<figure class="contact-map">
					<iframe
						src="https://www.google.com/maps?q=23.1151518,-82.4328786&z=17&hl=es&output=embed"
						title="<?php esc_attr_e( 'Ubicación de la Editorial Pueblo y Educación en el mapa', 'pueblo-2027' ); ?>"
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
						allowfullscreen
					></iframe>
				</figure>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
