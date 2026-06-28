<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ROFC_Shortcode {

	public function __construct() {

		add_shortcode(
			'render_hesapla',
			array( $this, 'render_calculator' )
		);

	}

	/**
	 * Render calculator shortcode output.
	 *
	 * @return string
	 */
	public function render_calculator() {

		ob_start();

		$template = ROFC_PLUGIN_PATH . 'templates/calculator.php';

		if ( file_exists( $template ) ) {
			include $template;
		} else {
			echo '<div class="rofc-error">';
			echo esc_html__( 'Calculator template not found.', 'renderofisim-calculator' );
			echo '</div>';
		}

		return ob_get_clean();

	}

}