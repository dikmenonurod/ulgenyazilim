<?php
/**
 * Template Name: Tam genişlik (sayfa oluşturucu)
 * Template Post Type: page
 *
 * Elementor, Gutenberg tam genişlik blokları vb. için kenar boşluğu olmayan sayfa.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
get_footer();
