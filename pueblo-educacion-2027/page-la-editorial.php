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

while ( have_posts() ) : the_post();

$pueblo_history = pueblo_editorial_history();
?><main id="contenido" class="editorial-page">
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

	<section class="editorial-principles" aria-label="<?php esc_attr_e( 'Misión y visión', 'pueblo-2027' ); ?>">
		<div class="editorial-principles-inner">
			<div class="editorial-principles-grid">
				<div class="editorial-principle">
					<span><?php esc_html_e( 'Misión', 'pueblo-2027' ); ?></span>
					<p><?php echo esc_html( pueblo_mod( 'pueblo_editorial_mission' ) ); ?></p>
				</div>
				<div class="editorial-principle">
					<span><?php esc_html_e( 'Visión', 'pueblo-2027' ); ?></span>
					<p><?php echo esc_html( pueblo_mod( 'pueblo_editorial_vision' ) ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="editorial-presentation" id="presentacion">
		<div class="editorial-presentation-media">
			<iframe src="https://www.youtube.com/embed/AaKZ_GqXAn0" title="<?php esc_attr_e( 'Presentación institucional', 'pueblo-2027' ); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
		</div>
		<div class="editorial-presentation-copy">
			<p class="editorial-detail">
				<?php esc_html_e( 'Durante décadas, nuestras páginas han acompañado a generaciones de maestros, estudiantes y familias en cada aula del país. En este corto video institucional te invitamos a conocer por dentro quiénes somos, cuál es nuestra misión, cómo trabajamos cada proyecto editorial y cómo seguimos evolucionando hacia los nuevos formatos digitales para llevar el conocimiento cada vez más lejos.', 'pueblo-2027' ); ?>
			</p>
			<p class="editorial-detail">
				<?php esc_html_e( 'Gracias a nuestros autores, editores, diseñadores, especialistas y lectores por ser el motor que mantiene viva nuestra labor. ¡Seguimos educando, innovando y creando futuro!', 'pueblo-2027' ); ?>
			</p>
			<?php $pueblo_cubaeduca_url   = pueblo_mod( 'pueblo_cubaeduca_url' ); ?>
			<?php $pueblo_cubaeduca_text  = pueblo_mod( 'pueblo_cubaeduca_text' ); ?>
			<?php $pueblo_cubaeduca_label = pueblo_mod( 'pueblo_cubaeduca_label' ); ?>
			<?php if ( $pueblo_cubaeduca_url && $pueblo_cubaeduca_label ) : ?>
				<p class="editorial-detail">
					<?php if ( $pueblo_cubaeduca_text ) : ?><?php echo esc_html( $pueblo_cubaeduca_text ); ?><?php endif; ?>
					<a class="text-link" href="<?php echo esc_url( $pueblo_cubaeduca_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $pueblo_cubaeduca_label ); ?> <?php pueblo_the_icon( 'arrow-diagonal' ); ?></a>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<section class="editorial-structure" id="estructura" aria-labelledby="editorial-structure-title">
		<div class="editorial-section-head">
			<span class="eyebrow"><?php esc_html_e( 'Estructura organizativa', 'pueblo-2027' ); ?></span>
			<h2 id="editorial-structure-title"><?php echo esc_html( pueblo_mod( 'pueblo_editorial_structure_title' ) ); ?></h2>
		</div>
		<div class="editorial-structure-grid">
			<?php
			$structure = array(
				array(
					'title' => __( 'Dirección General', 'pueblo-2027' ),
					'role' => __( 'Dirige, coordina y supervisa el funcionamiento integral de la empresa, garantizando el cumplimiento de sus objetivos estratégicos y políticas institucionales.', 'pueblo-2027' ),
					'areas' => array(
						__( 'Asesoría Jurídica', 'pueblo-2027' ),
						__( 'Asesoría de Seguridad y Protección', 'pueblo-2027' ),
						__( 'Asesoría de Cuadros', 'pueblo-2027' ),
						__( 'Asistencia de Dirección', 'pueblo-2027' ),
						__( 'Grupo de Seguridad Interna, integrado por la Jefa de Custodios y su equipo', 'pueblo-2027' ),
					),
				),
				array(
					'title' => __( 'Dirección de Comunicación y Desarrollo', 'pueblo-2027' ),
					'role' => __( 'Conduce los procesos estratégicos de gestión del capital humano, comunicación institucional, gestión documental, organización y desarrollo empresarial, así como la coordinación de proyectos, la innovación y la mejora continua. Promueve el desarrollo profesional, la atención a los trabajadores y el fortalecimiento de la gestión institucional.', 'pueblo-2027' ),
					'areas' => array(
						__( 'Grupo de Capital Humano', 'pueblo-2027' ),
					),
				),
				array(
					'title' => __( 'Dirección de Finanzas y Operaciones', 'pueblo-2027' ),
					'role' => __( 'Garantiza una gestión eficiente de los recursos financieros, materiales y tecnológicos de la empresa, mediante la planificación económica, el control contable, la gestión de inversiones, el aseguramiento logístico, el mantenimiento y el desarrollo informático, contribuyendo a la sostenibilidad y al fortalecimiento del control interno.', 'pueblo-2027' ),
					'areas' => array(
						__( 'Grupo de Contabilidad', 'pueblo-2027' ),
						__( 'Grupo Técnico y de Desarrollo', 'pueblo-2027' ),
						__( 'Grupo de Logística', 'pueblo-2027' ),
					),
				),
				array(
					'title' => __( 'Dirección Editorial', 'pueblo-2027' ),
					'role' => __( 'Gestiona los procesos de edición, diseño y composición de publicaciones, priorizando la literatura docente y la diversificación de los servicios editoriales especializados. Garantiza la calidad científica, estética y político-ideológica de los contenidos.', 'pueblo-2027' ),
					'areas' => array(
						__( 'Grupo de Diseño y Composición', 'pueblo-2027' ),
						__( 'Grupo de Edición', 'pueblo-2027' ),
					),
				),
				array(
					'title' => __( 'Dirección de Negocios', 'pueblo-2027' ),
					'role' => __( 'Impulsa el crecimiento y la competitividad empresarial mediante la identificación de oportunidades comerciales, el desarrollo de nuevas líneas de negocios y la gestión eficiente de los procesos de producción y comercialización de productos y servicios editoriales y poligráficos.', 'pueblo-2027' ),
					'areas' => array(
						__( 'Grupo Comercial', 'pueblo-2027' ),
						__( 'Grupo de Planificación y Control de la Producción', 'pueblo-2027' ),
						__( 'Taller Poligráfico', 'pueblo-2027' ),
					),
				),
			);

			foreach ( $structure as $index => $dir ) {
				?>
				<article class="editorial-structure-card<?php echo 0 === $index ? ' editorial-structure-card--lead' : ''; ?>">
					<h3><?php echo esc_html( $dir['title'] ); ?></h3>
					<p><?php echo esc_html( $dir['role'] ); ?></p>
					<ul class="editorial-structure-areas">
						<?php foreach ( $dir['areas'] as $area ) : ?>
							<li><?php echo esc_html( $area ); ?></li>
						<?php endforeach; ?>
					</ul>
				</article>
				<?php if ( 0 === $index ) : ?>
					<div class="editorial-structure-connector" aria-hidden="true"></div>
				<?php endif; ?>
				<?php } ?>
		</div>
	</section>

	<section class="editorial-history" id="historia" aria-labelledby="editorial-history-title">
		<div class="editorial-section-head">
			<h2 id="editorial-history-title"><?php echo esc_html( pueblo_mod( 'pueblo_editorial_history_title' ) ); ?></h2>
			<p><?php echo esc_html( pueblo_mod( 'pueblo_editorial_history_text' ) ); ?></p>
		</div>
		<div class="editorial-history-list">
			<?php foreach ( $pueblo_history as $item ): ?>
				<div class="editorial-history-item">
					<span class="editorial-history-year"><?php echo esc_html( $item['year'] ); ?></span>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endwhile;

get_footer();