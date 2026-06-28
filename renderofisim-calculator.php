<?php
/**
 * Plugin Name: Render Ofisim Calculator
 * Plugin URI: https://renderofisim.com
 * Description: Professional Render Price Calculator for WordPress.
 * Version: 1.0.0
 * Author: Render Ofisim
 * Author URI: https://renderofisim.com
 * Text Domain: renderofisim-calculator
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/

define( 'ROFC_VERSION', '1.0.0' );

define( 'ROFC_PLUGIN_FILE', __FILE__ );

define( 'ROFC_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

define( 'ROFC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/*
|--------------------------------------------------------------------------
| Load Text Domain
|--------------------------------------------------------------------------
*/

function rofc_load_textdomain() {

	load_plugin_textdomain(
		'renderofisim-calculator',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

}

add_action( 'plugins_loaded', 'rofc_load_textdomain' );

/*
|--------------------------------------------------------------------------
| Includes
|--------------------------------------------------------------------------
*/

require_once ROFC_PLUGIN_PATH . 'includes/class-assets.php';
require_once ROFC_PLUGIN_PATH . 'includes/class-shortcode.php';

/*
|--------------------------------------------------------------------------
| Initialize Plugin
|--------------------------------------------------------------------------
*/

function rofc_init() {

	new ROFC_Assets();
	new ROFC_Shortcode();

}

add_action( 'plugins_loaded', 'rofc_init' );