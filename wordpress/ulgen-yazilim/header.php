<?php
/**
 * Üst bölüm.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main"><?php esc_html_e( 'İçeriğe geç', 'ulgen' ); ?></a>

<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<g id="ram">
<path d="M96 68C78 24 24 26 18 68c-5 34 24 56 48 44-14 0-24-11-22-26 2-14 18-20 30-11l12 43h12l6-36Z" fill="#0d1117" stroke="#10b981" stroke-width="2.4"/>
<path d="M84 62 66 42H44M74 72 54 56H32M66 84 48 74l-20 4M56 96l-18-4" stroke="#10b981" stroke-width="2" stroke-linecap="round" fill="none"/>
<g fill="#34d399"><circle cx="44" cy="42" r="3"/><circle cx="32" cy="56" r="3"/><circle cx="28" cy="78" r="3"/><circle cx="38" cy="92" r="3"/></g>
<path d="M124 68c18-44 72-42 78 0 5 34-24 56-48 44 14 0 24-11 22-26-2-14-18-20-30-11l-12 43h-12l-6-36Z" fill="#0d1117" stroke="#10b981" stroke-width="2.4"/>
<path d="m136 62 18-20h22m-30 30 20-16h22m-34 28 18-10 20 4m-28 18 18-4" stroke="#10b981" stroke-width="2" stroke-linecap="round" fill="none"/>
<g fill="#34d399"><circle cx="176" cy="42" r="3"/><circle cx="188" cy="56" r="3"/><circle cx="192" cy="78" r="3"/><circle cx="182" cy="92" r="3"/></g>
<path d="m110 74 11 11-11 11-11-11Z" fill="#10b981"/><path d="m110 78 7 7-7 7-7-7Z" fill="#0b132b"/>
</g></defs></svg>

<header class="nav"><div class="wrap">
	<a class="brand" href="<?php echo esc_url( ulgen_anchor( '#top' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<span class="logo"><?php ulgen_brand_logo(); ?></span>
		<span><b>ULGEN <span>YAZILIM</span></b><small><?php ulgen_e( 'brand_tagline' ); ?></small></span>
	</a>
	<nav class="menu" id="menu" aria-label="<?php esc_attr_e( 'Ana menü', 'ulgen' ); ?>">
		<?php foreach ( ulgen_menu_items( 'primary' ) as $item ) : ?>
			<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div style="display:flex;gap:10px">
		<a class="btn pri cta" href="<?php echo esc_url( ulgen_anchor( '#iletisim' ) ); ?>" data-demo=""><?php ulgen_e( 'header_cta' ); ?></a>
		<button class="burger" id="burger" aria-label="<?php esc_attr_e( 'Menüyü aç', 'ulgen' ); ?>" aria-expanded="false">☰</button>
	</div>
</div></header>
<main id="main">
