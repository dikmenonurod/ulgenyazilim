<?php
/**
 * Alt bölüm.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;
$ulgen_tel = ulgen_phone_digits();
?>
</main>
<footer><div class="wrap">
	<div class="fg">
		<div>
			<a class="brand" href="<?php echo esc_url( ulgen_anchor( '#top' ) ); ?>"><span class="logo"><?php ulgen_brand_logo(); ?></span><span><b style="color:#fff">ULGEN <span>YAZILIM</span></b></span></a>
			<p style="margin-top:14px"><?php ulgen_e( 'footer_about' ); ?></p>
		</div>
		<div>
			<h4><?php esc_html_e( 'Kurumsal', 'ulgen' ); ?></h4>
			<ul>
				<?php
				$ulgen_fm = get_nav_menu_locations();
				if ( ! empty( $ulgen_fm['footer'] ) ) :
					foreach ( ulgen_menu_items( 'footer' ) as $item ) :
						?>
						<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li>
						<?php
					endforeach;
				else :
					?>
					<li><a href="<?php echo esc_url( ulgen_anchor( '#hakkimizda' ) ); ?>"><?php esc_html_e( 'Hakkımızda', 'ulgen' ); ?></a></li>
					<li><a href="<?php echo esc_url( ulgen_anchor( '#tarihce' ) ); ?>"><?php esc_html_e( 'Tarihçe', 'ulgen' ); ?></a></li>
					<li><a href="<?php echo esc_url( ulgen_anchor( '#referanslar' ) ); ?>"><?php esc_html_e( 'Referanslar', 'ulgen' ); ?></a></li>
					<li><a href="<?php echo esc_url( ulgen_anchor( '#kurucu' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: kurucu adı */ __( 'Kurucu: %s', 'ulgen' ), ulgen_mod( 'founder_name' ) ) ); ?></a></li>
				<?php endif; ?>
			</ul>
		</div>
		<div>
			<h4><?php esc_html_e( 'Çözümler', 'ulgen' ); ?></h4>
			<ul>
				<li><a href="<?php echo esc_url( ulgen_anchor( '#fiyatlar' ) ); ?>"><?php esc_html_e( 'YAPIOS SaaS paketleri', 'ulgen' ); ?></a></li>
				<li><a href="<?php echo esc_url( ulgen_anchor( '#cozumler' ) ); ?>"><?php esc_html_e( 'İnşaat yazılımları', 'ulgen' ); ?></a></li>
				<li><a href="<?php echo esc_url( ulgen_anchor( '#cozumler' ) ); ?>"><?php esc_html_e( 'Otel & POS sistemleri', 'ulgen' ); ?></a></li>
				<li><a href="<?php echo esc_url( ulgen_anchor( '#hizmetler' ) ); ?>"><?php esc_html_e( 'Agile, Scrum & Jira eğitimleri', 'ulgen' ); ?></a></li>
				<li><a href="<?php echo esc_url( ulgen_anchor( '#hizmetler' ) ); ?>"><?php esc_html_e( 'Web, e-ticaret & sosyal medya', 'ulgen' ); ?></a></li>
			</ul>
		</div>
		<div>
			<h4><?php esc_html_e( 'İletişim', 'ulgen' ); ?></h4>
			<ul>
				<li><?php echo esc_html( ulgen_mod( 'address' ) . ', ' . ulgen_mod( 'city' ) ); ?></li>
				<li><a href="tel:+<?php echo esc_attr( $ulgen_tel ); ?>"><?php ulgen_e( 'phone' ); ?></a></li>
				<li style="overflow-wrap:anywhere"><a href="mailto:<?php echo esc_attr( ulgen_mod( 'email' ) ); ?>"><?php ulgen_e( 'email' ); ?></a></li>
			</ul>
		</div>
	</div>
	<div class="fb"><span><?php ulgen_e( 'footer_copy' ); ?></span><span><?php echo esc_html( sprintf( /* translators: 1: kurucu, 2: şehir */ __( 'Kurucu: %1$s · %2$s', 'ulgen' ), ulgen_mod( 'founder_name' ), ulgen_mod( 'city' ) ) ); ?></span></div>
</div></footer>

<div class="modal" id="modal" hidden role="dialog" aria-modal="true" aria-labelledby="mTitle"><div class="card mbox"><button class="mx" id="mClose" aria-label="<?php esc_attr_e( 'Kapat', 'ulgen' ); ?>">×</button><div id="mBody"></div></div></div>

<?php wp_footer(); ?>
</body>
</html>
