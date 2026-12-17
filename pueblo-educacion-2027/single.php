<?php
/**
 * Entrada individual.
 *
 * @package Pueblo_2027
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pueblo_categories = get_the_category();
	$pueblo_category   = ! empty( $pueblo_categories ) ? $pueblo_categories[0] : null;
	$pueblo_share_url  = rawurlencode( get_permalink() );
	$pueblo_share_txt  = rawurlencode( get_the_title() );
	?>
	<main id="contenido" class="single-main">
		<article <?php post_class( 'single-article' ); ?>>
			<header class="article-header">
				<div class="article-kicker">
					<?php if ( $pueblo_category ) : ?>
						<a href="<?php echo esc_url( get_category_link( $pueblo_category ) ); ?>"><?php echo esc_html( $pueblo_category->name ); ?></a>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time>
					<span><?php echo esc_html( pueblo_reading_time( get_the_ID() ) ); ?></span>
				</div>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="article-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-cover">
					<?php
					echo get_the_post_thumbnail(
						get_the_ID(),
						'pueblo-wide',
						array(
							'fetchpriority' => 'high',
							'decoding'      => 'async',
						)
					);
					?>
					<?php if ( get_the_post_thumbnail_caption() ) : ?>
						<figcaption><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="article-body prose">
				<?php the_content(); ?>
				<?php
				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Páginas:', 'pueblo-2027' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<footer class="article-footer">
				<?php if ( has_tag() ) : ?>
					<div class="article-tags"><?php the_tags( '', ' · ', '' ); ?></div>
				<?php endif; ?>
				<div class="article-share">
					<span><?php esc_html_e( 'Compartir', 'pueblo-2027' ); ?></span>
					<a href="https://x.com/intent/tweet?url=<?php echo $pueblo_share_url; // phpcs:ignore ?>&text=<?php echo $pueblo_share_txt; // phpcs:ignore ?>" target="_blank" rel="noopener noreferrer">X</a>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $pueblo_share_url; // phpcs:ignore ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
					<a href="https://wa.me/?text=<?php echo $pueblo_share_txt; // phpcs:ignore ?>%20<?php echo $pueblo_share_url; // phpcs:ignore ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
				</div>
			</footer>
		</article>

		<?php
		$pueblo_related = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'category__in'        => $pueblo_category ? array( $pueblo_category->term_id ) : array(),
			)
		);

		if ( $pueblo_related->have_posts() ) :
			?>
			<section class="related">
				<div class="section-heading">
					<div>
						<span class="eyebrow"><?php esc_html_e( 'Seguir leyendo', 'pueblo-2027' ); ?></span>
						<h2><?php esc_html_e( 'Más voces', 'pueblo-2027' ); ?><br><em><?php esc_html_e( 'y saberes', 'pueblo-2027' ); ?></em></h2>
					</div>
					<a class="text-link" href="<?php echo esc_url( pueblo_journal_url() ); ?>"><?php esc_html_e( 'Ver todas las historias', 'pueblo-2027' ); ?> <?php pueblo_the_icon( 'arrow' ); ?></a>
				</div>
				<div class="article-grid">
					<?php
					while ( $pueblo_related->have_posts() ) {
						$pueblo_related->the_post();
						pueblo_post_card( false );
					}
					?>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>
	</main>
	<?php
endwhile;

get_footer();
