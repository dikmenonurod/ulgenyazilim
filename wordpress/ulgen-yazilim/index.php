<?php
/**
 * Blog ve arşiv listesi.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="band page-band"><div class="wrap">
	<div class="entry" style="max-width:none">
		<h1><?php echo esc_html( is_home() ? single_post_title( '', false ) : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	</div>
	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'card' ); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="note"><?php echo esc_html( get_the_date() ); ?></p>
					<div class="entry"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="pagination"><?php echo wp_kses_post( paginate_links() ); ?></div>
	<?php else : ?>
		<p class="lead"><?php esc_html_e( 'Henüz içerik yok.', 'ulgen' ); ?></p>
	<?php endif; ?>
</div></section>
<?php
get_footer();
