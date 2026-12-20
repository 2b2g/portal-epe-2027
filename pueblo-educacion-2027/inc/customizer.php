<?php
/**
 * Personalizador: todo el contenido editorial de la portada y del pie.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores por defecto del tema.
 *
 * @return array
 */
function pueblo_defaults() {
	static $defaults = null;

	if ( null !== $defaults ) {
		return $defaults;
	}

	$years = max( 1, (int) gmdate( 'Y' ) - 1967 );

	$defaults = array(
		// Identidad y contacto.
		'pueblo_contact_url'        => '',
		'pueblo_email'              => 'comercial@editorialpueblo.cu',
		'pueblo_phone'              => '',
		'pueblo_address'            => "3ra A e/ 46 y 60, Miramar\nPlaya, La Habana, Cuba",
		'pueblo_facebook'           => 'https://www.facebook.com/PuebloEditorial/',
		'pueblo_instagram'          => 'https://www.instagram.com/puebloeditorial',
		'pueblo_x'                  => 'https://x.com/PuebloEditorial',
		'pueblo_youtube'            => 'https://www.youtube.com/@epueblo',
		'pueblo_linkedin'           => 'https://www.linkedin.com/in/editorial-pueblo-y-educacion/',
		'pueblo_privacy_url'        => '',

		// Portada: hero.
		'pueblo_hero_eyebrow'       => 'Editorial cubana desde 1967',
		'pueblo_hero_title'         => 'Leer el presente.',
		'pueblo_hero_accent'        => 'Imaginar el futuro.',
		'pueblo_hero_text'          => 'Conocimiento que educa, historias que acompañan y nuevas formas de acercar la cultura a cada generación.',
		'pueblo_hero_cta_label'     => 'Explorar catálogo',
		'pueblo_hero_cta_url'       => '',
		'pueblo_hero_alt_label'     => 'Conocer la editorial',
		'pueblo_hero_alt_url'       => '',
		'pueblo_hero_image'         => 0,
		'pueblo_hero_image_alt'     => 'Composición artística de libros, páginas y una palma azul',
		'pueblo_hero_label'         => "Libros para\ntoda la vida",
		'pueblo_hero_note'          => 'Educación · Cultura · Innovación',
		'pueblo_stat_1_value'       => (string) $years,
		'pueblo_stat_1_label'       => 'años haciendo libros',
		'pueblo_stat_2_value'       => '4 000',
		'pueblo_stat_2_label'       => 'obras publicadas',
		'pueblo_stat_3_value'       => '10',
		'pueblo_stat_3_label'       => 'países de colaboración',

		// Portada: catálogo.
		'pueblo_catalog_eyebrow'    => 'Catálogo',
		'pueblo_catalog_title'      => 'Una biblioteca',
		'pueblo_catalog_accent'     => 'que se abre.',
		'pueblo_catalog_text'       => 'Una selección que cambia en cada visita.',
		'pueblo_catalog_button'     => 'Explorar todo el catálogo',
		'pueblo_catalog_url'        => 'https://catalogo.epe.gemined.cu/',
		'pueblo_cubaeduca_url'      => 'https://biblioteca.cubaeduca.cu/s/biblioteca-cubaeduca/page/inicio',
		'pueblo_cubaeduca_text'     => 'Los libros de la educación cubana también se pueden encontrar en la plataforma CubaEduca.',
		'pueblo_cubaeduca_label'    => 'Visitar la Biblioteca CubaEduca',
		'pueblo_catalog_api_key'    => '',
		'pueblo_catalog_limit'      => 10,

		// Portada: manifiesto.
		'pueblo_manifesto_eyebrow'  => 'La editorial · desde 1967',
		'pueblo_manifesto_title'    => 'Más que libros,',
		'pueblo_manifesto_accent'   => 'una escuela editorial',
		'pueblo_manifesto_title_2'  => 'que mira al futuro.',
		'pueblo_manifesto_lead'     => 'Desde 1967, publicamos los libros que acompañan la escuela cubana.',
		'pueblo_manifesto_text'     => 'Reunimos redacción, corrección, ilustración, diseño, composición, impresión y acabado. Publicamos libros de texto, literatura infantil y juvenil, materiales para docentes y familias, y contenidos digitales; también acompañamos a autores e instituciones con servicios editoriales y poligráficos.',
		'pueblo_manifesto_link'     => 'Conoce la editorial',
		'pueblo_manifesto_url'      => '',
		'pueblo_manifesto_number'   => (string) $years,

		// Portada: Infinity · proyectos de innovación.
		'pueblo_innovation_eyebrow'         => 'Infinity · Laboratorio de innovación',
		'pueblo_innovation_title'           => 'Lo que ya',
		'pueblo_innovation_accent'          => 'se puede probar.',
		'pueblo_innovation_text'            => 'Juegos y plataformas para aprender, crear y jugar juntos. Esto es lo que el laboratorio ya tiene en el catálogo.',
		'pueblo_innovation_projects_label'  => 'Infinity / catálogo 2027',
		'pueblo_innovation_projects_meta'   => '5 juegos · 2 plataformas',
		'pueblo_innovation_projects_cta'    => 'Ver los 7 proyectos',
		'pueblo_innovation_projects_url'    => 'https://infinity.epe.gemined.cu/proyectos/',
		'pueblo_innovation_project_1_label' => 'ATOMIX',
		'pueblo_innovation_project_1_text'  => 'Videojuego de química · En producción',
		'pueblo_innovation_project_1_url'   => 'https://infinity.epe.gemined.cu/atomix/',
		'pueblo_innovation_project_1_description' => 'La tabla periódica convertida en un universo jugable. Para repasar química sin depender de internet ni de una cuenta.',
		'pueblo_innovation_project_1_features'    => '118 elementos, 5 modos, Sin cuenta, Funciona offline',
		'pueblo_innovation_project_2_label' => 'GARABATI',
		'pueblo_innovation_project_2_text'  => 'Preescritura · En producción · 3–6 años',
		'pueblo_innovation_project_2_url'   => 'https://infinity.epe.gemined.cu/garabati/',
		'pueblo_innovation_project_2_description' => '8 trazos, 27 letras y 10 dígitos con voz en español para la primera escritura.',
		'pueblo_innovation_project_3_label' => 'VOIDCORE',
		'pueblo_innovation_project_3_text'  => 'Plataforma multijugador · En producción · Para equipos',
		'pueblo_innovation_project_3_url'   => 'https://infinity.epe.gemined.cu/proyectos/voidcore/',
		'pueblo_innovation_project_3_description' => 'Multijugador como servicio: validación, pruebas y partidas sin montar infraestructura propia.',
		'pueblo_innovation_stat_1_value'    => '07',
		'pueblo_innovation_stat_2_value'    => '04',
		'pueblo_innovation_stat_3_value'    => '02',
		'pueblo_innovation_proofline'       => '5 juegos + 2 plataformas en 6 áreas de experimentación. Cuatro ya están en producción.',
		'pueblo_innovation_more'            => 'Musicalilístico · CUENTAS · LEX · LIRA',
		'pueblo_innovation_contact_email'   => 'infinity@epe.gemined.cu',
		'pueblo_innovation_cta_label'       => 'Escribir a Infinity',
		'pueblo_innovation_url'             => 'https://infinity.epe.gemined.cu/',

		// Página: La editorial.
		'pueblo_editorial_kicker'          => 'La editorial · desde 1967',
		'pueblo_editorial_lead'            => 'Una casa que aprendió a durar.',
		'pueblo_editorial_intro'           => 'Desde 1967 publicamos los libros que acompañan la escuela cubana. Hoy reunimos edición, diseño, ilustración, impresión y contenidos digitales en una misma casa.',
		'pueblo_editorial_history_title'   => 'Nuestra historia',
		'pueblo_editorial_history_text'    => 'La historia de la editorial se entiende mejor como una conversación entre generaciones: la que escribió los primeros textos y la que hoy imagina nuevas formas de aprender.',
		'pueblo_editorial_mission'         => 'Publicar libros y contenidos educativos y culturales que acompañen la formación de estudiantes, docentes y familias, con rigor editorial, pertinencia cubana y vocación de servicio.',
		'pueblo_editorial_vision'          => 'Ser una casa editorial de referencia en Cuba y el Caribe, capaz de unir la tradición del libro con nuevas formas de aprender y de leer.',
		'pueblo_editorial_quote'           => 'Un libro de texto es una conversación que dura generaciones.',
		'pueblo_editorial_quote_cite'      => 'Equipo editorial',
		'pueblo_editorial_directors_title' => 'El equipo que sostiene el catálogo.',
		'pueblo_editorial_directors_text'  => 'Las direcciones que conducen el trabajo editorial, de la primera idea al lector.',
		'pueblo_editorial_structure_title' => 'Las direcciones',
		'pueblo_editorial_director_1_role'  => 'Dirección General',
		'pueblo_editorial_director_2_role'  => 'Dirección de Gestión Editorial',
		'pueblo_editorial_director_3_role'  => 'Dirección de Producción',
		'pueblo_editorial_director_4_role'  => 'Dirección Comercial',
		'pueblo_editorial_director_5_role'  => 'Dirección de Contenidos Digitales',
		'pueblo_editorial_director_1_name'  => '',
		'pueblo_editorial_director_2_name'  => '',
		'pueblo_editorial_director_3_name'  => '',
		'pueblo_editorial_director_4_name'  => '',
		'pueblo_editorial_director_5_name'  => '',
		'pueblo_editorial_work_title'      => 'Del manuscrito al lector.',
		'pueblo_editorial_work_text'       => 'Acompañamos cada proyecto con un equipo integral: edición y diseño, ilustración, impresión, contenidos digitales y comercio exterior. También ofrecemos venta mayorista, exportación de publicaciones y derechos de autores cubanos.',
		'pueblo_editorial_cta_label'       => 'Escríbenos',
		'pueblo_editorial_cta_url'         => '',

		// Portada: servicios.
		'pueblo_services_eyebrow'            => 'Lo que hacemos',
		'pueblo_services_title'              => 'De la primera idea',
		'pueblo_services_accent'             => 'al lector',
		'pueblo_services_text'               => 'Un equipo editorial y poligráfico integral: del manuscrito al libro impreso o digital.',
		'pueblo_services_autoplay'           => 'false',
		'pueblo_services_autoplay_interval'  => '5000',
		'pueblo_services_show_arrows'        => 'true',
		'pueblo_services_show_dots'          => 'true',

		// Portada: ofertas de negocio.
		'pueblo_offers_eyebrow'     => 'Oportunidades',
		'pueblo_offers_title'       => 'Ofertas de',
		'pueblo_offers_accent'      => 'negocio',
		'pueblo_offers_text'        => 'Oportunidades comerciales, derechos y servicios para editoriales, instituciones y distribuidores.',
		'pueblo_offers_link'        => 'Ver todas las ofertas',
		'pueblo_offers_limit'       => 3,

		// Portada: voces y saberes.
		'pueblo_journal_eyebrow'    => 'Voces y saberes',
		'pueblo_journal_title'      => 'Ideas que se',
		'pueblo_journal_accent'     => 'comparten',
		'pueblo_journal_link'       => 'Ver todas las historias',
		'pueblo_journal_url'        => '',
		'pueblo_journal_limit'      => 3,

		// Boletín.
		'pueblo_newsletter_eyebrow' => 'Boletín',
		'pueblo_newsletter_title'   => 'Voces y saberes,',
		'pueblo_newsletter_accent'  => 'en tu correo.',
		'pueblo_newsletter_note'    => 'Te escribimos poco y solo cuando hay algo que vale la pena leer.',
		'pueblo_newsletter_thanks'  => 'Gracias. Ya estás suscrito al boletín.',

		// Pie.
		'pueblo_footer_tagline'     => "Contenidos educativos y culturales\nque transforman el aprendizaje.",
		'pueblo_footer_credit'      => 'Hecho en Cuba, para el mundo.',
	);

	return $defaults;
}

/**
 * Devuelve el valor de un ajuste del tema.
 *
 * @param string $key Clave.
 * @return mixed
 */
function pueblo_mod( $key ) {
	$defaults = pueblo_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return get_theme_mod( $key, $default );
}

/**
 * Registra un campo de forma concisa.
 *
 * @param WP_Customize_Manager $wp_customize Personalizador.
 * @param string               $id           ID del ajuste.
 * @param string               $section      Sección.
	 * @param string               $label        Etiqueta.
	 * @param string               $type         Tipo: text, textarea, url, email, number, password, image.
	 * @param string               $description  Descripción.
	 */
function pueblo_add_field( $wp_customize, $id, $section, $label, $type = 'text', $description = '' ) {
	$defaults = pueblo_defaults();
	$default  = isset( $defaults[ $id ] ) ? $defaults[ $id ] : '';

	$sanitize = 'sanitize_text_field';
	if ( 'textarea' === $type ) {
		$sanitize = 'sanitize_textarea_field';
	} elseif ( 'url' === $type ) {
		$sanitize = 'esc_url_raw';
	} elseif ( 'email' === $type ) {
		$sanitize = 'sanitize_email';
	} elseif ( 'number' === $type ) {
		$sanitize = 'absint';
	} elseif ( 'password' === $type ) {
		$sanitize = 'sanitize_text_field';
	} elseif ( 'image' === $type ) {
		$sanitize = 'absint';
	}

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		)
	);

	if ( 'image' === $type ) {
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$id,
				array(
					'label'       => $label,
					'section'     => $section,
					'mime_type'   => 'image',
					'description' => $description,
				)
			)
		);
		return;
	}

	$wp_customize->add_control(
		$id,
		array(
			'label'       => $label,
			'section'     => $section,
			'type'        => 'textarea' === $type ? 'textarea' : $type,
			'description' => $description,
		)
	);
}

/**
 * Personalizador.
 *
 * @param WP_Customize_Manager $wp_customize Personalizador.
 */
function pueblo_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'pueblo_panel',
		array(
			'title'       => __( 'Tema Pueblo y Educación', 'pueblo-2027' ),
			'description' => __( 'Contenido de la portada, el boletín y el pie. Los menús se gestionan en Apariencia → Menús.', 'pueblo-2027' ),
			'priority'    => 20,
		)
	);

	$wp_customize->add_section( 'pueblo_identity', array( 'title' => __( 'Identidad y contacto', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 10 ) );
	$wp_customize->add_section( 'pueblo_hero', array( 'title' => __( 'Portada: encabezado', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 20 ) );
	$wp_customize->add_section( 'pueblo_catalog_section', array( 'title' => __( 'Portada: catálogo', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 30 ) );
	$wp_customize->add_section( 'pueblo_manifesto_section', array( 'title' => __( 'Portada: propósito', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 40 ) );
	$wp_customize->add_section(
		'pueblo_innovation_section',
		array(
			'title'       => __( 'Portada: Infinity · innovación', 'pueblo-2027' ),
			'description' => __( 'Un escaparate con tres proyectos reales: ATOMIX como destacado, GARABATI y VOIDCORE como fichas secundarias. Incluye cifras, descripciones, datos del producto, enlace al catálogo y correo de contacto. Los proyectos con el título vacío no se muestran.', 'pueblo-2027' ),
			'panel'       => 'pueblo_panel',
			'priority'    => 42,
		)
	);
	$wp_customize->add_section(
		'pueblo_editorial_section',
		array(
			'title'       => __( 'Página: La editorial', 'pueblo-2027' ),
			'description' => __( 'Historia, misión, visión y direcciones. Los nombres de las direcciones se muestran en la mancheta; si un nombre queda vacío, se publica solo el cargo.', 'pueblo-2027' ),
			'panel'       => 'pueblo_panel',
			'priority'    => 45,
		)
	);
	$wp_customize->add_section( 'pueblo_services_section', array( 'title' => __( 'Portada: servicios', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 50, 'description' => __( 'El carrusel muestra los servicios creados en el menú «Servicios».', 'pueblo-2027' ) ) );
	$wp_customize->add_section( 'pueblo_offers_section', array( 'title' => __( 'Portada: ofertas de negocio', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 60 ) );
	$wp_customize->add_section( 'pueblo_journal_section', array( 'title' => __( 'Portada: voces y saberes', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 70 ) );
	$wp_customize->add_section( 'pueblo_footer_section', array( 'title' => __( 'Pie de página', 'pueblo-2027' ), 'panel' => 'pueblo_panel', 'priority' => 80 ) );

	// Identidad.
	pueblo_add_field( $wp_customize, 'pueblo_contact_url', 'pueblo_identity', __( 'Enlace de «Contáctanos»', 'pueblo-2027' ), 'url', __( 'Si se deja vacío se busca una página de contacto.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_email', 'pueblo_identity', __( 'Correo de contacto', 'pueblo-2027' ), 'email' );
	pueblo_add_field( $wp_customize, 'pueblo_phone', 'pueblo_identity', __( 'Teléfono', 'pueblo-2027' ), 'text' );
	pueblo_add_field( $wp_customize, 'pueblo_address', 'pueblo_identity', __( 'Dirección', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_facebook', 'pueblo_identity', 'Facebook', 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_instagram', 'pueblo_identity', 'Instagram', 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_x', 'pueblo_identity', 'X (Twitter)', 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_youtube', 'pueblo_identity', 'YouTube', 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_linkedin', 'pueblo_identity', 'LinkedIn', 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_privacy_url', 'pueblo_identity', __( 'Enlace a la política de privacidad', 'pueblo-2027' ), 'url' );

	// Hero.
	pueblo_add_field( $wp_customize, 'pueblo_hero_eyebrow', 'pueblo_hero', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_hero_title', 'pueblo_hero', __( 'Titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_hero_accent', 'pueblo_hero', __( 'Titular en cursiva', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_hero_text', 'pueblo_hero', __( 'Entradilla', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_hero_cta_label', 'pueblo_hero', __( 'Botón principal', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_hero_cta_url', 'pueblo_hero', __( 'Enlace del botón principal', 'pueblo-2027' ), 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_hero_alt_label', 'pueblo_hero', __( 'Enlace secundario', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_hero_alt_url', 'pueblo_hero', __( 'URL del enlace secundario', 'pueblo-2027' ), 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_hero_image', 'pueblo_hero', __( 'Imagen principal', 'pueblo-2027' ), 'image', __( 'Si se deja vacía se usa la ilustración incluida en el tema.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_hero_image_alt', 'pueblo_hero', __( 'Texto alternativo de la imagen', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_hero_label', 'pueblo_hero', __( 'Etiqueta sobre la imagen', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_hero_note', 'pueblo_hero', __( 'Nota vertical', 'pueblo-2027' ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		pueblo_add_field( $wp_customize, 'pueblo_stat_' . $i . '_value', 'pueblo_hero', sprintf( __( 'Cifra %d: valor', 'pueblo-2027' ), $i ) );
		pueblo_add_field( $wp_customize, 'pueblo_stat_' . $i . '_label', 'pueblo_hero', sprintf( __( 'Cifra %d: etiqueta', 'pueblo-2027' ), $i ) );
	}

	// Catálogo.
	pueblo_add_field( $wp_customize, 'pueblo_catalog_eyebrow', 'pueblo_catalog_section', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_catalog_title', 'pueblo_catalog_section', __( 'Titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_catalog_accent', 'pueblo_catalog_section', __( 'Titular en cursiva', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_catalog_text', 'pueblo_catalog_section', __( 'Entradilla', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_catalog_button', 'pueblo_catalog_section', __( 'Botón', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_catalog_url', 'pueblo_catalog_section', __( 'Enlace del catálogo', 'pueblo-2027' ), 'url', __( 'Si se deja vacío se usa la URL base del catálogo digital.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_catalog_api_key', 'pueblo_catalog_section', __( 'Clave de la API del catálogo', 'pueblo-2027' ), 'password', __( 'Opcional. Permite leer la API v1 con datos completos. Si se deja vacía, el tema usa el endpoint público del catálogo. También puedes definir PUEBLO_CATALOG_API_KEY en wp-config.php.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_catalog_limit', 'pueblo_catalog_section', __( 'Libros en portada', 'pueblo-2027' ), 'number', __( 'Entre 3 y 10 títulos. La selección cambia al azar en cada visita.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_cubaeduca_url', 'pueblo_catalog_section', __( 'Enlace a la Biblioteca CubaEduca', 'pueblo-2027' ), 'url', __( 'Referencia a los libros de la educación cubana. Se muestra en el catálogo y en la página La editorial. Si se deja vacío, el enlace no se muestra.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_cubaeduca_text', 'pueblo_catalog_section', __( 'CubaEduca: texto de la referencia', 'pueblo-2027' ), 'textarea', __( 'Se muestra en el catálogo de la portada y en la página La editorial. Si se deja vacío, solo se muestra el enlace.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_cubaeduca_label', 'pueblo_catalog_section', __( 'CubaEduca: texto del enlace', 'pueblo-2027' ), 'text', __( 'Si se deja vacío, el enlace no se muestra.', 'pueblo-2027' ) );

	// Manifiesto.
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_eyebrow', 'pueblo_manifesto_section', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_title', 'pueblo_manifesto_section', __( 'Titular, primera línea', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_accent', 'pueblo_manifesto_section', __( 'Titular, línea en cursiva', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_title_2', 'pueblo_manifesto_section', __( 'Titular, cierre', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_lead', 'pueblo_manifesto_section', __( 'Frase destacada', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_text', 'pueblo_manifesto_section', __( 'Texto', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_link', 'pueblo_manifesto_section', __( 'Enlace', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_url', 'pueblo_manifesto_section', __( 'URL del enlace', 'pueblo-2027' ), 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_manifesto_number', 'pueblo_manifesto_section', __( 'Cifra de fondo', 'pueblo-2027' ) );

	// Infinity · proyectos de innovación.
	pueblo_add_field( $wp_customize, 'pueblo_innovation_eyebrow', 'pueblo_innovation_section', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_title', 'pueblo_innovation_section', __( 'Titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_accent', 'pueblo_innovation_section', __( 'Titular en cursiva', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_text', 'pueblo_innovation_section', __( 'Entradilla', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_url', 'pueblo_innovation_section', __( 'URL base de Infinity', 'pueblo-2027' ), 'url', __( 'Si se deja vacía se usa https://infinity.epe.gemined.cu/.', 'pueblo-2027' ) );

	for ( $i = 1; $i <= 3; $i++ ) {
		pueblo_add_field( $wp_customize, 'pueblo_innovation_project_' . $i . '_label', 'pueblo_innovation_section', sprintf( __( 'Proyecto %d: título', 'pueblo-2027' ), $i ) );
		pueblo_add_field( $wp_customize, 'pueblo_innovation_project_' . $i . '_text', 'pueblo_innovation_section', sprintf( __( 'Proyecto %d: tipo, estado y detalle', 'pueblo-2027' ), $i ), 'text', __( 'Separa los datos con puntos medios (·). El tercer dato es opcional; por ejemplo: Preescritura · En producción · 3–6 años.', 'pueblo-2027' ) );
		pueblo_add_field( $wp_customize, 'pueblo_innovation_project_' . $i . '_description', 'pueblo_innovation_section', sprintf( __( 'Proyecto %d: descripción breve', 'pueblo-2027' ), $i ), 'textarea' );
		pueblo_add_field( $wp_customize, 'pueblo_innovation_project_' . $i . '_url', 'pueblo_innovation_section', sprintf( __( 'Proyecto %d: URL', 'pueblo-2027' ), $i ), 'url', __( 'Si se deja vacía, el proyecto enlaza a la portada de Infinity.', 'pueblo-2027' ) );
	}

	pueblo_add_field( $wp_customize, 'pueblo_innovation_project_1_features', 'pueblo_innovation_section', __( 'Proyecto 1: datos destacados', 'pueblo-2027' ), 'text', __( 'Separa cada dato con una coma. El primero se usa como cifra de fondo si empieza por un número.', 'pueblo-2027' ) );

	pueblo_add_field( $wp_customize, 'pueblo_innovation_stat_1_value', 'pueblo_innovation_section', __( 'Cifra: proyectos', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_stat_2_value', 'pueblo_innovation_section', __( 'Cifra: en producción', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_stat_3_value', 'pueblo_innovation_section', __( 'Cifra: prototipos jugables', 'pueblo-2027' ) );

	pueblo_add_field( $wp_customize, 'pueblo_innovation_projects_label', 'pueblo_innovation_section', __( 'Catálogo: antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_projects_meta', 'pueblo_innovation_section', __( 'Catálogo: detalle', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_projects_cta', 'pueblo_innovation_section', __( 'Catálogo: texto del enlace', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_projects_url', 'pueblo_innovation_section', __( 'Catálogo: URL', 'pueblo-2027' ), 'url', __( 'Si se deja vacía se usa la URL de Infinity seguida de /proyectos/.', 'pueblo-2027' ) );

	pueblo_add_field( $wp_customize, 'pueblo_innovation_more', 'pueblo_innovation_section', __( 'Otros proyectos', 'pueblo-2027' ), 'text', __( 'Se muestra como una línea de texto junto al enlace del catálogo.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_proofline', 'pueblo_innovation_section', __( 'Cierre: texto de síntesis', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_contact_email', 'pueblo_innovation_section', __( 'Contacto: correo de Infinity', 'pueblo-2027' ), 'email' );
	pueblo_add_field( $wp_customize, 'pueblo_innovation_cta_label', 'pueblo_innovation_section', __( 'Contacto: texto del enlace', 'pueblo-2027' ) );

	// La editorial.
	pueblo_add_field( $wp_customize, 'pueblo_editorial_kicker', 'pueblo_editorial_section', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_lead', 'pueblo_editorial_section', __( 'Frase de portada', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_intro', 'pueblo_editorial_section', __( 'Entradilla', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_history_title', 'pueblo_editorial_section', __( 'Historia: titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_history_text', 'pueblo_editorial_section', __( 'Historia: entradilla', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_mission', 'pueblo_editorial_section', __( 'Misión', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_vision', 'pueblo_editorial_section', __( 'Visión', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_quote', 'pueblo_editorial_section', __( 'Cita de cierre', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_quote_cite', 'pueblo_editorial_section', __( 'Autoría de la cita', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_directors_title', 'pueblo_editorial_section', __( 'Direcciones: titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_directors_text', 'pueblo_editorial_section', __( 'Direcciones: entradilla', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_structure_title', 'pueblo_editorial_section', __( 'Estructura: titular', 'pueblo-2027' ) );

	for ( $i = 1; $i <= 5; $i++ ) {
		pueblo_add_field( $wp_customize, 'pueblo_editorial_director_' . $i . '_role', 'pueblo_editorial_section', sprintf( __( 'Dirección %d: cargo', 'pueblo-2027' ), $i ) );
		pueblo_add_field( $wp_customize, 'pueblo_editorial_director_' . $i . '_name', 'pueblo_editorial_section', sprintf( __( 'Dirección %d: nombre del director', 'pueblo-2027' ), $i ), 'text', __( 'Si se deja vacío, la mancheta muestra solo el cargo.', 'pueblo-2027' ) );
	}

	pueblo_add_field( $wp_customize, 'pueblo_editorial_work_title', 'pueblo_editorial_section', __( 'Nuestro trabajo: titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_work_text', 'pueblo_editorial_section', __( 'Nuestro trabajo: texto', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_cta_label', 'pueblo_editorial_section', __( 'Botón de contacto', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_editorial_cta_url', 'pueblo_editorial_section', __( 'Enlace del botón de contacto', 'pueblo-2027' ), 'url', __( 'Si se deja vacío se usa la página de contacto.', 'pueblo-2027' ) );

	// Servicios.
	pueblo_add_field( $wp_customize, 'pueblo_services_eyebrow', 'pueblo_services_section', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_services_title', 'pueblo_services_section', __( 'Titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_services_accent', 'pueblo_services_section', __( 'Titular en cursiva', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_services_text', 'pueblo_services_section', __( 'Entradilla', 'pueblo-2027' ), 'textarea' );

	pueblo_add_field( $wp_customize, 'pueblo_services_autoplay', 'pueblo_services_section', __( 'Autoplay', 'pueblo-2027' ), 'text', __( 'Activar autoplay (true/false).', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_services_autoplay_interval', 'pueblo_services_section', __( 'Intervalo autoplay (ms)', 'pueblo-2027' ), 'number', __( 'Milisegundos entre slides (ej. 5000).', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_services_show_arrows', 'pueblo_services_section', __( 'Mostrar flechas', 'pueblo-2027' ), 'text', __( 'true/false.', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_services_show_dots', 'pueblo_services_section', __( 'Mostrar puntos', 'pueblo-2027' ), 'text', __( 'true/false.', 'pueblo-2027' ) );

	// Ofertas de negocio.
	pueblo_add_field( $wp_customize, 'pueblo_offers_eyebrow', 'pueblo_offers_section', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_offers_title', 'pueblo_offers_section', __( 'Titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_offers_accent', 'pueblo_offers_section', __( 'Titular en cursiva', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_offers_text', 'pueblo_offers_section', __( 'Entradilla', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_offers_link', 'pueblo_offers_section', __( 'Enlace a todas las ofertas', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_offers_limit', 'pueblo_offers_section', __( 'Ofertas en portada', 'pueblo-2027' ), 'number' );

	// Revista.
	pueblo_add_field( $wp_customize, 'pueblo_journal_eyebrow', 'pueblo_journal_section', __( 'Antetítulo', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_journal_title', 'pueblo_journal_section', __( 'Titular', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_journal_accent', 'pueblo_journal_section', __( 'Titular en cursiva', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_journal_link', 'pueblo_journal_section', __( 'Enlace', 'pueblo-2027' ) );
	pueblo_add_field( $wp_customize, 'pueblo_journal_url', 'pueblo_journal_section', __( 'URL del enlace', 'pueblo-2027' ), 'url' );
	pueblo_add_field( $wp_customize, 'pueblo_journal_limit', 'pueblo_journal_section', __( 'Historias en portada', 'pueblo-2027' ), 'number' );

	// Boletín.
	// Pie.
	pueblo_add_field( $wp_customize, 'pueblo_footer_tagline', 'pueblo_footer_section', __( 'Lema del pie', 'pueblo-2027' ), 'textarea' );
	pueblo_add_field( $wp_customize, 'pueblo_footer_credit', 'pueblo_footer_section', __( 'Crédito inferior', 'pueblo-2027' ) );
}
add_action( 'customize_register', 'pueblo_customize_register' );
