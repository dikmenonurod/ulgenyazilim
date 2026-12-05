<?php
/**
 * Tema etkinleştirildiğinde örnek içeriği yükler; böylece site ilk açılışta hazır görünür.
 * Daha önce içerik girilmiş türlere dokunmaz.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

/** Varsayılan veriler (assets/data/defaults.json). */
function ulgen_default_data() {
	$file = ULGEN_DIR . '/assets/data/defaults.json';
	if ( ! file_exists( $file ) ) {
		return array();
	}
	$json = json_decode( file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return is_array( $json ) ? $json : array();
}

/** Bir türde hiç kayıt var mı? */
function ulgen_type_has_posts( $type ) {
	return (bool) get_posts( array( 'post_type' => $type, 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids' ) );
}

/** Kayıt ekler ve alanlarını yazar. */
function ulgen_seed_post( $type, $title, $fields, $order, $slug = '' ) {
	$id = wp_insert_post(
		array(
			'post_type'   => $type,
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug ? $slug : sanitize_title( $title ),
			'menu_order'  => $order,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $fields as $k => $v ) {
			if ( is_array( $v ) ) {
				$v = implode( "\n", $v );
			} elseif ( is_bool( $v ) ) {
				$v = $v ? '1' : '';
			}
			update_post_meta( $id, '_u_' . $k, (string) $v );
		}
	}
	return $id;
}

/** Tema klasöründeki bir görseli Ortam Kütüphanesi'ne aktarır. */
function ulgen_import_image( $rel_path, $post_id ) {
	$src = ULGEN_DIR . '/assets/' . ltrim( $rel_path, '/' );
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( basename( $src ) );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload( array( 'name' => basename( $src ), 'tmp_name' => $tmp ), $post_id );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	return $id;
}

/**
 * Örnek içeriği yükler.
 *
 * @param bool $only_missing Yalnızca boş türleri doldur.
 * @return int Eklenen kayıt sayısı.
 */
function ulgen_seed( $only_missing = true ) {
	$d     = ulgen_default_data();
	$count = 0;
	if ( ! $d ) {
		return 0;
	}

	if ( ! $only_missing || ! ulgen_type_has_posts( 'ulgen_cozum' ) ) {
		foreach ( $d['projects'] as $i => $p ) {
			$count += (bool) ulgen_seed_post(
				'ulgen_cozum',
				$p['title'],
				array(
					'cat'      => $p['cat'],
					'icon'     => $p['icon'],
					'desc'     => $p['desc'],
					'tech'     => implode( ', ', $p['tech'] ),
					'demoUrl'  => $p['demoUrl'],
					'form'     => $p['form'],
					'features' => $p['features'],
					'scenario' => $p['scenario'],
				),
				$i,
				$p['id']
			);
		}
	}

	if ( ! $only_missing || ! ulgen_type_has_posts( 'ulgen_segment' ) ) {
		foreach ( $d['saas']['segments'] as $i => $s ) {
			$count += (bool) ulgen_seed_post( 'ulgen_segment', $s['name'], array( 'desc' => $s['desc'], 'demoUrl' => $s['demoUrl'], 'example' => isset( $s['example'] ) ? $s['example'] : '' ), $i, $s['id'] );
			{
				foreach ( $s['plans'] as $j => $pl ) {
					$count += (bool) ulgen_seed_post(
						'ulgen_paket',
						$pl['name'],
						array(
							'segment'  => $s['id'],
							'who'      => $pl['who'],
							'monthly'  => $pl['monthly'],
							'features' => $pl['features'],
							'top'      => ! empty( $pl['top'] ),
						),
						$i * 10 + $j,
						$s['id'] . '-' . sanitize_title( $pl['name'] )
					);
				}
			}
		}
	}

	if ( ! $only_missing || ! ulgen_type_has_posts( 'ulgen_hizmet' ) ) {
		foreach ( $d['services'] as $i => $c ) {
			foreach ( $c['items'] as $j => $it ) {
				$count += (bool) ulgen_seed_post(
					'ulgen_hizmet',
					$it['name'],
					array(
						'kategori' => $c['id'],
						'price'    => $it['price'],
						'unit'     => $it['unit'],
						'features' => $it['features'],
						'cta'      => $it['cta'],
						'form'     => isset( $it['form'] ) ? $it['form'] : '',
						'seg'      => isset( $it['seg'] ) ? $it['seg'] : '',
					),
					$i * 10 + $j,
					$c['id'] . '-' . sanitize_title( $it['name'] )
				);
			}
		}
	}

	if ( ! $only_missing || ! ulgen_type_has_posts( 'ulgen_egitim' ) ) {
		foreach ( $d['trainings'] as $i => $t ) {
			$count += (bool) ulgen_seed_post(
				'ulgen_egitim',
				$t['title'],
				array(
					'desc'   => $t['desc'],
					'date'   => $t['date'],
					'time'   => $t['time'],
					'hours'  => $t['hours'],
					'dur'    => $t['dur'],
					'format' => $t['format'],
					'seats'  => $t['seats'],
					'price'  => isset( $t['price'] ) ? $t['price'] : '',
				),
				$i
			);
		}
	}

	if ( ! $only_missing || ! ulgen_type_has_posts( 'ulgen_tarihce' ) ) {
		foreach ( $d['milestones'] as $i => $m ) {
			$count += (bool) ulgen_seed_post( 'ulgen_tarihce', $m['t'], array( 'y' => $m['y'], 's' => $m['s'], 'd' => $m['d'], 'h' => $m['h'] ), $i );
		}
	}

	if ( ! $only_missing || ! ulgen_type_has_posts( 'ulgen_referans' ) ) {
		foreach ( $d['refs'] as $i => $r ) {
			$id = ulgen_seed_post(
				'ulgen_referans',
				$r['n'],
				array(
					'k'    => $r['k'],
					'd'    => $r['d'],
					'tags' => implode( ', ', $r['tags'] ),
					'wide' => ! empty( $r['wide'] ),
				),
				$i
			);
			if ( $id && ! empty( $r['logo'] ) ) {
				$att = ulgen_import_image( $r['logo'], $id ); // "logos/aygaz.webp" → assets/logos/aygaz.webp
				if ( $att ) {
					set_post_thumbnail( $id, $att );
				} else {
					update_post_meta( $id, '_u_logo_url', ULGEN_URI . '/assets/' . $r['logo'] );
				}
			}
			$count += (bool) $id;
		}
	}

	update_option( 'ulgen_seeded', ULGEN_VERSION );
	return $count;
}

/** Etkinleştirmede yükle. */
add_action(
	'after_switch_theme',
	function () {
		ulgen_seed( true );
		flush_rewrite_rules();
	}
);
