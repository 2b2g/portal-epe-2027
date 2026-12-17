<?php
/**
 * Bucle de archivos.
 *
 * @package Pueblo_2027
 */

$pueblo_args = wp_parse_args(
	$args ?? array(),
	array(
		'featured' => false,
		'empty'    => __( 'Todavía no hay publicaciones aquí.', 'pueblo-2027' ),
	)
);
?>
<?php if ( have_posts() ) : ?>
	<div class="article-grid archive-grid">
		<?php $pueblo_i = 0; ?>
		<?php while ( have_posts() ) : ?>
			<?php
			the_post();
			pueblo_post_card( $pueblo_args['featured'] && 0 === $pueblo_i );
			$pueblo_i++;
			?>
		<?php endwhile; ?>
	</div>
	<?php pueblo_pagination(); ?>
<?php else : ?>
	<div class="archive-empty">
		<p><?php echo esc_html( $pueblo_args['empty'] ); ?></p>
		<?php get_search_form(); ?>
	</div>
<?php endif; ?>
