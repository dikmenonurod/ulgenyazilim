<?php
/**
 * Tekil yazı.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="band page-band"><div class="wrap">
		<article <?php post_class( 'entry' ); ?>>
			<h1><?php the_title(); ?></h1>
			<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large' );
			}
			the_content();
			wp_link_pages();
			?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div></section>
	<?php
endwhile;
get_footer();
