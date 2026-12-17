<?php
/**
 * Ficha de producto editorial.
 *
 * Sustituye la plantilla genérica de WooCommerce por una ficha de libro:
 * portada, datos bibliográficos, disponibilidad y descripción extensa.
 *
 * @package Pueblo_2027
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pueblo_product = wc_get_product( get_the_ID() );

	if ( ! $pueblo_product ) {
		continue;
	}

	$pueblo_image_id = (int) $pueblo_product->get_image_id();
	$pueblo_terms    = wc_get_product_terms( $pueblo_product->get_id(), 'product_cat', array( 'fields' => 'all' ) );
	$pueblo_category = ! empty( $pueblo_terms ) ? $pueblo_terms[0] : null;
	$pueblo_palette  = pueblo_cover_palette( (int) $pueblo_product->get_id() );
	$pueblo_word     = pueblo_cover_word( $pueblo_product->get_name() );
	?>
	<main id="contenido" class="single-product-main">
		<div class="product-wrap">
			<?php woocommerce_output_all_notices(); ?>

			<nav class="product-breadcrumb" aria-label="<?php esc_attr_e( 'Ruta de navegación', 'pueblo-2027' ); ?>">
				<a href="<?php echo esc_url( pueblo_catalog_url() ); ?>"><?php esc_html_e( 'Catálogo', 'pueblo-2027' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( $pueblo_product->get_name() ); ?></span>
			</nav>

			<div class="product-grid">
				<div class="product-visual">
					<?php if ( $pueblo_image_id ) : ?>
						<?php
						echo wp_get_attachment_image(
							$pueblo_image_id,
							'pueblo-cover',
							false,
							array(
								'class'   => 'product-image',
								'alt'     => esc_attr( $pueblo_product->get_name() ),
								'loading' => 'eager',
							)
						);
						?>
					<?php else : ?>
						<span class="book-cover product-cover cover-<?php echo (int) ( $pueblo_product->get_id() % 4 ); ?>" style="--cover:<?php echo esc_attr( $pueblo_palette[0] ); ?>;--accent:<?php echo esc_attr( $pueblo_palette[1] ); ?>">
							<small>PUEBLO Y EDUCACIÓN</small>
							<span><?php echo esc_html( $pueblo_word ); ?></span>
							<i></i>
						</span>
					<?php endif; ?>
				</div>

				<div class="product-summary">
					<?php if ( $pueblo_category ) : ?>
						<a class="eyebrow product-category" href="<?php echo esc_url( get_term_link( $pueblo_category ) ); ?>"><?php echo esc_html( $pueblo_category->name ); ?></a>
					<?php endif; ?>

					<h1 class="product-title"><?php the_title(); ?></h1>

					<?php if ( $pueblo_product->get_short_description() ) : ?>
						<div class="product-short">
							<?php echo wp_kses_post( wpautop( $pueblo_product->get_short_description() ) ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $pueblo_product->is_purchasable() && $pueblo_product->is_in_stock() ) : ?>
						<div class="product-purchase">
							<?php woocommerce_template_single_price(); ?>
							<?php woocommerce_template_single_add_to_cart(); ?>
						</div>
					<?php else : ?>
						<div class="product-cta">
							<a class="primary-button" href="<?php echo esc_url( pueblo_contact_url() ); ?>">
								<?php esc_html_e( 'Consultar disponibilidad', 'pueblo-2027' ); ?>
								<?php pueblo_the_icon( 'arrow' ); ?>
							</a>
							<p><?php esc_html_e( 'La distribución institucional y la venta se coordinan directamente con el equipo editorial.', 'pueblo-2027' ); ?></p>
						</div>
					<?php endif; ?>

					<dl class="product-facts">
						<?php if ( $pueblo_product->get_sku() ) : ?>
							<div>
								<dt><?php esc_html_e( 'Referencia', 'pueblo-2027' ); ?></dt>
								<dd><?php echo esc_html( $pueblo_product->get_sku() ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $pueblo_category ) : ?>
							<div>
								<dt><?php esc_html_e( 'Colección', 'pueblo-2027' ); ?></dt>
								<dd><a href="<?php echo esc_url( get_term_link( $pueblo_category ) ); ?>"><?php echo esc_html( $pueblo_category->name ); ?></a></dd>
							</div>
						<?php endif; ?>
					</dl>
				</div>
			</div>

			<?php if ( trim( (string) $pueblo_product->get_description() ) ) : ?>
				<section class="product-body">
					<span class="eyebrow"><?php esc_html_e( 'Sobre este libro', 'pueblo-2027' ); ?></span>
					<div class="product-description">
						<?php the_content(); ?>
					</div>
				</section>
			<?php endif; ?>

			<div class="product-back">
				<a class="text-link" href="<?php echo esc_url( pueblo_catalog_url() ); ?>">
					<?php pueblo_the_icon( 'arrow' ); ?>
					<?php esc_html_e( 'Volver al catálogo', 'pueblo-2027' ); ?>
				</a>
			</div>
		</div>
	</main>
	<?php
endwhile;

get_footer();
