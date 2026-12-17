<?php
/**
 * Boletín: formulario, validación e integración con MailPoet.
 *
 * @package Pueblo_2027
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Formulario del boletín.
 */
function pueblo_newsletter_form() {
	$action = esc_url( admin_url( 'admin-post.php' ) );
	$error  = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : '';
	?>
	<?php if ( 'ok' === $error ) : ?>
		<p class="newsletter-message is-success" role="status"><?php echo esc_html( pueblo_mod( 'pueblo_newsletter_thanks' ) ); ?></p>
	<?php elseif ( 'error' === $error ) : ?>
		<p class="newsletter-message is-error" role="alert"><?php esc_html_e( 'No pudimos completar la suscripción. Revisa el correo e inténtalo de nuevo.', 'pueblo-2027' ); ?></p>
	<?php endif; ?>
	<form class="newsletter-form" action="<?php echo $action; // phpcs:ignore ?>" method="post">
		<input type="hidden" name="action" value="pueblo_newsletter">
		<input type="hidden" name="redirect_to" value="<?php echo esc_url( pueblo_current_url() ); ?>">
		<?php wp_nonce_field( 'pueblo_newsletter', 'pueblo_newsletter_nonce' ); ?>
		<label class="sr-only" for="newsletter-email"><?php esc_html_e( 'Tu correo electrónico', 'pueblo-2027' ); ?></label>
		<input id="newsletter-email" name="email" type="email" placeholder="<?php esc_attr_e( 'Tu correo electrónico', 'pueblo-2027' ); ?>" autocomplete="email" required>
		<div class="newsletter-honeypot" aria-hidden="true">
			<label for="newsletter-website">Website</label>
			<input id="newsletter-website" name="website" type="text" tabindex="-1" autocomplete="off">
		</div>
		<button type="submit"><?php esc_html_e( 'Suscribirme', 'pueblo-2027' ); ?> <?php pueblo_the_icon( 'arrow' ); ?></button>
	</form>
	<?php
}

/**
 * URL actual sin fragmento.
 *
 * @return string
 */
function pueblo_current_url() {
	$scheme = is_ssl() ? 'https://' : 'http://';
	$host   = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : wp_parse_url( home_url(), PHP_URL_HOST );
	$uri    = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';

	return $scheme . $host . strtok( $uri, '#' );
}

/**
 * Procesa suscripciones.
 */
function pueblo_newsletter_handler() {
	$redirect = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$redirect = strtok( $redirect, '#' );

	$fail = static function () use ( $redirect ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'error', $redirect ) . '#boletin' );
		exit;
	};

	if ( ! isset( $_POST['pueblo_newsletter_nonce'] ) ) {
		$fail();
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['pueblo_newsletter_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'pueblo_newsletter' ) ) {
		$fail();
	}

	// Trampa para bots: respondemos como éxito sin procesar.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'ok', $redirect ) . '#boletin' );
		exit;
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		$fail();
	}

	$ip_hash = md5( ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown' ) . wp_salt( 'nonce' ) );
	$key     = 'pueblo_nl_' . $ip_hash;
	if ( get_transient( $key ) ) {
		$fail();
	}
	set_transient( $key, 1, MINUTE_IN_SECONDS );

	$ok = pueblo_newsletter_subscribe( $email );

	wp_safe_redirect( add_query_arg( 'newsletter', $ok ? 'ok' : 'error', $redirect ) . '#boletin' );
	exit;
}
add_action( 'admin_post_pueblo_newsletter', 'pueblo_newsletter_handler' );
add_action( 'admin_post_nopriv_pueblo_newsletter', 'pueblo_newsletter_handler' );

/**
 * Suscribe un correo con MailPoet o con un registro local de respaldo.
 *
 * @param string $email Correo validado.
 * @return bool
 */
function pueblo_newsletter_subscribe( $email ) {
	if ( class_exists( '\MailPoet\API\API' ) ) {
		try {
			$api      = \MailPoet\API\API::MP( 'v1' );
			$list_ids = array();
			$custom   = pueblo_mod( 'pueblo_newsletter_list' );

			if ( $custom ) {
				$list_ids = array_map( 'absint', explode( ',', (string) $custom ) );
			}

			if ( empty( $list_ids ) ) {
				$lists = $api->getLists();
				if ( is_array( $lists ) && ! empty( $lists[0]['id'] ) ) {
					$list_ids = array( (int) $lists[0]['id'] );
				}
			}

			$api->addSubscriber( array( 'email' => $email ), $list_ids );

			return true;
		} catch ( \Throwable $e ) {
			error_log( 'Pueblo Newsletter: ' . $e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
	}

	$pending = get_option( 'pueblo_newsletter_pending', array() );
	if ( ! is_array( $pending ) ) {
		$pending = array();
	}

	if ( ! in_array( $email, $pending, true ) ) {
		$pending[] = $email;
		$pending   = array_slice( $pending, -500 );
		update_option( 'pueblo_newsletter_pending', $pending, false );
	}

	$admin = get_option( 'admin_email' );
	wp_mail(
		$admin,
		/* translators: %s: correo suscriptor. */
		sprintf( __( 'Nueva suscripción al boletín: %s', 'pueblo-2027' ), $email ),
		sprintf(
			/* translators: 1: correo, 2: sitio. */
			__( 'Correo: %1$s%2$sSitio: %3$s', 'pueblo-2027' ),
			$email,
			PHP_EOL,
			home_url( '/' )
		)
	);

	return true;
}
