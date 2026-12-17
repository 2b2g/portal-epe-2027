<?php
/**
 * Tipo de contenido «Servicio».
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra el CPT de servicios.
 */
function pueblo_register_servicio() {
	register_post_type(
		'servicio',
		array(
			'labels'             => array(
				'name'               => __( 'Servicios', 'pueblo-2027' ),
				'singular_name'      => __( 'Servicio', 'pueblo-2027' ),
				'add_new_item'       => __( 'Añadir servicio', 'pueblo-2027' ),
				'edit_item'          => __( 'Editar servicio', 'pueblo-2027' ),
				'new_item'           => __( 'Nuevo servicio', 'pueblo-2027' ),
				'view_item'          => __( 'Ver servicio', 'pueblo-2027' ),
				'search_items'       => __( 'Buscar servicios', 'pueblo-2027' ),
				'not_found'          => __( 'No hay servicios', 'pueblo-2027' ),
				'all_items'          => __( 'Todos los servicios', 'pueblo-2027' ),
				'menu_name'          => __( 'Servicios', 'pueblo-2027' ),
			),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_icon'          => 'dashicons-list-view',
			'menu_position'      => 21,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'            => array( 'slug' => 'servicios', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'pueblo_register_servicio' );

/**
 * Caja de detalles del servicio.
 */
function pueblo_servicio_meta_box() {
	add_meta_box(
		'pueblo_servicio_meta',
		__( 'Detalles del servicio', 'pueblo-2027' ),
		'pueblo_servicio_meta_box_render',
		'servicio',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'pueblo_servicio_meta_box' );

/**
 * Contenido de la caja de detalles.
 *
 * @param WP_Post $post Entrada.
 */
function pueblo_servicio_meta_box_render( $post ) {
	wp_nonce_field( 'pueblo_servicio_meta', 'pueblo_servicio_nonce' );

	$icon       = (string) get_post_meta( $post->ID, '_pueblo_icon', true );
	$custom_svg = (string) get_post_meta( $post->ID, '_pueblo_custom_svg', true );
	$url        = (string) get_post_meta( $post->ID, '_pueblo_url', true );
	$points     = get_post_meta( $post->ID, '_pueblo_points', true );
	$points     = is_array( $points ) ? implode( "\n", $points ) : (string) $points;

	$icons = array(
		'edit'         => __( 'Edición y diseño', 'pueblo-2027' ),
		'illustration' => __( 'Ilustración', 'pueblo-2027' ),
		'print'        => __( 'Impresión', 'pueblo-2027' ),
		'digital'      => __( 'Contenidos digitales', 'pueblo-2027' ),
		'globe'        => __( 'Comercio exterior', 'pueblo-2027' ),
		'custom'       => __( 'SVG personalizado', 'pueblo-2027' ),
	);
	?>
	<p>
		<label for="pueblo_icon"><strong><?php esc_html_e( 'Icono', 'pueblo-2027' ); ?></strong></label>
		<select name="pueblo_icon" id="pueblo_icon" style="width:100%">
			<?php foreach ( $icons as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $icon, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p id="pueblo-custom-svg-wrap" style="<?php echo 'custom' === $icon ? '' : 'display:none;'; ?>">
		<label for="pueblo_custom_svg"><strong><?php esc_html_e( 'Código SVG', 'pueblo-2027' ); ?></strong></label>
		<textarea name="pueblo_custom_svg" id="pueblo_custom_svg" rows="6" style="width:100%; font-family:monospace; font-size:12px;" placeholder="&lt;svg ...&gt;...&lt;/svg&gt;"><?php echo esc_textarea( $custom_svg ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Pega aquí el código SVG completo (incluyendo la etiqueta &lt;svg&gt;). Debe ser cuadrado y usar currentColor para el color.', 'pueblo-2027' ); ?></span>
	</p>
	<p>
		<label for="pueblo_url"><strong><?php esc_html_e( 'Enlace', 'pueblo-2027' ); ?></strong></label>
		<input type="url" name="pueblo_url" id="pueblo_url" value="<?php echo esc_attr( $url ); ?>" style="width:100%" placeholder="https://">
		<span class="description"><?php esc_html_e( 'Si se deja vacío, enlaza a la página de contacto.', 'pueblo-2027' ); ?></span>
	</p>
	<p>
		<label for="pueblo_points"><strong><?php esc_html_e( 'Detalles breves', 'pueblo-2027' ); ?></strong></label>
		<textarea name="pueblo_points" id="pueblo_points" rows="4" style="width:100%" placeholder="<?php esc_attr_e( 'Un detalle por línea', 'pueblo-2027' ); ?>"><?php echo esc_textarea( $points ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Se muestran como una lista breve bajo el resumen.', 'pueblo-2027' ); ?></span>
	</p>
	<p class="description"><?php esc_html_e( 'El resumen se muestra en la portada. El orden se ajusta con Atributos de página.', 'pueblo-2027' ); ?></p>
	<script>
		jQuery(function($){
			$('#pueblo_icon').on('change', function(){
				$('#pueblo-custom-svg-wrap').toggle(this.value === 'custom');
			});
		});
	</script>
	<?php
}

/**
 * Guarda los detalles del servicio.
 *
 * @param int $post_id ID.
 */
function pueblo_servicio_meta_save( $post_id ) {
	if ( ! isset( $_POST['pueblo_servicio_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['pueblo_servicio_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'pueblo_servicio_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$allowed_icons = array( 'edit', 'illustration', 'print', 'digital', 'globe', 'custom' );
	$icon          = isset( $_POST['pueblo_icon'] ) ? sanitize_key( wp_unslash( $_POST['pueblo_icon'] ) ) : 'edit';
	$url           = isset( $_POST['pueblo_url'] ) ? esc_url_raw( wp_unslash( $_POST['pueblo_url'] ) ) : '';
	$raw_points    = isset( $_POST['pueblo_points'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pueblo_points'] ) ) : '';
	$points        = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw_points ) ) );
	$custom_svg    = isset( $_POST['pueblo_custom_svg'] ) ? wp_kses_post( wp_unslash( $_POST['pueblo_custom_svg'] ) ) : '';

	if ( ! in_array( $icon, $allowed_icons, true ) ) {
		$icon = 'edit';
	}

	update_post_meta( $post_id, '_pueblo_icon', $icon );
	update_post_meta( $post_id, '_pueblo_custom_svg', $custom_svg );
	update_post_meta( $post_id, '_pueblo_url', $url );
	update_post_meta( $post_id, '_pueblo_points', array_values( $points ) );
}
add_action( 'save_post_servicio', 'pueblo_servicio_meta_save' );

/**
 * Crea los servicios iniciales al activar el tema.
 */
function pueblo_seed_services() {
	if ( get_option( 'pueblo_services_seeded' ) ) {
		return;
	}

	if ( ! post_type_exists( 'servicio' ) ) {
		pueblo_register_servicio();
	}

	$existing = get_posts(
		array(
			'post_type'      => 'servicio',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'any',
		)
	);

	if ( empty( $existing ) ) {
		foreach ( pueblo_service_defaults() as $index => $service ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'servicio',
					'post_status'  => 'publish',
					'post_title'   => $service['title'],
					'post_excerpt' => $service['text'],
					'post_content' => '',
					'menu_order'   => $index + 1,
				),
				true
			);

			if ( ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_pueblo_icon', $service['icon'] );
				update_post_meta( $post_id, '_pueblo_url', $service['url'] );
				update_post_meta( $post_id, '_pueblo_points', isset( $service['points'] ) ? $service['points'] : array() );
			}
		}
	}

	update_option( 'pueblo_services_seeded', 1 );
}
add_action( 'after_switch_theme', 'pueblo_seed_services' );