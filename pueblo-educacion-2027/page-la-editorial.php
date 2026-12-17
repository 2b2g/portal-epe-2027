<?php
/**
 * Página La editorial.
 *
 * La portada conserva el bloque de entrada; esta página desarrolla
 * la historia, la misión, la visión y las direcciones de la casa.
 *
 * Template Name: La editorial
 * Template Post Type: page
 *
 * @package Pueblo_2027
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pueblo_history     = pueblo_editorial_history();
	$pueblo_directions  = pueblo_editorial_directions();
	$pueblo_cta_url     = pueblo_mod( 'pueblo_editorial_cta_url' );
	$pueblo_cta_url     = $pueblo_cta_url ? $pueblo_cta_url : pueblo_contact_url();
	$pueblo_cta_label   = pueblo_mod( 'pueblo_editorial_cta_label' );
	$pueblo_has_names   = false;

	foreach ( $pueblo_directions as $pueblo_direction ) {
		if ( ! empty( $pueblo_direction['name'] ) ) {
			$pueblo_has_names = true;
			break;
		}
	}

	$pueblo_directors_title = $pueblo_has_names ? pueblo_mod( 'pueblo_editorial_directors_title' ) : __( 'Las direcciones', 'pueblo-2027' );
	$pueblo_directors_text  = $pueblo_has_names ? pueblo_mod( 'pueblo_editorial_directors_text' ) : __( 'Las áreas que conducen el trabajo editorial, de la primera idea al lector.', 'pueblo-2027' );
	?>
	<main id="contenido" class="editorial-page">
		<header class="editorial-hero">
			<div class="editorial-hero-inner">
				<span class="eyebrow"><?php echo esc_html( pueblo_mod( 'pueblo_editorial_kicker' ) ); ?></span>
				<h1><?php the_title(); ?></h1>
				<p class="editorial-hero-lead"><?php echo esc_html( pueblo_mod( 'pueblo_editorial_lead' ) ); ?></p>
				<div class="editorial-hero-foot">
					<p class="editorial-hero-intro"><?php echo esc_html( pueblo_mod( 'pueblo_editorial_intro' ) ); ?></p>
					<span class="editorial-hero-mark" aria-hidden="true">1967—HOY</span>
				</div>
			</div>
		</header>

		<section class="editorial-history" id="historia" aria-labelledby="editorial-history-title">
			<div class="editorial-section-head">
				<span class="eyebrow">01 / <?php esc_html_e( 'Historia', 'pueblo-2027' ); ?></span>
				<h2 id="editorial-history-title"><?php echo esc_html( pueblo_mod( 'pueblo_editorial_history_title' ) ); ?></h2>
				<p><?php echo esc_html( pueblo_mod( 'pueblo_editorial_history_text' ) ); ?></p>
			</div>

			<ol class="editorial-timeline" aria-label="<?php esc_attr_e( 'Cronología de la Editorial', 'pueblo-2027' ); ?>">
				<?php
				$prev_year = null;
				$shown_group_year = false;
				foreach ( $pueblo_history as $pueblo_index => $pueblo_item ) :
					$current_year = $pueblo_item['year'];
					$is_grouped = ! empty( $pueblo_item['group_year'] );
					$show_year = ! $is_grouped || ! $shown_group_year;
					if ( $is_grouped && ! $shown_group_year ) {
						$shown_group_year = true;
					}
					if ( ! $is_grouped ) {
						$shown_group_year = false;
					}
				?>
					<li class="editorial-timeline-item <?php echo esc_attr( $pueblo_item['type'] ?? 'milestone' ); ?> <?php echo $is_grouped ? 'is-grouped' : ''; ?> <?php echo ( $is_grouped && $show_year ) ? 'is-first-in-group' : ''; ?>"
						data-year="<?php echo esc_attr( $pueblo_item['year'] ); ?>">
						<div class="editorial-year">
							<?php if ( $show_year ) : ?>
								<span class="editorial-year-text"><?php echo esc_html( $pueblo_item['year'] ); ?></span>
								<?php if ( ! empty( $pueblo_item['badge'] ) ) : ?>
									<span class="editorial-badge <?php echo esc_attr( $pueblo_item['badge_class'] ?? '' ); ?>">
										<?php echo esc_html( $pueblo_item['badge'] ); ?>
									</span>
								<?php endif; ?>
							<?php elseif ( $is_grouped ) : ?>
								<span class="editorial-year-text editorial-year-muted"><?php echo esc_html( $pueblo_item['year'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="editorial-timeline-copy">
							<?php if ( $is_grouped && ! empty( $pueblo_item['badge'] ) && ! $show_year ) : ?>
								<span class="editorial-badge <?php echo esc_attr( $pueblo_item['badge_class'] ?? '' ); ?>">
									<?php echo esc_html( $pueblo_item['badge'] ); ?>
								</span>
							<?php endif; ?>
							<h3><?php echo esc_html( $pueblo_item['title'] ); ?></h3>
							<p><?php echo esc_html( $pueblo_item['text'] ); ?></p>
							<?php if ( ! empty( $pueblo_item['featured'] ) && ! empty( $pueblo_item['featured_data'] ) ) : ?>
								<div class="editorial-featured-inline">
									<div class="editorial-featured-icon">
										<?php echo pueblo_icon( $pueblo_item['featured_data']['icon'] ?? 'sparkles', 'editorial-featured-svg' ); ?>
									</div>
									<dl class="editorial-featured-stats">
										<?php foreach ( $pueblo_item['featured_data']['stats'] as $label => $value ) : ?>
											<div class="editorial-stat">
												<dt><?php echo esc_html( $label ); ?></dt>
												<dd><?php echo esc_html( $value ); ?></dd>
											</div>
										<?php endforeach; ?>
									</dl>
								</div>
							<?php endif; ?>
						</div>
					</li>
				<?php
					$prev_year = $current_year;
				endforeach;
				?>
			</ol>

			<!-- Tarjetas destacadas expandidas (featured) - grid al final -->
			<div class="editorial-highlights" aria-label="<?php esc_attr_e( 'Hitos destacados', 'pueblo-2027' ); ?>">
				<?php foreach ( $pueblo_history as $pueblo_index => $pueblo_item ) : ?>
					<?php if ( ! empty( $pueblo_item['featured'] ) && ! empty( $pueblo_item['featured_data'] ) ) : ?>
						<article class="editorial-highlight-card" data-year="<?php echo esc_attr( $pueblo_item['year'] ); ?>">
							<div class="editorial-highlight-year"><?php echo esc_html( $pueblo_item['year'] ); ?></div>
							<div class="editorial-highlight-icon">
								<?php echo pueblo_icon( $pueblo_item['featured_data']['icon'] ?? 'sparkles', 'editorial-highlight-svg' ); ?>
							</div>
							<h4><?php echo esc_html( $pueblo_item['title'] ); ?></h4>
							<p class="editorial-highlight-text"><?php echo esc_html( $pueblo_item['text'] ); ?></p>
							<dl class="editorial-highlight-stats">
								<?php foreach ( $pueblo_item['featured_data']['stats'] as $label => $value ) : ?>
									<div>
										<dt><?php echo esc_html( $label ); ?></dt>
										<dd><?php echo esc_html( $value ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						</article>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="editorial-principles" id="mision" aria-labelledby="editorial-principles-title">
			<div class="editorial-principles-inner">
				<div class="editorial-section-head editorial-section-head--light">
					<span class="eyebrow">02 / <?php esc_html_e( 'Misión y visión', 'pueblo-2027' ); ?></span>
					<h2 id="editorial-principles-title"><?php esc_html_e( 'Lo que nos mueve.', 'pueblo-2027' ); ?></h2>
				</div>
				<div class="editorial-principles-grid">
					<article class="editorial-principle">
						<span><?php esc_html_e( 'Misión', 'pueblo-2027' ); ?></span>
						<p><?php echo esc_html( pueblo_mod( 'pueblo_editorial_mission' ) ); ?></p>
					</article>
					<article class="editorial-principle">
						<span><?php esc_html_e( 'Visión', 'pueblo-2027' ); ?></span>
						<p><?php echo esc_html( pueblo_mod( 'pueblo_editorial_vision' ) ); ?></p>
					</article>
				</div>
				<blockquote class="editorial-quote">
					<p>«<?php echo esc_html( pueblo_mod( 'pueblo_editorial_quote' ) ); ?>»</p>
					<cite>— <?php echo esc_html( pueblo_mod( 'pueblo_editorial_quote_cite' ) ); ?></cite>
				</blockquote>
			</div>
		</section>

		<section class="editorial-directors" id="direcciones" aria-labelledby="editorial-directors-title">
			<div class="editorial-directors-head">
				<div>
					<span class="eyebrow">03 / <?php esc_html_e( 'Direcciones', 'pueblo-2027' ); ?></span>
					<h2 id="editorial-directors-title"><?php echo esc_html( $pueblo_directors_title ); ?></h2>
				</div>
				<p><?php echo esc_html( $pueblo_directors_text ); ?></p>
			</div>

			<?php if ( $pueblo_directions ) : ?>
				<div class="editorial-masthead">
					<?php foreach ( $pueblo_directions as $pueblo_index => $pueblo_direction ) : ?>
						<article class="editorial-director">
							<span class="editorial-director-index"><?php echo esc_html( str_pad( (string) ( $pueblo_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<?php if ( $pueblo_direction['name'] ) : ?>
								<span class="editorial-director-role"><?php echo esc_html( $pueblo_direction['role'] ); ?></span>
								<h3><?php echo esc_html( $pueblo_direction['name'] ); ?></h3>
							<?php else : ?>
								<span class="editorial-director-role"><?php esc_html_e( 'Dirección', 'pueblo-2027' ); ?></span>
								<h3><?php echo esc_html( $pueblo_direction['role'] ); ?></h3>
							<?php endif; ?>
							<p><?php echo esc_html( $pueblo_direction['text'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>

		<section class="editorial-work" id="trabajo" aria-labelledby="editorial-work-title">
			<div class="editorial-work-inner">
				<div>
					<span class="eyebrow">04 / <?php esc_html_e( 'Nuestro trabajo', 'pueblo-2027' ); ?></span>
					<h2 id="editorial-work-title"><?php echo esc_html( pueblo_mod( 'pueblo_editorial_work_title' ) ); ?></h2>
				</div>
				<div class="editorial-work-copy">
					<p><?php echo esc_html( pueblo_mod( 'pueblo_editorial_work_text' ) ); ?></p>
					<div class="editorial-actions">
						<a class="primary-button" href="<?php echo esc_url( $pueblo_cta_url ); ?>">
							<?php echo esc_html( $pueblo_cta_label ); ?>
							<?php pueblo_the_icon( 'arrow' ); ?>
						</a>
						<a class="text-link" href="<?php echo esc_url( pueblo_catalog_url() ); ?>">
							<?php esc_html_e( 'Ver catálogo', 'pueblo-2027' ); ?>
							<?php pueblo_the_icon( 'arrow' ); ?>
						</a>
					</div>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
