<?php
/**
 * Archivo de productos: catálogo editorial.
 *
 * @package Pueblo_2027
 */

get_header();

$pueblo_shop_title = woocommerce_page_title( false );
$pueblo_shop_text  = '';
$pueblo_eyebrow    = __( 'Catálogo', 'pueblo-2027' );

if ( is_shop() ) {
	$pueblo_shop_id = (int) wc_get_page_id( 'shop' );
	if ( $pueblo_shop_id > 0 ) {
		$pueblo_shop_text = apply_filters( 'the_content', get_post_field( 'post_content', $pueblo_shop_id ) );
	}
} elseif ( is_product_taxonomy() ) {
	$pueblo_shop_text  = wp_kses_post( term_description() );
	$pueblo_shop_title = single_term_title( '', false );
	$pueblo_eyebrow    = __( 'Colección', 'pueblo-2027' );
}
?>
<main id="contenido" class="woo-main catalog-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => $pueblo_eyebrow,
			'title'   => $pueblo_shop_title,
			'text'    => $pueblo_shop_text,
			'class'   => 'shop-hero',
		)
	);
	?>

	<section class="catalog-section">
		<?php woocommerce_output_all_notices(); ?>

		<div class="catalog-toolbar">
			<p class="catalog-count">
				<?php
				$pueblo_found = (int) $GLOBALS['wp_query']->found_posts;
				printf(
					/* translators: %s: número de títulos. */
					esc_html( _n( '%s título', '%s títulos', $pueblo_found, 'pueblo-2027' ) ),
					esc_html( number_format_i18n( $pueblo_found ) )
				);
				?>
			</p>
			<?php woocommerce_catalog_ordering(); ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="book-grid catalog-grid">
				<?php
				$pueblo_index = 0;
				while ( have_posts() ) :
					the_post();
					$pueblo_product = wc_get_product( get_the_ID() );
					if ( $pueblo_product ) {
						pueblo_book_card( $pueblo_product, $pueblo_index );
					}
					++$pueblo_index;
				endwhile;
				?>
			</div>

			<?php if ( $GLOBALS['wp_query']->max_num_pages > 1 ) : ?>
				<div class="catalog-pagination">
					<?php pueblo_pagination(); ?>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<div class="catalog-empty">
				<p><?php esc_html_e( 'Todavía no hay títulos publicados en esta colección.', 'pueblo-2027' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( pueblo_contact_url() ); ?>">
					<?php esc_html_e( 'Consultar disponibilidad', 'pueblo-2027' ); ?>
					<?php pueblo_the_icon( 'arrow' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
