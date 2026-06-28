<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ROFC_Assets {

	public function __construct() {

		add_action(
			'wp_enqueue_scripts',
			array( $this, 'enqueue_assets' )
		);

	}

	public function enqueue_assets() {

		wp_enqueue_style(
			'rofc-style',
			ROFC_PLUGIN_URL . 'assets/css/style.css',
			array(),
			ROFC_VERSION
		);

		wp_enqueue_script(
			'rofc-script',
			ROFC_PLUGIN_URL . 'assets/js/script.js',
			array(),
			ROFC_VERSION,
			true
		);

		wp_localize_script(
			'rofc-script',
			'rofcData',
			array(

				'ajaxUrl' => admin_url( 'admin-ajax.php' ),

				'currency' => '₺',

				'currencyPosition' => 'left',

				'whatsapp' => '905555555555',

				'basePriceM2' => 20,

				'basePriceImage' => 750,

				'i18n' => array(

					'project' => esc_html__( 'Project', 'renderofisim-calculator' ),

					'area' => esc_html__( 'Area', 'renderofisim-calculator' ),

					'images' => esc_html__( 'Images', 'renderofisim-calculator' ),

					'delivery' => esc_html__( 'Delivery', 'renderofisim-calculator' ),

					'total' => esc_html__( 'Total Price', 'renderofisim-calculator' ),

				),

			)
		);

	}

}