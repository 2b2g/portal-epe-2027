<?php
/**
 * Portada: voces y saberes.
 *
 * @package Pueblo_2027
 */

$pueblo_limit = max( 1, (int) pueblo_mod( 'pueblo_journal_limit' ) );
$pueblo_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => $pueblo_limit,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $pueblo_posts->have_posts() ) {
	return;
}
?>
<section class="journal section" id="actualidad">
	<div class="section-heading">
		<div>
			<span class="eyebrow"><?php echo esc_html( pueblo_mod( 'pueblo_journal_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( pueblo_mod( 'pueblo_journal_title' ) ); ?><br><em><?php echo esc_html( pueblo_mod( 'pueblo_journal_accent' ) ); ?></em></h2>
		</div>
		<?php if ( pueblo_mod( 'pueblo_journal_link' ) ) : ?>
			<a class="text-link" href="<?php echo esc_url( pueblo_journal_url() ); ?>">
				<?php echo esc_html( pueblo_mod( 'pueblo_journal_link' ) ); ?>
				<?php pueblo_the_icon( 'arrow' ); ?>
			</a>
		<?php endif; ?>
	</div>

	<div class="article-grid">
		<?php $pueblo_i = 0; ?>
		<?php while ( $pueblo_posts->have_posts() ) : ?>
			<?php
			$pueblo_posts->the_post();
			pueblo_post_card( 0 === $pueblo_i );
			$pueblo_i++;
			?>
		<?php endwhile; ?>
	</div>
</section>
<?php
wp_reset_postdata();
