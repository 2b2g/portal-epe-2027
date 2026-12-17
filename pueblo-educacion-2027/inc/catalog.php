<?php
/**
 * Catálogo digital externo.
 *
 * La portada muestra una selección curada de títulos del catálogo digital.
 * Los datos se consultan en la API pública y se guardan en una caché corta
 * para no depender de la disponibilidad del servicio en cada visita.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL base del catálogo digital.
 *
 * @return string
 */
function pueblo_catalog_base_url() {
	$url = apply_filters( 'pueblo_catalog_base_url', 'https://catalogo.epe.gemined.cu' );

	return untrailingslashit( $url );
}

/**
 * Clave de la API pública v1.
 *
 * Prioridad: constante PUEBLO_CATALOG_API_KEY en wp-config.php, filtro
 * `pueblo_catalog_api_key` y, por último, el valor guardado en el Personalizador.
 *
 * @return string
 */
function pueblo_catalog_api_key() {
	$key = defined( 'PUEBLO_CATALOG_API_KEY' ) ? (string) PUEBLO_CATALOG_API_KEY : '';

	if ( '' === trim( $key ) ) {
		$key = (string) pueblo_mod( 'pueblo_catalog_api_key' );
	}

	$key = trim( (string) apply_filters( 'pueblo_catalog_api_key', $key ) );

	return str_replace( array( "\r", "\n" ), '', $key );
}

/**
 * Cantidad de títulos visibles en la portada.
 *
 * @return int
 */
function pueblo_catalog_featured_limit() {
	$limit = (int) pueblo_mod( 'pueblo_catalog_limit' );

	if ( $limit < 1 ) {
		$limit = 10;
	}

	$limit = (int) apply_filters( 'pueblo_catalog_featured_limit', $limit );

	return max( 3, min( 10, $limit ) );
}

/**
 * Consulta la API del catálogo.
 *
 * @param string $path     Ruta relativa, por ejemplo /api/v1/obras.
 * @param array  $query    Parámetros de consulta.
 * @param bool   $with_key Si se envía la clave de API.
 * @return array|WP_Error
 */
function pueblo_catalog_http_get( $path, $query = array(), $with_key = false ) {
	$url = pueblo_catalog_base_url() . '/' . ltrim( (string) $path, '/' );

	if ( ! empty( $query ) ) {
		$url = add_query_arg( $query, $url );
	}

	$headers = array( 'Accept' => 'application/json' );

	if ( $with_key ) {
		$key = pueblo_catalog_api_key();

		if ( '' === $key ) {
			return new WP_Error( 'pueblo_catalog_missing_key', __( 'No hay una clave de API configurada para el catálogo.', 'pueblo-2027' ) );
		}

		$headers['X-API-Key'] = $key;
	}

	$response = wp_remote_get(
		$url,
		array(
			'timeout'     => 5,
			'redirection' => 2,
			'headers'     => $headers,
			'user-agent'  => 'Pueblo2027/' . PUEBLO_VERSION . '; ' . home_url( '/' ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( $code < 200 || $code >= 300 ) {
		$message = __( 'La API del catálogo no respondió correctamente.', 'pueblo-2027' );

		if ( is_array( $body ) && isset( $body['error'] ) ) {
			if ( is_array( $body['error'] ) && ! empty( $body['error']['message'] ) ) {
				$message = (string) $body['error']['message'];
			} elseif ( is_string( $body['error'] ) && '' !== $body['error'] ) {
				$message = (string) $body['error'];
			}
		}

		return new WP_Error(
			'pueblo_catalog_http_' . $code,
			$message,
			array(
				'status' => $code,
				'url'    => $url,
			)
		);
	}

	if ( ! is_array( $body ) ) {
		return new WP_Error( 'pueblo_catalog_invalid_json', __( 'La API del catálogo devolvió una respuesta no válida.', 'pueblo-2027' ) );
	}

	return $body;
}

/**
 * Descarga la lista inicial de obras publicadas.
 *
 * @param bool $with_key Si se usa /api/v1 con clave.
 * @return array|WP_Error
 */
function pueblo_catalog_fetch_list( $with_key ) {
	$path = $with_key ? '/api/v1/obras' : '/api/catalog';

	$payload = pueblo_catalog_http_get(
		$path,
		array(
			'limit'  => 100,
			'offset' => 0,
		),
		$with_key
	);

	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	$items = $with_key && isset( $payload['data'] ) ? $payload['data'] : ( $payload['items'] ?? array() );
	$total = $with_key && isset( $payload['meta']['total'] ) ? $payload['meta']['total'] : ( $payload['total'] ?? 0 );

	if ( ! is_array( $items ) ) {
		return new WP_Error( 'pueblo_catalog_invalid_items', __( 'La API del catálogo no devolvió una lista de obras.', 'pueblo-2027' ) );
	}

	$items = array_values( array_filter( $items, 'is_array' ) );

	return array(
		'items'  => $items,
		'total'  => max( 0, (int) $total ),
		'source' => $with_key ? 'v1' : 'public',
	);
}

/**
 * Busca una obra concreta por su slug.
 *
 * @param string $slug     Slug.
 * @param bool   $with_key Si se usa /api/v1 con clave.
 * @return array|WP_Error
 */
function pueblo_catalog_fetch_by_slug( $slug, $with_key ) {
	$path = ( $with_key ? '/api/v1/obras/' : '/api/catalog/' ) . rawurlencode( (string) $slug );
	$payload = pueblo_catalog_http_get( $path, array(), $with_key );

	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	if ( $with_key ) {
		return isset( $payload['data'] ) && is_array( $payload['data'] ) ? $payload['data'] : array();
	}

	return is_array( $payload ) ? $payload : array();
}

/**
 * URL pública de una obra.
 *
 * @param string $slug Slug de la obra.
 * @return string
 */
function pueblo_catalog_item_url( $slug ) {
	return pueblo_catalog_base_url() . '/obra/' . rawurlencode( (string) $slug ) . '/';
}

/**
 * Slugs de los títulos que se muestran en portada.
 *
 * Se pueden cambiar desde un plugin o tema hijo con el filtro
 * `pueblo_catalog_featured_slugs`.
 *
 * @return array
 */
function pueblo_catalog_featured_slugs() {
	$slugs = apply_filters(
		'pueblo_catalog_featured_slugs',
		array(
			'un-nuevo-concepto-de-educacion-infantil-63',
			'didactica-teoria-y-practica-9',
			'jose-marti-instruccion-y-educacion-46',
			'blanca-nieve-31',
			'las-ultimas-aventuras-de-sandokan-35',
			'compendio-de-pedagogia-12',
		)
	);

	$slugs = array_filter( array_map( 'sanitize_title', (array) $slugs ) );

	return array_values( array_unique( $slugs ) );
}

/**
 * Devuelve la portada real de una obra, si existe.
 *
 * La API puede devolver una portada generada (data URI). En ese caso se
 * prefiere la portada tipográfica del tema para no mostrar imágenes genéricas.
 *
 * @param array $item Obra original.
 * @return string
 */
function pueblo_catalog_cover_url( $item ) {
	if ( ! is_array( $item ) ) {
		return '';
	}

	if ( ! empty( $item['portadaAutoGenerada'] ) || ! empty( $item['coverAutoGenerated'] ) ) {
		return '';
	}

	$candidates = array();

	foreach ( array( 'portadaUrl', 'portada', 'imagenPortada' ) as $field ) {
		if ( ! empty( $item[ $field ] ) && is_string( $item[ $field ] ) ) {
			$candidates[] = $item[ $field ];
		}
	}

	foreach ( $candidates as $candidate ) {
		$candidate = trim( (string) $candidate );

		if ( '' === $candidate || 0 === strpos( $candidate, 'data:' ) ) {
			continue;
		}

		if ( 0 === strpos( $candidate, '/' ) ) {
			$candidate = pueblo_catalog_base_url() . $candidate;
		}

		if ( 0 === strpos( $candidate, 'http://' ) || 0 === strpos( $candidate, 'https://' ) ) {
			return esc_url_raw( $candidate );
		}
	}

	return '';
}

/**
 * Normaliza una obra de la API para usarla en la portada.
 *
 * Acepta tanto el esquema de /api/v1 (data/meta) como el del endpoint público
 * /api/catalog (items/total), y conserva los campos que falten.
 *
 * @param array $item Obra original.
 * @return array
 */
function pueblo_catalog_normalize_item( $item ) {
	if ( ! is_array( $item ) ) {
		return array();
	}

	$title = isset( $item['titulo'] ) ? trim( wp_strip_all_tags( (string) $item['titulo'] ) ) : '';
	$slug  = isset( $item['slug'] ) ? sanitize_title( (string) $item['slug'] ) : '';

	if ( '' === $title || '' === $slug ) {
		return array();
	}

	$genres = array();
	if ( ! empty( $item['generos'] ) && is_array( $item['generos'] ) ) {
		foreach ( $item['generos'] as $genre ) {
			if ( is_array( $genre ) ) {
				$genre = $genre['nombre'] ?? '';
			}

			$genre = sanitize_text_field( wp_strip_all_tags( (string) $genre ) );

			if ( '' !== $genre ) {
				$genres[] = $genre;
			}
		}
	}

	$category = ! empty( $genres ) ? $genres[0] : '';

	if ( '' === $category && ! empty( $item['tematica'] ) ) {
		$category = sanitize_text_field( (string) $item['tematica'] );
	}

	if ( '' === $category ) {
		$category = __( 'Catálogo', 'pueblo-2027' );
	}

	$level = ! empty( $item['nivelEducativo'] ) ? sanitize_text_field( (string) $item['nivelEducativo'] ) : '';

	if ( '' === $level && ! empty( $item['publicoDirigido'] ) ) {
		$level = sanitize_text_field( (string) $item['publicoDirigido'] );
	}

	if ( '' === $level ) {
		$level = __( 'General', 'pueblo-2027' );
	}

	$subtitle = ! empty( $item['subtitulo'] ) ? sanitize_text_field( wp_strip_all_tags( (string) $item['subtitulo'] ) ) : '';

	$synopsis = '';
	if ( ! empty( $item['sinopsis'] ) ) {
		$synopsis = wp_trim_words( wp_strip_all_tags( (string) $item['sinopsis'] ), 32, '…' );
	}

	if ( '' === $synopsis ) {
		$synopsis = $subtitle;
	}

	$authors = array();
	if ( ! empty( $item['autores'] ) && is_array( $item['autores'] ) ) {
		foreach ( $item['autores'] as $author ) {
			if ( is_array( $author ) ) {
				$name = trim( (string) ( $author['nombre'] ?? '' ) . ' ' . (string) ( $author['apellidos'] ?? '' ) );
			} else {
				$name = (string) $author;
			}

			$name = sanitize_text_field( wp_strip_all_tags( $name ) );

			if ( '' !== $name ) {
				$authors[] = $name;
			}
		}
	}

	$formats_data = isset( $item['formatos'] ) && is_array( $item['formatos'] ) ? $item['formatos'] : array();
	$formats      = array();

	if ( ! empty( $item['pdfDisponible'] ) || ! empty( $formats_data['pdf'] ) || in_array( 'pdf', $formats_data, true ) ) {
		$formats[] = 'PDF';
	}
	if ( ! empty( $item['epub2Disponible'] ) || ! empty( $item['epub3Disponible'] ) || ! empty( $formats_data['epub2'] ) || ! empty( $formats_data['epub3'] ) || in_array( 'epub2', $formats_data, true ) || in_array( 'epub3', $formats_data, true ) || in_array( 'epub', $formats_data, true ) ) {
		$formats[] = 'EPUB';
	}
	if ( ! empty( $item['audioDisponible'] ) || ! empty( $formats_data['audio'] ) || in_array( 'audio', $formats_data, true ) ) {
		$formats[] = __( 'Audio', 'pueblo-2027' );
	}
	if ( empty( $formats ) ) {
		$formats[] = __( 'Impreso', 'pueblo-2027' );
	}

	$isbn_data    = isset( $item['isbn'] ) && is_array( $item['isbn'] ) ? $item['isbn'] : array();
	$isbn         = $isbn_data['fisico'] ?? ( $item['isbnFisico'] ?? '' );
	$isbn_digital = $isbn_data['digital'] ?? ( $item['isbnDigital'] ?? '' );

	return array(
		'title'          => $title,
		'subtitle'       => $subtitle,
		'slug'           => $slug,
		'url'            => pueblo_catalog_item_url( $slug ),
		'category'       => $category,
		'level'          => $level,
		'synopsis'       => $synopsis,
		'formats'        => implode( ' · ', $formats ),
		'authors'        => $authors,
		'author'         => implode( ', ', array_slice( $authors, 0, 3 ) ),
		'isbn'           => sanitize_text_field( (string) ( $isbn ? $isbn : $isbn_digital ) ),
		'cover'          => pueblo_catalog_cover_url( $item ),
		'classification' => ! empty( $item['clasificacion'] ) ? sanitize_text_field( (string) $item['clasificacion'] ) : '',
		'updated'        => isset( $item['actualizado'] ) ? (int) $item['actualizado'] : ( isset( $item['updated_at'] ) ? (int) $item['updated_at'] : 0 ),
	);
}

/**
 * Selección de respaldo si la API no responde.
 *
 * @return array
 */
function pueblo_catalog_fallback_items() {
	$items = array(
		array(
			'slug'     => 'un-nuevo-concepto-de-educacion-infantil-63',
			'title'    => 'Un nuevo concepto de Educación Infantil',
			'category' => 'Pedagogía',
			'level'    => 'Universitario',
			'synopsis' => 'Una mirada renovadora a los primeros años de la infancia y al papel de la educación en el desarrollo de cada niño.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'didactica-teoria-y-practica-9',
			'title'    => 'Didáctica. Teoría y Práctica',
			'category' => 'Didáctica',
			'level'    => 'Universitario',
			'synopsis' => 'Herramientas teóricas y prácticas para convertir el aula en un espacio de aprendizaje desarrollador.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'jose-marti-instruccion-y-educacion-46',
			'title'    => 'José Martí: instrucción y educación',
			'category' => 'Pedagogía',
			'level'    => 'Universitario',
			'synopsis' => 'El pensamiento pedagógico de José Martí reunido para pensar la escuela y la formación ciudadana de hoy.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'blanca-nieve-31',
			'title'    => 'Blanca Nieve',
			'category' => 'Literatura infantil',
			'level'    => 'Primera Infancia',
			'synopsis' => 'Un clásico de la literatura infantil para leer en voz alta y compartir en familia.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'las-ultimas-aventuras-de-sandokan-35',
			'title'    => 'Las últimas aventuras de Sandokán',
			'category' => 'Literatura juvenil',
			'level'    => 'Infantil',
			'synopsis' => 'Aventura y memoria en una novela juvenil que invita a seguir leyendo.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'compendio-de-pedagogia-12',
			'title'    => 'Compendio de Pedagogía',
			'category' => 'Pedagogía',
			'level'    => 'Universitario',
			'synopsis' => 'Un compendio de temas esenciales para la formación y el crecimiento profesional del docente.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'pedagogia-67',
			'title'    => 'Pedagogía',
			'category' => 'Didáctica',
			'level'    => 'Universitario',
			'synopsis' => 'Una obra de referencia para comprender los fundamentos, los debates y las prácticas de la pedagogía contemporánea.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'los-hermanos-aeiou-32',
			'title'    => 'Los hermanos AEIOU',
			'category' => 'Literatura infantil',
			'level'    => 'Primera Infancia',
			'synopsis' => 'Una historia para jugar con las vocales, descubrir la lectura y compartir en voz alta.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'el-trabajo-del-logopeda-en-la-educacion-especial-desde-una-perspectiva-actual-5',
			'title'    => 'El trabajo del logopeda en la educación especial desde una perspectiva actual',
			'category' => 'Educación Especial',
			'level'    => 'Universitario',
			'synopsis' => 'Orientaciones actuales para acompañar el desarrollo del lenguaje y la comunicación en la escuela inclusiva.',
			'formats'  => 'PDF',
		),
		array(
			'slug'     => 'creatividad-innovacion-y-emprendedorismo-8',
			'title'    => 'Creatividad, innovación y Emprendedorismo',
			'category' => 'Pedagogía',
			'level'    => 'Universitario',
			'synopsis' => 'Claves para convertir la creatividad en una práctica cotidiana de aprendizaje y de emprendimiento.',
			'formats'  => 'PDF',
		),
	);

	foreach ( $items as &$item ) {
		$item['url']     = pueblo_catalog_item_url( $item['slug'] );
		$item['cover']   = '';
		$item['authors'] = array();
		$item['author']  = '';
		$item['isbn']    = '';
	}
	unset( $item );

	return $items;
}

/**
 * Descarga y normaliza todo el fondo editorial disponible.
 *
 * Se guarda completo en caché; la selección aleatoria de portada se hace
 * después, en cada carga, para que nunca quede congelada en la caché.
 *
 * @return array|WP_Error
 */
function pueblo_catalog_remote_pool() {
	$with_key = '' !== pueblo_catalog_api_key();
	$list     = pueblo_catalog_fetch_list( $with_key );

	if ( is_wp_error( $list ) && $with_key ) {
		$list = pueblo_catalog_fetch_list( false );
	}

	if ( $with_key && ! is_wp_error( $list ) && empty( $list['items'] ) ) {
		$public = pueblo_catalog_fetch_list( false );

		if ( ! is_wp_error( $public ) && ! empty( $public['items'] ) ) {
			$list = $public;
		}
	}

	if ( is_wp_error( $list ) ) {
		return $list;
	}

	$items = array();
	$seen  = array();

	foreach ( $list['items'] as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		if ( isset( $item['estado'] ) && 'publicado' !== strtolower( (string) $item['estado'] ) ) {
			continue;
		}

		if ( array_key_exists( 'visibilidad', $item ) && ! $item['visibilidad'] ) {
			continue;
		}

		$normalized = pueblo_catalog_normalize_item( $item );

		if ( empty( $normalized['slug'] ) || empty( $normalized['title'] ) ) {
			continue;
		}

		if ( isset( $seen[ $normalized['slug'] ] ) ) {
			continue;
		}

		$items[] = $normalized;
		$seen[ $normalized['slug'] ] = true;
	}

	if ( empty( $items ) ) {
		return new WP_Error( 'pueblo_catalog_empty', __( 'El catálogo no devolvió obras publicadas.', 'pueblo-2027' ) );
	}

	return array(
		'items'   => $items,
		'total'   => max( (int) $list['total'], count( $list['items'] ), count( $items ) ),
		'source'  => $list['source'],
		'updated' => time(),
	);
}

/**
 * Fondo editorial completo, con caché y respaldo ante caídas de la API.
 *
 * @return array|WP_Error
 */
function pueblo_catalog_pool_items() {
	$cache_key = 'pueblo_catalog_pool_v4';
	$stale_key = $cache_key . '_stale';
	$cached    = get_transient( $cache_key );

	if ( is_array( $cached ) && ! empty( $cached['items'] ) ) {
		return $cached;
	}

	$data = pueblo_catalog_remote_pool();

	if ( ! is_wp_error( $data ) && ! empty( $data['items'] ) ) {
		set_transient( $cache_key, $data, 6 * HOUR_IN_SECONDS );
		set_transient( $stale_key, $data, 7 * DAY_IN_SECONDS );

		return $data;
	}

	$stale = get_transient( $stale_key );
	if ( is_array( $stale ) && ! empty( $stale['items'] ) ) {
		$stale['source'] = 'stale';
		$stale['stale']  = true;

		set_transient( $cache_key, $stale, 15 * MINUTE_IN_SECONDS );

		return $stale;
	}

	$fallback = array(
		'items'  => pueblo_catalog_fallback_items(),
		'total'  => 0,
		'source' => 'fallback',
	);

	set_transient( $cache_key, $fallback, 15 * MINUTE_IN_SECONDS );

	return $fallback;
}

/**
 * Selecciona al azar las obras que se muestran en portada.
 *
 * La selección se hace en cada carga y no se guarda en caché.
 *
 * @param int|null $limit Cantidad de obras.
 * @return array|WP_Error
 */
function pueblo_catalog_random_items( $limit = null ) {
	$pool = pueblo_catalog_pool_items();

	if ( is_wp_error( $pool ) ) {
		return $pool;
	}

	$limit = null === $limit ? pueblo_catalog_featured_limit() : (int) $limit;
	$limit = max( 3, min( 10, $limit ) );
	$items = array_values( (array) $pool['items'] );

	foreach ( $items as &$item ) {
		if ( empty( $item['url'] ) && ! empty( $item['slug'] ) ) {
			$item['url'] = pueblo_catalog_item_url( $item['slug'] );
		}

		$item['cover']  = isset( $item['cover'] ) ? $item['cover'] : '';
		$item['author'] = isset( $item['author'] ) ? $item['author'] : '';
	}
	unset( $item );

	shuffle( $items );

	$selection = array(
		'items'   => array_slice( $items, 0, $limit ),
		'total'   => isset( $pool['total'] ) ? (int) $pool['total'] : count( $items ),
		'source'  => isset( $pool['source'] ) ? $pool['source'] : 'public',
		'updated' => isset( $pool['updated'] ) ? (int) $pool['updated'] : time(),
	);

	/**
	 * Permite sustituir la selección aleatoria de la portada.
	 *
	 * @param array $selection Selección con items, total, source y updated.
	 * @param array $pool      Fondo editorial completo.
	 * @param int   $limit     Cantidad solicitada.
	 */
	return apply_filters( 'pueblo_catalog_random_items', $selection, $pool, $limit );
}

/**
 * Construye la selección consultando la API.
 *
 * Usa /api/v1 si hay clave y, si falla, cae al endpoint público /api/catalog.
 * Solo pide por separado los slugs que no aparezcan en la primera página.
 *
 * @return array|WP_Error
 */
function pueblo_catalog_remote_featured() {
	$with_key = '' !== pueblo_catalog_api_key();
	$list     = pueblo_catalog_fetch_list( $with_key );

	if ( is_wp_error( $list ) && $with_key ) {
		$list = pueblo_catalog_fetch_list( false );
	}

	if ( $with_key && ! is_wp_error( $list ) && empty( $list['items'] ) ) {
		$public = pueblo_catalog_fetch_list( false );

		if ( ! is_wp_error( $public ) && ! empty( $public['items'] ) ) {
			$list = $public;
		}
	}

	if ( is_wp_error( $list ) ) {
		return $list;
	}

	$by_slug = array();
	foreach ( $list['items'] as $item ) {
		if ( ! empty( $item['slug'] ) ) {
			$by_slug[ (string) $item['slug'] ] = $item;
		}
	}

	$items = array();
	$seen  = array();

	foreach ( pueblo_catalog_featured_slugs() as $slug ) {
		$raw = isset( $by_slug[ $slug ] ) ? $by_slug[ $slug ] : null;

		if ( ! is_array( $raw ) ) {
			$single = pueblo_catalog_fetch_by_slug( $slug, 'v1' === $list['source'] );

			if ( ! is_wp_error( $single ) && is_array( $single ) && ! empty( $single ) ) {
				$raw = $single;
			}
		}

		$normalized = pueblo_catalog_normalize_item( $raw );

		if ( ! empty( $normalized ) ) {
			$items[] = $normalized;
			$seen[ $normalized['slug'] ] = true;
		}
	}

	$target = max( 3, count( pueblo_catalog_featured_slugs() ) );

	foreach ( $list['items'] as $item ) {
		if ( count( $items ) >= $target ) {
			break;
		}

		$normalized = pueblo_catalog_normalize_item( $item );

		if ( ! empty( $normalized ) && empty( $seen[ $normalized['slug'] ] ) ) {
			$items[] = $normalized;
			$seen[ $normalized['slug'] ] = true;
		}
	}

	if ( empty( $items ) ) {
		return new WP_Error( 'pueblo_catalog_empty', __( 'El catálogo no devolvió obras publicadas.', 'pueblo-2027' ) );
	}

	return array(
		'items'  => $items,
		'total'  => max( (int) $list['total'], count( $list['items'] ), count( $items ) ),
		'source' => $list['source'],
		'updated' => time(),
	);
}

/**
 * Aplica el límite del Personalizador a una selección.
 *
 * @param array $data Selección.
 * @return array
 */
function pueblo_catalog_limit_selection( $data ) {
	if ( ! is_array( $data ) || empty( $data['items'] ) || ! is_array( $data['items'] ) ) {
		return $data;
	}

	$data['items'] = array_slice( array_values( $data['items'] ), 0, pueblo_catalog_featured_limit() );

	return $data;
}

/**
 * Títulos destacados del catálogo digital.
 *
 * @return array
 */
function pueblo_catalog_featured_items() {
	return pueblo_catalog_random_items();
}

/**
 * Borra la caché del catálogo al guardar el Personalizador.
 */
function pueblo_catalog_flush_cache() {
	delete_transient( 'pueblo_catalog_pool_v4' );
	delete_transient( 'pueblo_catalog_pool_v4_stale' );
	delete_transient( 'pueblo_catalog_featured_v3' );
	delete_transient( 'pueblo_catalog_featured_v3_stale' );
}
add_action( 'customize_save_after', 'pueblo_catalog_flush_cache' );
