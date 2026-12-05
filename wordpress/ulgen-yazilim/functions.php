<?php
/**
 * Ülgen Yazılım teması — başlangıç dosyası.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

define( 'ULGEN_VERSION', '1.0.0' );
define( 'ULGEN_DIR', get_template_directory() );
define( 'ULGEN_URI', get_template_directory_uri() );

require ULGEN_DIR . '/inc/helpers.php';
require ULGEN_DIR . '/inc/setup.php';
require ULGEN_DIR . '/inc/customizer.php';
require ULGEN_DIR . '/inc/content-types.php';
require ULGEN_DIR . '/inc/site-data.php';
require ULGEN_DIR . '/inc/leads.php';
require ULGEN_DIR . '/inc/seed.php';
require ULGEN_DIR . '/inc/admin.php';
