<?php
/**
 * Panelde girilen içerikten ön yüzün kullandığı veri nesnesini (window.ULGEN_DATA) üretir.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

/** Sıralı yayınlanmış kayıtlar. */
function ulgen_items( $type ) {
	return get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'publish',
			'numberposts'      => -1,
			'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'suppress_filters' => false,
		)
	);
}

/** Satır satır listeyi diziye çevirir. */
function ulgen_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

/** Virgüllü listeyi diziye çevirir. */
function ulgen_csv( $text ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $text ) ) ) );
}

/** Bir eğitime gelen kayıt sayısı. */
function ulgen_training_taken( $training_id ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'ulgen_talep',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => '_lead_egitim', 'value' => (int) $training_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);
	return (int) $q->found_posts;
}

/**
 * Ön yüz verisi.
 *
 * @return array
 */
function ulgen_site_data() {
	$cats = array();
	foreach ( array_merge( array( 'all' => __( 'Tümü', 'ulgen' ) ), ulgen_solution_categories() ) as $k => $v ) {
		$cats[] = array( $k, $v );
	}

	$projects = array();
	foreach ( ulgen_items( 'ulgen_cozum' ) as $p ) {
		$projects[] = array(
			'id'       => $p->post_name ? $p->post_name : 'c' . $p->ID,
			'cat'      => ulgen_meta( $p->ID, 'cat' ),
			'title'    => get_the_title( $p ),
			'form'     => ulgen_meta( $p->ID, 'form' ),
			'icon'     => ulgen_meta( $p->ID, 'icon' ) ? ulgen_meta( $p->ID, 'icon' ) : 'gear',
			'desc'     => ulgen_meta( $p->ID, 'desc' ),
			'tech'     => ulgen_csv( ulgen_meta( $p->ID, 'tech' ) ),
			'demoUrl'  => ulgen_meta( $p->ID, 'demoUrl' ),
			'features' => ulgen_lines( ulgen_meta( $p->ID, 'features' ) ),
			'scenario' => ulgen_meta( $p->ID, 'scenario' ),
		);
	}

	$plans_by_seg = array();
	foreach ( ulgen_items( 'ulgen_paket' ) as $p ) {
		$plans_by_seg[ ulgen_meta( $p->ID, 'segment' ) ][] = array(
			'name'     => get_the_title( $p ),
			'who'      => ulgen_meta( $p->ID, 'who' ),
			'monthly'  => (float) ulgen_meta( $p->ID, 'monthly' ),
			'features' => ulgen_lines( ulgen_meta( $p->ID, 'features' ) ),
			'top'      => '1' === ulgen_meta( $p->ID, 'top' ),
		);
	}
	$segments = array();
	foreach ( ulgen_items( 'ulgen_segment' ) as $s ) {
		$segments[] = array(
			'id'      => $s->post_name,
			'name'    => get_the_title( $s ),
			'desc'    => ulgen_meta( $s->ID, 'desc' ),
			'demoUrl' => ulgen_meta( $s->ID, 'demoUrl' ),
			'example' => ulgen_meta( $s->ID, 'example' ),
			'plans'   => isset( $plans_by_seg[ $s->post_name ] ) ? $plans_by_seg[ $s->post_name ] : array(),
		);
	}

	$svc_items = array();
	foreach ( ulgen_items( 'ulgen_hizmet' ) as $p ) {
		$svc_items[ ulgen_meta( $p->ID, 'kategori' ) ][] = array(
			'name'     => get_the_title( $p ),
			'price'    => (float) ulgen_meta( $p->ID, 'price' ),
			'unit'     => ulgen_meta( $p->ID, 'unit' ),
			'features' => ulgen_lines( ulgen_meta( $p->ID, 'features' ) ),
			'cta'      => ulgen_meta( $p->ID, 'cta' ) ? ulgen_meta( $p->ID, 'cta' ) : 'teklif',
			'form'     => ulgen_meta( $p->ID, 'form' ),
			'seg'      => ulgen_meta( $p->ID, 'seg' ),
		);
	}
	$services = array();
	foreach ( ulgen_service_categories() as $k => $name ) {
		if ( empty( $svc_items[ $k ] ) ) {
			continue;
		}
		$services[] = array( 'id' => $k, 'name' => $name, 'note' => ulgen_mod( 'svc_note_' . $k ), 'items' => $svc_items[ $k ] );
	}

	$trainings = array();
	foreach ( ulgen_items( 'ulgen_egitim' ) as $p ) {
		$trainings[] = array(
			'id'     => 't' . $p->ID,
			'pid'    => $p->ID,
			'title'  => get_the_title( $p ),
			'desc'   => ulgen_meta( $p->ID, 'desc' ),
			'date'   => ulgen_meta( $p->ID, 'date' ),
			'time'   => ulgen_meta( $p->ID, 'time' ) ? ulgen_meta( $p->ID, 'time' ) : '10:00',
			'hours'  => (float) ( ulgen_meta( $p->ID, 'hours' ) ? ulgen_meta( $p->ID, 'hours' ) : 4 ),
			'dur'    => ulgen_meta( $p->ID, 'dur' ),
			'format' => ulgen_meta( $p->ID, 'format' ),
			'seats'  => (int) ulgen_meta( $p->ID, 'seats' ),
			'price'  => (float) ulgen_meta( $p->ID, 'price' ),
			'taken'  => ulgen_training_taken( $p->ID ),
		);
	}

	$milestones = array();
	foreach ( ulgen_items( 'ulgen_tarihce' ) as $p ) {
		$milestones[] = array(
			'y' => ulgen_meta( $p->ID, 'y' ),
			's' => ulgen_meta( $p->ID, 's' ),
			't' => get_the_title( $p ),
			'd' => ulgen_meta( $p->ID, 'd' ),
			'h' => ulgen_lines( ulgen_meta( $p->ID, 'h' ) ),
		);
	}

	$refs = array();
	foreach ( ulgen_items( 'ulgen_referans' ) as $p ) {
		$logo = get_the_post_thumbnail_url( $p, 'medium_large' );
		if ( ! $logo ) {
			$logo = ulgen_meta( $p->ID, 'logo_url' );
		}
		$refs[] = array(
			'n'    => get_the_title( $p ),
			'logo' => $logo ? $logo : '',
			'k'    => ulgen_meta( $p->ID, 'k' ),
			'd'    => ulgen_meta( $p->ID, 'd' ),
			'tags' => ulgen_csv( ulgen_meta( $p->ID, 'tags' ) ),
			'wide' => '1' === ulgen_meta( $p->ID, 'wide' ),
		);
	}

	return apply_filters(
		'ulgen_site_data',
		array(
			'phone'       => ulgen_phone_digits(),
			'email'       => ulgen_mod( 'email' ),
			'categories'  => $cats,
			'projects'    => $projects,
			'formOptions' => ulgen_lines( ulgen_mod( 'form_options' ) ),
			'saas'        => array(
				'slots'    => ulgen_csv( ulgen_mod( 'saas_slots' ) ),
				'segments' => $segments,
			),
			'services'    => $services,
			'trainings'   => $trainings,
			'milestones'  => $milestones,
			'refs'        => $refs,
		)
	);
}
