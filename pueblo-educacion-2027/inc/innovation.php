<?php
/**
 * Laboratorio de innovación: proyectos destacados de la portada.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve los tres proyectos de Infinity que se muestran en la portada.
 *
 * @return array
 */
function pueblo_innovation_projects() {
	$projects = array(
		array(
			'label'       => pueblo_mod( 'pueblo_innovation_project_1_label' ),
			'text'        => pueblo_mod( 'pueblo_innovation_project_1_text' ),
			'description' => pueblo_mod( 'pueblo_innovation_project_1_description' ),
			'features'    => pueblo_mod( 'pueblo_innovation_project_1_features' ),
			'url'         => pueblo_mod( 'pueblo_innovation_project_1_url' ),
		),
		array(
			'label'       => pueblo_mod( 'pueblo_innovation_project_2_label' ),
			'text'        => pueblo_mod( 'pueblo_innovation_project_2_text' ),
			'description' => pueblo_mod( 'pueblo_innovation_project_2_description' ),
			'url'         => pueblo_mod( 'pueblo_innovation_project_2_url' ),
		),
		array(
			'label'       => pueblo_mod( 'pueblo_innovation_project_3_label' ),
			'text'        => pueblo_mod( 'pueblo_innovation_project_3_text' ),
			'description' => pueblo_mod( 'pueblo_innovation_project_3_description' ),
			'url'         => pueblo_mod( 'pueblo_innovation_project_3_url' ),
		),
	);

	return apply_filters( 'pueblo_innovation_projects', $projects );
}
