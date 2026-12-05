<?php
/**
 * Standart sayfa (KVKK, gizlilik politikası vb.).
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
			<?php
			the_content();
			wp_link_pages();
			?>
		</article>
	</div></section>
	<?php
endwhile;
get_footer();
