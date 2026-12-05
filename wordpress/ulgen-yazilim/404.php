<?php
/**
 * Sayfa bulunamadı.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="band page-band"><div class="wrap entry">
	<h1><?php esc_html_e( 'Aradığınız sayfa bulunamadı', 'ulgen' ); ?></h1>
	<p><?php esc_html_e( 'Bağlantı değişmiş ya da sayfa kaldırılmış olabilir.', 'ulgen' ); ?></p>
	<p><a class="btn pri" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ana sayfaya dön', 'ulgen' ); ?></a></p>
</div></section>
<?php
get_footer();
