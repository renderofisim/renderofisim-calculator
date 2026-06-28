<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div id="rofc-calculator" class="rofc-wrapper">

	<div class="rofc-container">

		<!-- LEFT SIDE -->
		<div class="rofc-left">

			<!-- STEP 01 -->
			<section class="rofc-card-section">

				<div class="rofc-step">

					<div class="rofc-step-number">
						01
					</div>

					<div class="rofc-step-header">

						<h2>
							<?php esc_html_e( 'Project Type', 'renderofisim-calculator' ); ?>
						</h2>

						<p>
							<?php esc_html_e( 'Select the type of rendering project.', 'renderofisim-calculator' ); ?>
						</p>

					</div>

				</div>

				<div class="rofc-project-grid">

					<!-- Interior -->

					<div
						class="rofc-project-card active"
						data-project="interior"
						data-name="Interior"
						data-price="1">

						<div class="rofc-icon">

							<img
								src="<?php echo esc_url( ROFC_PLUGIN_URL . 'assets/icons/interior.svg' ); ?>"
								alt="Interior">

						</div>

						<h3>

							<?php esc_html_e(
								'Interior',
								'renderofisim-calculator'
							); ?>

						</h3>

						<p>

							<?php esc_html_e(
								'House • Office • Shop',
								'renderofisim-calculator'
							); ?>

						</p>

					</div>

					<!-- Exterior -->

					<div
						class="rofc-project-card"
						data-project="exterior"
						data-name="Exterior"
						data-price="1.25">

						<div class="rofc-icon">

							<img
								src="<?php echo esc_url( ROFC_PLUGIN_URL . 'assets/icons/exterior.svg' ); ?>"
								alt="Exterior">

						</div>

						<h3>

							<?php esc_html_e(
								'Exterior',
								'renderofisim-calculator'
							); ?>

						</h3>

						<p>

							<?php esc_html_e(
								'Villa • Hotel • Building',
								'renderofisim-calculator'
							); ?>

						</p>

					</div>

					<!-- Site Plan -->

					<div
						class="rofc-project-card"
						data-project="masterplan"
						data-name="Masterplan"
						data-price="1.50">

						<div class="rofc-icon">

							<img
								src="<?php echo esc_url( ROFC_PLUGIN_URL . 'assets/icons/masterplan.svg' ); ?>"
								alt="Masterplan">

						</div>

						<h3>

							<?php esc_html_e(
								'Masterplan',
								'renderofisim-calculator'
							); ?>

						</h3>

						<p>

							<?php esc_html_e(
								'Landscape • Urban Design',
								'renderofisim-calculator'
							); ?>

						</p>

					</div>

				</div>

			</section>
            			<!-- STEP 02 -->
			<section class="rofc-card-section">

				<div class="rofc-step">

					<div class="rofc-step-number">
						02
					</div>

					<div class="rofc-step-header">

						<h2>
							<?php esc_html_e( 'Project Area', 'renderofisim-calculator' ); ?>
						</h2>

						<p>
							<?php esc_html_e( 'Select the total project area.', 'renderofisim-calculator' ); ?>
						</p>

					</div>

				</div>

				<div class="rofc-slider-box">

					<div class="rofc-slider-value">

						<span id="rofcAreaValue">100</span>

						<span>m²</span>

					</div>

					<input
						type="range"
						id="rofcArea"
						min="10"
						max="5000"
						step="10"
						value="100">

				</div>

			</section>

			<!-- STEP 03 -->
			<section class="rofc-card-section">

				<div class="rofc-step">

					<div class="rofc-step-number">
						03
					</div>

					<div class="rofc-step-header">

						<h2>
							<?php esc_html_e( 'Render Quantity', 'renderofisim-calculator' ); ?>
						</h2>

						<p>
							<?php esc_html_e( 'Choose the number of render images.', 'renderofisim-calculator' ); ?>
						</p>

					</div>

				</div>

				<div class="rofc-slider-box">

					<div class="rofc-slider-value">

						<span id="rofcImageValue">4</span>

						<span>
							<?php esc_html_e( 'Images', 'renderofisim-calculator' ); ?>
						</span>

					</div>

					<input
						type="range"
						id="rofcImages"
						min="1"
						max="30"
						step="1"
						value="4">

				</div>

			</section>
            			<!-- STEP 04 -->
			<section class="rofc-card-section">

				<div class="rofc-step">

					<div class="rofc-step-number">
						04
					</div>

					<div class="rofc-step-header">

						<h2>
							<?php esc_html_e( 'Delivery Time', 'renderofisim-calculator' ); ?>
						</h2>

						<p>
							<?php esc_html_e( 'Choose your preferred delivery option.', 'renderofisim-calculator' ); ?>
						</p>

					</div>

				</div>

				<div class="rofc-delivery-grid">

					<button
						type="button"
						class="rofc-delivery-btn active"
						data-delivery="standard"
						data-name="Standard"
						data-multiplier="1">

						<?php esc_html_e( 'Standard', 'renderofisim-calculator' ); ?>

						<span>5–7 Days</span>

					</button>

					<button
						type="button"
						class="rofc-delivery-btn"
						data-delivery="fast"
						data-name="Fast"
						data-multiplier="1.30">

						<?php esc_html_e( 'Fast', 'renderofisim-calculator' ); ?>

						<span>3 Days</span>

					</button>

					<button
						type="button"
						class="rofc-delivery-btn"
						data-delivery="express"
						data-name="Express"
						data-multiplier="1.60">

						<?php esc_html_e( 'Express', 'renderofisim-calculator' ); ?>

						<span>24 Hours</span>

					</button>

				</div>

			</section>

		</div>
		<!-- /LEFT SIDE -->

		<!-- RIGHT SIDE -->
		<aside class="rofc-right">

			<div class="rofc-summary">

				<h3>

					<?php esc_html_e(
						'Quotation Summary',
						'renderofisim-calculator'
					); ?>

				</h3>

				<div class="rofc-total">

					<span class="currency">₺</span>

					<span id="rofcTotalPrice">
						0
					</span>

				</div>

				<table class="rofc-summary-table">

					<tr>

						<td>

							<?php esc_html_e(
								'Project',
								'renderofisim-calculator'
							); ?>

						</td>

						<td id="summaryProject">
							Interior
						</td>

					</tr>

					<tr>

						<td>

							<?php esc_html_e(
								'Area',
								'renderofisim-calculator'
							); ?>

						</td>

						<td>

							<span id="summaryArea">
								100
							</span>

							m²

						</td>

					</tr>

					<tr>

						<td>

							<?php esc_html_e(
								'Images',
								'renderofisim-calculator'
							); ?>

						</td>

						<td>

							<span id="summaryImages">
								4
							</span>

						</td>

					</tr>

					<tr>

						<td>

							<?php esc_html_e(
								'Delivery',
								'renderofisim-calculator'
							); ?>

						</td>

						<td id="summaryDelivery">
							Standard
						</td>

					</tr>

				</table>

				<div class="rofc-summary-divider"></div>

				<a
					id="rofcWhatsapp"
					class="rofc-whatsapp-btn"
					href="#"
					target="_blank"
					rel="noopener">

					<?php esc_html_e(
						'Request via WhatsApp',
						'renderofisim-calculator'
					); ?>

				</a>

			</div>

		</aside>
        		<!-- Hidden Values (Used by JavaScript & AJAX) -->
		<input
			type="hidden"
			id="rofcProject"
			value="interior">

		<input
			type="hidden"
			id="rofcProjectName"
			value="Interior">

		<input
			type="hidden"
			id="rofcProjectMultiplier"
			value="1">

		<input
			type="hidden"
			id="rofcDelivery"
			value="standard">

		<input
			type="hidden"
			id="rofcDeliveryName"
			value="Standard">

		<input
			type="hidden"
			id="rofcDeliveryMultiplier"
			value="1">

	</div>
	<!-- /.rofc-container -->

</div>
<!-- /#rofc-calculator -->