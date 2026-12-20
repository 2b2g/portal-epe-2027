<?php
/**
 * Portada: estantería del catálogo digital.
 *
 * @package Pueblo_2027
 */

$pueblo_catalog = pueblo_catalog_random_items();
$pueblo_items   = isset( $pueblo_catalog['items'] ) ? (array) $pueblo_catalog['items'] : array();
$pueblo_count   = count( $pueblo_items );
$pueblo_url     = pueblo_catalog_url();
$pueblo_host    = wp_parse_url( pueblo_catalog_base_url(), PHP_URL_HOST );
$pueblo_host    = $pueblo_host ? $pueblo_host : 'catalogo.epe.gemined.cu';
$pueblo_half    = (int) ceil( $pueblo_count / 2 );
$pueblo_top     = array_slice( $pueblo_items, 0, $pueblo_half );
$pueblo_bottom  = array_slice( $pueblo_items, $pueblo_half );
$pueblo_eyebrow = pueblo_mod( 'pueblo_catalog_eyebrow' );
$pueblo_title   = pueblo_mod( 'pueblo_catalog_title' );
$pueblo_accent  = pueblo_mod( 'pueblo_catalog_accent' );
$pueblo_text    = pueblo_mod( 'pueblo_catalog_text' );
$pueblo_button  = pueblo_mod( 'pueblo_catalog_button' );
$pueblo_cubaeduca_url = pueblo_mod( 'pueblo_cubaeduca_url' );
$pueblo_cubaeduca_text = pueblo_mod( 'pueblo_cubaeduca_text' );
$pueblo_cubaeduca_label = pueblo_mod( 'pueblo_cubaeduca_label' );
$pueblo_shelf_data = array();

foreach ( $pueblo_items as $pueblo_index => $pueblo_item ) {
	$pueblo_palette = pueblo_cover_palette( $pueblo_index );
	$pueblo_shelf_data[] = array(
		'title'       => isset( $pueblo_item['title'] ) ? (string) $pueblo_item['title'] : '',
		'synopsis'    => isset( $pueblo_item['synopsis'] ) ? (string) $pueblo_item['synopsis'] : '',
		'category'    => isset( $pueblo_item['category'] ) ? (string) $pueblo_item['category'] : '',
		'level'       => isset( $pueblo_item['level'] ) ? (string) $pueblo_item['level'] : '',
		'formats'     => isset( $pueblo_item['formats'] ) ? (string) $pueblo_item['formats'] : '',
		'author'      => isset( $pueblo_item['author'] ) ? (string) $pueblo_item['author'] : '',
		'url'         => isset( $pueblo_item['url'] ) ? (string) $pueblo_item['url'] : '',
		'cover'       => isset( $pueblo_item['cover'] ) ? (string) $pueblo_item['cover'] : '',
		'coverColor'  => $pueblo_palette[0],
		'accentColor' => $pueblo_palette[1],
	);
}
?>
<section class="catalog shelf-section section" id="catalogo">
	<?php if ( empty( $pueblo_items ) ) : ?>
		<?php pueblo_section_heading( $pueblo_eyebrow, $pueblo_title, $pueblo_accent, $pueblo_text ); ?>
		<p class="catalog-empty">
			<?php esc_html_e( 'Estamos actualizando la selección. Mientras tanto, puedes consultar todos los títulos en el catálogo digital.', 'pueblo-2027' ); ?>
			<a class="text-link" href="<?php echo esc_url( $pueblo_url ); ?>"><?php esc_html_e( 'Visitar el catálogo', 'pueblo-2027' ); ?> <?php pueblo_the_icon( 'arrow-diagonal' ); ?></a>
			<?php if ( $pueblo_cubaeduca_url && $pueblo_cubaeduca_label ) : ?>
				<br>
				<?php if ( $pueblo_cubaeduca_text ) : ?><?php echo esc_html( $pueblo_cubaeduca_text ); ?><?php endif; ?>
				<a class="text-link" href="<?php echo esc_url( $pueblo_cubaeduca_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $pueblo_cubaeduca_label ); ?> <?php pueblo_the_icon( 'arrow-diagonal' ); ?></a>
			<?php endif; ?>
		</p>
	<?php else : ?>
		<div class="shelf-stage" data-shelf data-total="<?php echo esc_attr( $pueblo_count ); ?>">
			<div class="shelf-room" aria-hidden="true">
				<div class="shelf-bluewall"></div>
				<div class="shelf-column"></div>
			</div>

			<div class="shelf-heading">
				<span class="shelf-kicker">
					<?php if ( $pueblo_eyebrow ) : ?><?php echo esc_html( $pueblo_eyebrow ); ?> · <?php endif; ?>
					<?php
					printf(
						esc_html( _n( '%s obra al azar', '%s obras al azar', $pueblo_count, 'pueblo-2027' ) ),
						esc_html( number_format_i18n( $pueblo_count ) )
					);
					?>
				</span>
				<h2><?php echo esc_html( $pueblo_title ); ?><br><em><?php echo esc_html( $pueblo_accent ); ?></em></h2>
				<?php if ( $pueblo_text ) : ?><p><?php echo esc_html( $pueblo_text ); ?></p><?php endif; ?>
			</div>

			<p class="shelf-caption"><strong><?php esc_html_e( 'Selección de hoy', 'pueblo-2027' ); ?></strong></p>

			<button class="shelf-close" type="button" id="shelfClose" aria-label="<?php esc_attr_e( 'Guardar el libro y volver a la estantería', 'pueblo-2027' ); ?>" hidden>×</button>

			<div class="shelf-display" id="shelfDisplay" aria-hidden="true" inert>
				<div class="shelf-bigbook" id="shelfBigBook">
					<div class="shelf-bigface">
						<span class="shelf-bigpub">PUEBLO Y EDUCACIÓN</span>
						<span class="shelf-bigtitle" id="shelfBigTitle"></span>
						<span class="shelf-bigcat" id="shelfBigCat"></span>
					</div>
				</div>
				<div class="shelf-info" id="shelfInfo" tabindex="-1">
					<span class="shelf-open-kicker" id="shelfKicker"></span>
					<h3 id="shelfTitle"></h3>
					<p id="shelfSynopsis"></p>
					<dl class="shelf-meta">
						<div id="shelfAuthorWrap" hidden><dt><?php esc_html_e( 'Autoría', 'pueblo-2027' ); ?></dt><dd id="shelfAuthor"></dd></div>
						<div><dt><?php esc_html_e( 'Nivel', 'pueblo-2027' ); ?></dt><dd id="shelfLevel"></dd></div>
						<div><dt><?php esc_html_e( 'Formato', 'pueblo-2027' ); ?></dt><dd id="shelfFormat"></dd></div>
						<div><dt><?php esc_html_e( 'Categoría', 'pueblo-2027' ); ?></dt><dd id="shelfCategory"></dd></div>
					</dl>
					<div class="shelf-pager">
						<button type="button" id="shelfPrev" aria-label="<?php esc_attr_e( 'Guardar este libro y sacar el anterior', 'pueblo-2027' ); ?>">‹</button>
						<span id="shelfPagerCount"></span>
						<button type="button" id="shelfNext" aria-label="<?php esc_attr_e( 'Guardar este libro y sacar el siguiente', 'pueblo-2027' ); ?>">›</button>
					</div>
					<a class="shelf-link" id="shelfLink" href="<?php echo esc_url( $pueblo_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ver ficha en el catálogo', 'pueblo-2027' ); ?> <span aria-hidden="true">↗</span></a>
					<button class="shelf-back" type="button" id="shelfBack"><?php esc_html_e( 'Guardar y volver a la estantería', 'pueblo-2027' ); ?></button>
				</div>
			</div>

			<div class="shelf-shelves" id="shelfShelves" role="group" aria-label="<?php echo esc_attr( sprintf( _n( 'Estantería con %s obra', 'Estantería con %s obras', $pueblo_count, 'pueblo-2027' ), number_format_i18n( $pueblo_count ) ) ); ?>">
				<div class="shelf-unit shelf-unit-top">
					<div class="shelf-row">
						<?php foreach ( $pueblo_top as $pueblo_index => $pueblo_item ) : ?>
							<?php
							$pueblo_palette = pueblo_cover_palette( $pueblo_index );
							$pueblo_length = function_exists( 'mb_strlen' ) ? mb_strlen( $pueblo_item['title'] ) : strlen( $pueblo_item['title'] );
							$pueblo_title_class = $pueblo_length > 46 ? ' is-long' : ( $pueblo_length > 30 ? ' is-medium' : '' );
							?>
							<a class="shelf-slot" href="<?php echo esc_url( $pueblo_item['url'] ); ?>" data-index="<?php echo esc_attr( $pueblo_index ); ?>" aria-controls="shelfDisplay" aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( __( 'Abrir ficha de %s', 'pueblo-2027' ), $pueblo_item['title'] ) ); ?>" style="--cover:<?php echo esc_attr( $pueblo_palette[0] ); ?>;--accent:<?php echo esc_attr( $pueblo_palette[1] ); ?>">
								<span class="shelf-face<?php echo esc_attr( $pueblo_title_class ); ?>" aria-hidden="true">
									<?php if ( ! empty( $pueblo_item['cover'] ) ) : ?>
										<img src="<?php echo esc_url( $pueblo_item['cover'] ); ?>" alt="" loading="lazy" decoding="async">
									<?php else : ?>
										<span class="shelf-pub">PUEBLO Y EDUCACIÓN</span>
										<span class="shelf-booktitle"><?php echo esc_html( $pueblo_item['title'] ); ?></span>
										<span class="shelf-cat"><?php echo esc_html( $pueblo_item['category'] ); ?></span>
									<?php endif; ?>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
					<span class="shelf-plank" aria-hidden="true"></span>
				</div>
				<div class="shelf-unit shelf-unit-bottom">
					<div class="shelf-row">
						<?php foreach ( $pueblo_bottom as $pueblo_offset => $pueblo_item ) : ?>
							<?php
							$pueblo_index = $pueblo_half + $pueblo_offset;
							$pueblo_palette = pueblo_cover_palette( $pueblo_index );
							$pueblo_length = function_exists( 'mb_strlen' ) ? mb_strlen( $pueblo_item['title'] ) : strlen( $pueblo_item['title'] );
							$pueblo_title_class = $pueblo_length > 46 ? ' is-long' : ( $pueblo_length > 30 ? ' is-medium' : '' );
							?>
							<a class="shelf-slot" href="<?php echo esc_url( $pueblo_item['url'] ); ?>" data-index="<?php echo esc_attr( $pueblo_index ); ?>" aria-controls="shelfDisplay" aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( __( 'Abrir ficha de %s', 'pueblo-2027' ), $pueblo_item['title'] ) ); ?>" style="--cover:<?php echo esc_attr( $pueblo_palette[0] ); ?>;--accent:<?php echo esc_attr( $pueblo_palette[1] ); ?>">
								<span class="shelf-face<?php echo esc_attr( $pueblo_title_class ); ?>" aria-hidden="true">
									<?php if ( ! empty( $pueblo_item['cover'] ) ) : ?>
										<img src="<?php echo esc_url( $pueblo_item['cover'] ); ?>" alt="" loading="lazy" decoding="async">
									<?php else : ?>
										<span class="shelf-pub">PUEBLO Y EDUCACIÓN</span>
										<span class="shelf-booktitle"><?php echo esc_html( $pueblo_item['title'] ); ?></span>
										<span class="shelf-cat"><?php echo esc_html( $pueblo_item['category'] ); ?></span>
									<?php endif; ?>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
					<span class="shelf-plank" aria-hidden="true"></span>
				</div>
			</div>

			<div class="shelf-aside">
				<?php if ( $pueblo_button ) : ?>
					<a class="shelf-aside-link" href="<?php echo esc_url( $pueblo_url ); ?>">
						<span><?php echo esc_html( $pueblo_button ); ?></span>
						<?php pueblo_the_icon( 'arrow' ); ?>
					</a>
				<?php endif; ?>
				<p class="shelf-aside-note"><?php echo esc_html( sprintf( __( 'Se abre en %s, el catálogo digital de Pueblo y Educación.', 'pueblo-2027' ), $pueblo_host ) ); ?></p>
			</div>

			<p class="shelf-live sr-only" id="shelfLive" aria-live="polite"></p>
		</div>

		<?php if ( $pueblo_cubaeduca_url && $pueblo_cubaeduca_label ) : ?>
			<p class="catalog-cubaeduca">
				<?php if ( $pueblo_cubaeduca_text ) : ?><?php echo esc_html( $pueblo_cubaeduca_text ); ?><?php endif; ?>
				<a class="text-link" href="<?php echo esc_url( $pueblo_cubaeduca_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $pueblo_cubaeduca_label ); ?> <?php pueblo_the_icon( 'arrow-diagonal' ); ?></a>
			</p>
		<?php endif; ?>

		<script type="application/json" id="shelfData"><?php echo wp_json_encode( $pueblo_shelf_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
	<?php endif; ?>
</section>
