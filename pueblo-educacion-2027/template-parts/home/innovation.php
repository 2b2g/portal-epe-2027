<?php
/**
 * Portada: Infinity · proyectos de innovación.
 *
 * @package Pueblo_2027
 */

$pueblo_innovation_url = pueblo_mod( 'pueblo_innovation_url' );
if ( ! $pueblo_innovation_url ) {
	$pueblo_innovation_url = 'https://infinity.epe.gemined.cu/';
}

$pueblo_innovation_title  = pueblo_mod( 'pueblo_innovation_title' );
$pueblo_innovation_accent = pueblo_mod( 'pueblo_innovation_accent' );

if ( ! $pueblo_innovation_title && ! $pueblo_innovation_accent ) {
	$pueblo_innovation_title  = 'Lo que ya';
	$pueblo_innovation_accent = 'se puede probar.';
}

$pueblo_innovation_projects = pueblo_innovation_projects();
$pueblo_visible_projects    = array();

foreach ( $pueblo_innovation_projects as $pueblo_project ) {
	if ( isset( $pueblo_project['label'] ) && '' !== trim( (string) $pueblo_project['label'] ) ) {
		$pueblo_visible_projects[] = $pueblo_project;
	}
}

$pueblo_feature   = ! empty( $pueblo_visible_projects ) ? $pueblo_visible_projects[0] : null;
$pueblo_secondary = array_slice( $pueblo_visible_projects, 1, 2 );

$pueblo_projects_label = pueblo_mod( 'pueblo_innovation_projects_label' );
$pueblo_projects_meta  = pueblo_mod( 'pueblo_innovation_projects_meta' );
$pueblo_projects_cta   = pueblo_mod( 'pueblo_innovation_projects_cta' );
$pueblo_projects_url   = pueblo_mod( 'pueblo_innovation_projects_url' );

if ( ! $pueblo_projects_url ) {
	$pueblo_projects_url = trailingslashit( $pueblo_innovation_url ) . 'proyectos/';
}

$pueblo_contact_email = pueblo_mod( 'pueblo_innovation_contact_email' );
$pueblo_contact_url   = '';

if ( $pueblo_contact_email && is_email( $pueblo_contact_email ) ) {
	$pueblo_contact_url = 'mailto:' . $pueblo_contact_email;
} elseif ( $pueblo_innovation_url ) {
	$pueblo_contact_url = $pueblo_innovation_url;
}

$pueblo_contact_label = pueblo_mod( 'pueblo_innovation_cta_label' );
if ( ! $pueblo_contact_label ) {
	$pueblo_contact_label = __( 'Escribir a Infinity', 'pueblo-2027' );
}

$pueblo_proofline = pueblo_mod( 'pueblo_innovation_proofline' );
$pueblo_more      = pueblo_mod( 'pueblo_innovation_more' );

$pueblo_stats = array(
	array(
		'value' => pueblo_mod( 'pueblo_innovation_stat_1_value' ),
		'label' => __( 'proyectos', 'pueblo-2027' ),
	),
	array(
		'value' => pueblo_mod( 'pueblo_innovation_stat_2_value' ),
		'label' => __( 'en producción', 'pueblo-2027' ),
	),
	array(
		'value' => pueblo_mod( 'pueblo_innovation_stat_3_value' ),
		'label' => __( 'prototipos jugables', 'pueblo-2027' ),
	),
);

$pueblo_visible_stats = array();
foreach ( $pueblo_stats as $pueblo_stat ) {
	if ( '' !== trim( (string) $pueblo_stat['value'] ) ) {
		$pueblo_visible_stats[] = $pueblo_stat;
	}
}

$pueblo_feature_state       = '';
$pueblo_feature_note        = '';
$pueblo_feature_description = '';
$pueblo_feature_facts       = array();
$pueblo_feature_mark        = '';

if ( $pueblo_feature ) {
	$pueblo_feature_parts = array_map( 'trim', explode( '·', (string) $pueblo_feature['text'] ) );
	$pueblo_feature_state = isset( $pueblo_feature_parts[1] ) ? $pueblo_feature_parts[1] : '';
	$pueblo_feature_note  = isset( $pueblo_feature_parts[2] ) ? $pueblo_feature_parts[2] : '';

	if ( ! empty( $pueblo_feature['description'] ) ) {
		$pueblo_feature_description = $pueblo_feature['description'];
	}

	$pueblo_feature_facts_raw = ! empty( $pueblo_feature['features'] ) ? $pueblo_feature['features'] : '';
	if ( is_array( $pueblo_feature_facts_raw ) ) {
		$pueblo_feature_facts = array_filter( array_map( 'trim', $pueblo_feature_facts_raw ) );
	} elseif ( is_string( $pueblo_feature_facts_raw ) ) {
		$pueblo_feature_facts = array_filter( array_map( 'trim', explode( ',', $pueblo_feature_facts_raw ) ) );
	}

	if ( ! empty( $pueblo_feature_facts ) ) {
		$pueblo_first_fact = reset( $pueblo_feature_facts );
		if ( preg_match( '/^\s*([0-9][0-9\s.,]*)/', (string) $pueblo_first_fact, $pueblo_mark_match ) ) {
			$pueblo_feature_mark = trim( $pueblo_mark_match[1] );
		}
	}
}

$pueblo_feature_link_label = $pueblo_feature ? sprintf( __( 'Probar %s', 'pueblo-2027' ), $pueblo_feature['label'] ) : '';
$pueblo_has_stage        = ( $pueblo_feature || ! empty( $pueblo_secondary ) );
?>
<section class="innovation" id="innovacion" aria-labelledby="innovation-title">
	<div class="innovation-inner">
		<header class="innovation-head">
			<div class="innovation-heading">
				<?php if ( pueblo_mod( 'pueblo_innovation_eyebrow' ) ) : ?>
					<span class="eyebrow"><?php echo esc_html( pueblo_mod( 'pueblo_innovation_eyebrow' ) ); ?></span>
				<?php endif; ?>
				<h2 id="innovation-title">
					<?php echo esc_html( $pueblo_innovation_title ); ?>
					<?php if ( $pueblo_innovation_accent ) : ?>
						<br><em><?php echo esc_html( $pueblo_innovation_accent ); ?></em>
					<?php endif; ?>
				</h2>
			</div>
			<div class="innovation-intro">
				<?php if ( pueblo_mod( 'pueblo_innovation_text' ) ) : ?>
					<p><?php echo esc_html( pueblo_mod( 'pueblo_innovation_text' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $pueblo_visible_stats ) : ?>
					<dl class="innovation-stats" aria-label="<?php esc_attr_e( 'Infinity en cifras', 'pueblo-2027' ); ?>">
						<?php foreach ( $pueblo_visible_stats as $pueblo_stat ) : ?>
							<div class="innovation-stat">
								<dt><?php echo esc_html( $pueblo_stat['label'] ); ?></dt>
								<dd><?php echo esc_html( $pueblo_stat['value'] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( $pueblo_has_stage ) : ?>
			<div class="innovation-stage">
				<div class="innovation-stage-top">
					<?php if ( $pueblo_projects_label ) : ?>
						<span class="innovation-stage-label"><?php echo esc_html( $pueblo_projects_label ); ?></span>
					<?php endif; ?>
					<?php if ( $pueblo_projects_meta ) : ?>
						<span class="innovation-stage-meta"><?php echo esc_html( $pueblo_projects_meta ); ?></span>
					<?php endif; ?>
				</div>

				<div class="innovation-stage-main<?php echo $pueblo_secondary ? '' : ' innovation-stage-main--solo'; ?>">
					<?php if ( $pueblo_feature ) : ?>
						<?php $pueblo_feature_url = ! empty( $pueblo_feature['url'] ) ? $pueblo_feature['url'] : $pueblo_innovation_url; ?>
						<article class="innovation-feature"<?php echo $pueblo_feature_mark ? ' data-mark="' . esc_attr( $pueblo_feature_mark ) . '"' : ''; ?>>
							<div class="innovation-feature-copy">
								<span class="innovation-feature-kicker">
									<?php esc_html_e( 'Juego destacado', 'pueblo-2027' ); ?>
									<?php if ( $pueblo_feature_state ) : ?>
										<span aria-hidden="true"> · </span><?php echo esc_html( $pueblo_feature_state ); ?>
									<?php endif; ?>
									<?php if ( $pueblo_feature_note ) : ?>
										<span aria-hidden="true"> · </span><?php echo esc_html( $pueblo_feature_note ); ?>
									<?php endif; ?>
								</span>
								<h3><?php echo esc_html( $pueblo_feature['label'] ); ?></h3>
								<?php if ( $pueblo_feature_description ) : ?>
									<p class="innovation-feature-text"><?php echo esc_html( $pueblo_feature_description ); ?></p>
								<?php endif; ?>
								<?php if ( $pueblo_feature_facts ) : ?>
									<ul class="innovation-feature-facts" role="list">
										<?php foreach ( $pueblo_feature_facts as $pueblo_fact ) : ?>
											<li><?php echo esc_html( $pueblo_fact ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<a class="innovation-feature-link" href="<?php echo esc_url( $pueblo_feature_url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $pueblo_feature_link_label ); ?>
									<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
									<span class="sr-only"><?php esc_html_e( '(se abre en una nueva pestaña)', 'pueblo-2027' ); ?></span>
								</a>
							</div>
						</article>
					<?php endif; ?>

					<?php if ( $pueblo_secondary ) : ?>
						<div class="innovation-secondary">
							<?php foreach ( $pueblo_secondary as $pueblo_project ) : ?>
								<?php
								$pueblo_project_parts = array_map( 'trim', explode( '·', (string) $pueblo_project['text'] ) );
								$pueblo_project_state = isset( $pueblo_project_parts[1] ) ? $pueblo_project_parts[1] : '';
								$pueblo_project_note  = isset( $pueblo_project_parts[2] ) ? $pueblo_project_parts[2] : '';
								$pueblo_project_url   = ! empty( $pueblo_project['url'] ) ? $pueblo_project['url'] : $pueblo_innovation_url;
								?>
								<article class="innovation-mini">
									<?php if ( $pueblo_project_state || $pueblo_project_note ) : ?>
										<div class="innovation-mini-top">
											<?php if ( $pueblo_project_state ) : ?>
												<span class="innovation-mini-state"><?php echo esc_html( $pueblo_project_state ); ?></span>
											<?php endif; ?>
											<?php if ( $pueblo_project_note ) : ?>
												<span class="innovation-mini-note"><?php echo esc_html( $pueblo_project_note ); ?></span>
											<?php endif; ?>
										</div>
									<?php endif; ?>
									<h4><?php echo esc_html( $pueblo_project['label'] ); ?></h4>
									<?php if ( ! empty( $pueblo_project['description'] ) ) : ?>
										<p><?php echo esc_html( $pueblo_project['description'] ); ?></p>
									<?php endif; ?>
									<a class="innovation-mini-link" href="<?php echo esc_url( $pueblo_project_url ); ?>" target="_blank" rel="noopener noreferrer">
										<?php esc_html_e( 'Ver ficha', 'pueblo-2027' ); ?>
										<span class="sr-only"> <?php echo esc_html( sprintf( __( 'de %s', 'pueblo-2027' ), $pueblo_project['label'] ) ); ?></span>
										<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
										<span class="sr-only"><?php esc_html_e( '(se abre en una nueva pestaña)', 'pueblo-2027' ); ?></span>
									</a>
								</article>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $pueblo_more || ( $pueblo_projects_cta && $pueblo_projects_url ) ) : ?>
					<div class="innovation-stage-foot">
						<?php if ( $pueblo_more ) : ?>
							<p><span class="innovation-more-label"><?php esc_html_e( 'También', 'pueblo-2027' ); ?></span> <?php echo esc_html( $pueblo_more ); ?></p>
						<?php endif; ?>
						<?php if ( $pueblo_projects_cta && $pueblo_projects_url ) : ?>
							<a class="innovation-catalog-link" href="<?php echo esc_url( $pueblo_projects_url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $pueblo_projects_cta ); ?>
								<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
								<span class="sr-only"><?php esc_html_e( '(se abre en una nueva pestaña)', 'pueblo-2027' ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<div class="innovation-empty">
				<p><?php esc_html_e( 'Explora el catálogo completo de Infinity.', 'pueblo-2027' ); ?></p>
				<?php if ( $pueblo_projects_cta && $pueblo_projects_url ) : ?>
					<a class="innovation-catalog-link" href="<?php echo esc_url( $pueblo_projects_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html( $pueblo_projects_cta ); ?>
						<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
						<span class="sr-only"><?php esc_html_e( '(se abre en una nueva pestaña)', 'pueblo-2027' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $pueblo_proofline || ( $pueblo_contact_url && $pueblo_contact_label ) ) : ?>
			<div class="innovation-foot">
				<?php if ( $pueblo_proofline ) : ?>
					<div class="innovation-proof">
						<span class="innovation-proof-label"><?php esc_html_e( 'Un laboratorio con producto', 'pueblo-2027' ); ?></span>
						<p><?php echo esc_html( $pueblo_proofline ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( $pueblo_contact_url && $pueblo_contact_label ) : ?>
					<a class="innovation-contact" href="<?php echo esc_url( $pueblo_contact_url ); ?>">
						<?php echo esc_html( $pueblo_contact_label ); ?>
						<?php pueblo_the_icon( 'arrow-diagonal' ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
