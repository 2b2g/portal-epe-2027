<?php
/**
 * Ofertas de negocio.
 *
 * Permite publicar oportunidades comerciales con una ficha propia,
 * un archivo en /ofertas/ y una selección en la portada.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra el tipo de contenido «Oferta de negocio».
 */
function pueblo_register_oferta() {
	register_post_type(
		'oferta',
		array(
			'labels'             => array(
				'name'               => __( 'Ofertas de negocio', 'pueblo-2027' ),
				'singular_name'      => __( 'Oferta de negocio', 'pueblo-2027' ),
				'add_new_item'       => __( 'Añadir oferta', 'pueblo-2027' ),
				'edit_item'          => __( 'Editar oferta', 'pueblo-2027' ),
				'new_item'           => __( 'Nueva oferta', 'pueblo-2027' ),
				'view_item'          => __( 'Ver oferta', 'pueblo-2027' ),
				'search_items'       => __( 'Buscar ofertas', 'pueblo-2027' ),
				'not_found'          => __( 'No hay ofertas', 'pueblo-2027' ),
				'all_items'          => __( 'Todas las ofertas', 'pueblo-2027' ),
				'menu_name'          => __( 'Ofertas', 'pueblo-2027' ),
				'archives'           => __( 'Ofertas de negocio', 'pueblo-2027' ),
			),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'has_archive'        => 'ofertas',
			'hierarchical'       => false,
			'menu_icon'          => 'dashicons-megaphone',
			'menu_position'      => 22,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'rewrite'            => array(
				'slug'       => 'ofertas',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'pueblo_register_oferta' );

/**
 * Tipos de oferta disponibles.
 *
 * @return array
 */
function pueblo_offer_types() {
	return array(
		'derechos'      => __( 'Derechos y licencias', 'pueblo-2027' ),
		'distribucion'  => __( 'Distribución y ventas', 'pueblo-2027' ),
		'servicios'     => __( 'Servicios editoriales', 'pueblo-2027' ),
		'impresion'     => __( 'Impresión y producción', 'pueblo-2027' ),
		'internacional' => __( 'Comercio exterior', 'pueblo-2027' ),
		'otra'          => __( 'Otra oferta', 'pueblo-2027' ),
	);
}

/**
 * Caja de datos de la oferta.
 */
function pueblo_offer_meta_box() {
	add_meta_box(
		'pueblo_offer_meta',
		__( 'Datos de la oferta', 'pueblo-2027' ),
		'pueblo_offer_meta_box_render',
		'oferta',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'pueblo_offer_meta_box' );

/**
 * Contenido de la caja de datos.
 *
 * @param WP_Post $post Entrada.
 */
function pueblo_offer_meta_box_render( $post ) {
	wp_nonce_field( 'pueblo_offer_meta', 'pueblo_offer_nonce' );

	$types     = pueblo_offer_types();
	$type      = (string) get_post_meta( $post->ID, '_pueblo_offer_type', true );
	$type      = isset( $types[ $type ] ) ? $type : 'servicios';
	$deadline  = (string) get_post_meta( $post->ID, '_pueblo_offer_deadline', true );
	$cta_url   = (string) get_post_meta( $post->ID, '_pueblo_offer_cta_url', true );
	$cta       = (string) get_post_meta( $post->ID, '_pueblo_offer_cta_label', true );
	$featured  = get_post_meta( $post->ID, '_pueblo_offer_featured', true );
	?>
	<p>
		<label for="pueblo_offer_type"><strong><?php esc_html_e( 'Tipo de oferta', 'pueblo-2027' ); ?></strong></label>
		<select name="pueblo_offer_type" id="pueblo_offer_type" style="width:100%">
			<?php foreach ( $types as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $type, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="pueblo_offer_featured"><strong><?php esc_html_e( 'Destacada en portada', 'pueblo-2027' ); ?></strong></label>
		<label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
			<input type="checkbox" name="pueblo_offer_featured" id="pueblo_offer_featured" value="1" <?php checked( $featured, '1' ); ?>>
			<span><?php esc_html_e( 'Mostrar esta oferta primero en la portada', 'pueblo-2027' ); ?></span>
		</label>
	</p>
	<p>
		<label for="pueblo_offer_deadline"><strong><?php esc_html_e( 'Vigencia', 'pueblo-2027' ); ?></strong></label>
		<input type="date" name="pueblo_offer_deadline" id="pueblo_offer_deadline" value="<?php echo esc_attr( $deadline ); ?>" style="width:100%">
		<span class="description"><?php esc_html_e( 'Opcional. Se muestra como «Vigente hasta».', 'pueblo-2027' ); ?></span>
	</p>
	<p>
		<label for="pueblo_offer_cta_label"><strong><?php esc_html_e( 'Texto del botón', 'pueblo-2027' ); ?></strong></label>
		<input type="text" name="pueblo_offer_cta_label" id="pueblo_offer_cta_label" value="<?php echo esc_attr( $cta ); ?>" style="width:100%" placeholder="<?php esc_attr_e( 'Quiero más información', 'pueblo-2027' ); ?>">
	</p>
	<p>
		<label for="pueblo_offer_cta_url"><strong><?php esc_html_e( 'Enlace del botón', 'pueblo-2027' ); ?></strong></label>
		<input type="url" name="pueblo_offer_cta_url" id="pueblo_offer_cta_url" value="<?php echo esc_attr( $cta_url ); ?>" style="width:100%" placeholder="https://">
		<span class="description"><?php esc_html_e( 'Si se deja vacío, enlaza a Contacto.', 'pueblo-2027' ); ?></span>
	</p>
	<p class="description"><?php esc_html_e( 'El resumen se muestra en las tarjetas. La oferta se publica como una entrada normal.', 'pueblo-2027' ); ?></p>
	<?php
}

/**
 * Guarda los datos de la oferta.
 *
 * @param int $post_id ID.
 */
function pueblo_offer_meta_save( $post_id ) {
	if ( ! isset( $_POST['pueblo_offer_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['pueblo_offer_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'pueblo_offer_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$types     = array_keys( pueblo_offer_types() );
	$type      = isset( $_POST['pueblo_offer_type'] ) ? sanitize_key( wp_unslash( $_POST['pueblo_offer_type'] ) ) : 'servicios';
	$deadline  = isset( $_POST['pueblo_offer_deadline'] ) ? sanitize_text_field( wp_unslash( $_POST['pueblo_offer_deadline'] ) ) : '';
	$cta_url   = isset( $_POST['pueblo_offer_cta_url'] ) ? esc_url_raw( wp_unslash( $_POST['pueblo_offer_cta_url'] ) ) : '';
	$cta       = isset( $_POST['pueblo_offer_cta_label'] ) ? sanitize_text_field( wp_unslash( $_POST['pueblo_offer_cta_label'] ) ) : '';
	$featured  = isset( $_POST['pueblo_offer_featured'] ) ? '1' : '0';

	if ( ! in_array( $type, $types, true ) ) {
		$type = 'servicios';
	}

	if ( $deadline && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $deadline ) ) {
		$deadline = '';
	}

	update_post_meta( $post_id, '_pueblo_offer_type', $type );
	update_post_meta( $post_id, '_pueblo_offer_deadline', $deadline );
	update_post_meta( $post_id, '_pueblo_offer_cta_url', $cta_url );
	update_post_meta( $post_id, '_pueblo_offer_cta_label', $cta );
	update_post_meta( $post_id, '_pueblo_offer_featured', $featured );
}
add_action( 'save_post_oferta', 'pueblo_offer_meta_save' );

/**
 * Etiqueta del tipo de oferta.
 *
 * @param int $post_id ID.
 * @return string
 */
function pueblo_offer_type_label( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$types   = pueblo_offer_types();
	$type    = (string) get_post_meta( $post_id, '_pueblo_offer_type', true );

	return isset( $types[ $type ] ) ? $types[ $type ] : __( 'Oferta de negocio', 'pueblo-2027' );
}

/**
 * Vigencia formateada.
 *
 * @param int $post_id ID.
 * @return string
 */
function pueblo_offer_deadline( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$raw     = (string) get_post_meta( $post_id, '_pueblo_offer_deadline', true );

	if ( ! $raw ) {
		return '';
	}

	$timestamp = strtotime( $raw );

	return $timestamp ? date_i18n( 'd.m.Y', $timestamp ) : '';
}

/**
 * URL del botón de una oferta.
 *
 * @param int $post_id ID.
 * @return string
 */
function pueblo_offer_cta_url( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$url     = (string) get_post_meta( $post_id, '_pueblo_offer_cta_url', true );

	return $url ? $url : pueblo_contact_url();
}

/**
 * Texto del botón de una oferta.
 *
 * @param int $post_id ID.
 * @return string
 */
function pueblo_offer_cta_label( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$label   = (string) get_post_meta( $post_id, '_pueblo_offer_cta_label', true );

	return $label ? $label : __( 'Quiero más información', 'pueblo-2027' );
}

/**
 * URL del archivo de ofertas.
 *
 * @return string
 */
function pueblo_offer_archive_url() {
	$url = get_post_type_archive_link( 'oferta' );

	return $url ? $url : home_url( '/ofertas/' );
}

/**
 * Columnas del listado de ofertas.
 *
 * @param array $columns Columnas.
 * @return array
 */
function pueblo_offer_admin_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['pueblo_offer_type']     = __( 'Tipo', 'pueblo-2027' );
			$new['pueblo_offer_deadline'] = __( 'Vigencia', 'pueblo-2027' );
		}
	}

	return $new;
}
add_filter( 'manage_oferta_posts_columns', 'pueblo_offer_admin_columns' );

/**
 * Pinta las columnas de ofertas.
 *
 * @param string $column  Columna.
 * @param int    $post_id ID.
 */
function pueblo_offer_admin_column_content( $column, $post_id ) {
	if ( 'pueblo_offer_type' === $column ) {
		echo esc_html( pueblo_offer_type_label( $post_id ) );
	}

	if ( 'pueblo_offer_deadline' === $column ) {
		$deadline = pueblo_offer_deadline( $post_id );
		echo $deadline ? esc_html( $deadline ) : '—';
	}
}
add_action( 'manage_oferta_posts_custom_column', 'pueblo_offer_admin_column_content', 10, 2 );

/**
 * Texto de ayuda en el título de una oferta.
 *
 * @param string $text Texto.
 * @return string
 */
function pueblo_offer_enter_title( $text ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( $screen && 'oferta' === $screen->post_type ) {
		return __( 'Título de la oferta', 'pueblo-2027' );
	}

	return $text;
}
add_filter( 'enter_title_here', 'pueblo_offer_enter_title' );

/**
 * Refresca las reglas de enlace al activar el tema.
 */
function pueblo_offer_flush_rewrite() {
	if ( ! post_type_exists( 'oferta' ) ) {
		pueblo_register_oferta();
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'pueblo_offer_flush_rewrite', 20 );
