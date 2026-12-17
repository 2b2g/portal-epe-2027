<?php
/**
 * La editorial: relato, principios y direcciones.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hitos de la historia editorial - ORDENADOS CRONOLÓGICAMENTE.
 *
 * @return array
 */
function pueblo_editorial_history() {
	$history = array(
		array(
			'year'       => '1967',
			'date_sort'  => '1967-04-27',
			'title'      => __( 'Antecedente institucional', 'pueblo-2027' ),
			'text'       => __( 'Creación del Instituto Cubano del Libro; Pueblo y Educación surge entre sus estructuras editoriales especializadas para garantizar los textos de la escuela cubana.', 'pueblo-2027' ),
			'type'       => 'milestone',
			'badge'      => __( 'Fundación', 'pueblo-2027' ),
			'badge_class' => 'badge-origin',
		),
		array(
			'year'       => '1970',
			'date_sort'  => '1970-01-01',
			'title'      => __( 'Plan de Perfeccionamiento Educativo', 'pueblo-2027' ),
			'text'       => __( 'Inicio del Plan de Perfeccionamiento del Sistema Nacional de Educación. La editorial se convierte en pieza clave para la renovación curricular y la actualización masiva de libros de texto.', 'pueblo-2027' ),
			'type'       => 'context',
		),
		array(
			'year'       => '1971',
			'date_sort'  => '1971-11-25',
			'title'      => __( 'Fundación formal', 'pueblo-2027' ),
			'text'       => __( '25 de noviembre: la Editorial queda formalmente constituida y asume la producción sistemática de libros de texto para todos los niveles de enseñanza.', 'pueblo-2027' ),
			'type'       => 'milestone',
			'badge'      => __( 'Oficial', 'pueblo-2027' ),
			'badge_class' => 'badge-official',
		),
		array(
			'year'       => '1991',
			'date_sort'  => '1991-01-01',
			'title'      => __( 'Periodo especial: resistencia artesanal', 'pueblo-2027' ),
			'text'       => __( 'Dificultades productivas y reducción de plantilla. El colectivo recupera artesanalmente la producción de libros escolares, garantizando el inicio de curso sin interrupciones.', 'pueblo-2027' ),
			'type'       => 'resilience',
			'badge'      => __( 'Resiliencia', 'pueblo-2027' ),
			'badge_class' => 'badge-resilience',
		),
		array(
			'year'       => '1994',
			'date_sort'  => '1994-01-01',
			'title'      => __( 'Nace la revista *Educación*', 'pueblo-2027' ),
			'text'       => __( 'La Editorial comienza la publicación de la revista *Educación*, órgano de reflexión pedagógica que acompañará a docentes y directivos por décadas.', 'pueblo-2027' ),
			'type'       => 'product',
		),
		array(
			'year'       => '2002',
			'date_sort'  => '2002-01-01',
			'title'      => __( 'Imprenta Braille: inclusión real', 'pueblo-2027' ),
			'text'       => __( 'Creación de una imprenta Braille en una unidad empresarial de base. Primer libro producido: *Había una vez*. Desde entonces, libros escolares y literatura infantil accesibles para estudiantes ciegos y con baja visión.', 'pueblo-2027' ),
			'type'       => 'milestone',
			'badge'      => __( 'Accesibilidad', 'pueblo-2027' ),
			'badge_class' => 'badge-accessibility',
			'featured'   => true,
			'featured_data' => array(
				'icon'   => 'accessibility',
				'stats'  => array(
					__( 'Primer título Braille', 'pueblo-2027' ) => '*Había una vez*',
					__( 'Destinatarios', 'pueblo-2027' ) => 'Estudiantes ciegos y baja visión',
				),
			),
		),
		array(
			'year'       => '2007',
			'date_sort'  => '2007-11-25',
			'title'      => __( 'Coordinación nacional de libros de texto', 'pueblo-2027' ),
			'text'       => __( '25 de noviembre: en el 40.º aniversario, se reconoce a la Editorial como coordinadora del proceso integral de elaboración, edición, producción y distribución de los libros de texto del país.', 'pueblo-2027' ),
			'type'       => 'milestone',
			'badge'      => __( 'Liderazgo', 'pueblo-2027' ),
			'badge_class' => 'badge-leadership',
			'group_year' => '2007',
		),
		array(
			'year'       => '2007',
			'date_sort'  => '2007-11-25',
			'title'      => __( 'Programa «Yo, sí puedo»: alfabetización global', 'pueblo-2027' ),
			'text'       => __( 'La Editorial produce cartillas y manuales para el programa de alfabetización «Yo, sí puedo», utilizados en más de 26 países. Una contribución de alcance internacional reconocida por la UNESCO.', 'pueblo-2027' ),
			'type'       => 'milestone',
			'badge'      => __( 'Impacto global', 'pueblo-2027' ),
			'badge_class' => 'badge-global',
			'featured'   => true,
			'featured_data' => array(
				'icon'   => 'globe',
				'stats'  => array(
					__( 'Países', 'pueblo-2027' ) => '26+',
					__( 'Programa', 'pueblo-2027' ) => 'Yo, sí puedo',
				),
			),
			'group_year' => '2007',
		),
		array(
			'year'       => '2021',
			'date_sort'  => '2021-01-01',
			'title'      => __( 'Renovación de identidad gráfica', 'pueblo-2027' ),
			'text'       => __( 'Actualización del sistema visual institucional: logotipo, paleta, tipografía y aplicaciones. Una identidad que honra la historia y abraza lo digital.', 'pueblo-2027' ),
			'type'       => 'evolution',
		),
		array(
			'year'       => '2023',
			'date_sort'  => '2023-01-01',
			'title'      => __( 'Rediseño de la literatura escolar: 500+ títulos', 'pueblo-2027' ),
			'text'       => __( 'Proyecto conjunto con el Instituto Central de Ciencias Pedagógicas y el ISDI: rediseño integral de más de 500 títulos (libros, cuadernos, programas, orientaciones) para primera infancia, primaria, secundaria, preuniversitario y educación especial. Edición, diseño, pedagogía y producción en un solo flujo multidisciplinar.', 'pueblo-2027' ),
			'type'       => 'milestone',
			'badge'      => __( 'Transformación', 'pueblo-2027' ),
			'badge_class' => 'badge-transformation',
			'featured'   => true,
			'featured_data' => array(
				'icon'   => 'layers',
				'stats'  => array(
					__( 'Títulos rediseñados', 'pueblo-2027' ) => '500+',
					__( 'Socios', 'pueblo-2027' ) => 'ICCP + ISDI',
					__( 'Niveles', 'pueblo-2027' ) => '5 subsistemas',
				),
			),
		),
		array(
			'year'       => '2025–2026',
			'date_sort'  => '2025-01-01',
			'title'      => __( 'Editorial transmedia: papel, audio, digital', 'pueblo-2027' ),
			'text'       => __( 'Presencia institucional con servicios editoriales, contenidos digitales, audiolibros y recursos transmediales. Más de 4 000 obras en catálogo y proyección en diez países. La casa editorial que aprendió a durar, hoy imagina nuevas formas de leer y aprender.', 'pueblo-2027' ),
			'type'       => 'present',
			'badge'      => __( 'Hoy', 'pueblo-2027' ),
			'badge_class' => 'badge-present',
		),
	);

	// Ordenar por date_sort cronológicamente
	usort( $history, function( $a, $b ) {
		return strcmp( $a['date_sort'], $b['date_sort'] );
	} );

	return apply_filters( 'pueblo_editorial_history', $history );
}

/**
 * Direcciones de la editorial y nombres de sus responsables.
 *
 * Los nombres se cargan desde el Personalizador. Si aún no se han
 * publicado, la mancheta muestra solo la dirección y su función.
 *
 * @return array
 */
function pueblo_editorial_directions() {
	$notes = array(
		1 => __( 'Conduce la estrategia editorial y la relación con el sistema educacional.', 'pueblo-2027' ),
		2 => __( 'Coordina la edición, la corrección, el diseño y la ilustración de cada título.', 'pueblo-2027' ),
		3 => __( 'Asegura la impresión, el acabado y la distribución del catálogo.', 'pueblo-2027' ),
		4 => __( 'Atiende las ventas, la exportación y los derechos de autores.', 'pueblo-2027' ),
		5 => __( 'Desarrolla audiolibros, recursos educativos y experiencias transmedia.', 'pueblo-2027' ),
	);

	$directions = array();

	for ( $i = 1; $i <= 5; $i++ ) {
		$role = trim( (string) pueblo_mod( 'pueblo_editorial_director_' . $i . '_role' ) );

		if ( '' === $role ) {
			continue;
		}

		$directions[] = array(
			'role' => $role,
			'name' => trim( (string) pueblo_mod( 'pueblo_editorial_director_' . $i . '_name' ) ),
			'text' => isset( $notes[ $i ] ) ? $notes[ $i ] : '',
		);
	}

	return apply_filters( 'pueblo_editorial_directions', $directions );
}
