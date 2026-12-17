<?php
/**
 * Encabezado de páginas y archivos.
 *
 * @package Pueblo_2027
 */

$pueblo_args = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow' => '',
		'title'   => '',
		'text'    => '',
		'class'   => '',
	)
);
?>
<header class="page-hero <?php echo esc_attr( $pueblo_args['class'] ); ?>">
	<?php if ( $pueblo_args['eyebrow'] ) : ?>
		<span class="eyebrow"><?php echo esc_html( $pueblo_args['eyebrow'] ); ?></span>
	<?php endif; ?>
	<h1><?php echo esc_html( $pueblo_args['title'] ); ?></h1>
	<?php if ( $pueblo_args['text'] ) : ?>
		<div class="page-hero-text"><?php echo wp_kses_post( $pueblo_args['text'] ); ?></div>
	<?php endif; ?>
</header>
