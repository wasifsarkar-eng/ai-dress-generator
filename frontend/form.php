<?php
/**
 * Frontend AI Dress Generator Form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="aidg-generator-wrapper">
	<div class="aidg-container">
		<h1 class="aidg-title"><?php esc_html_e( 'AI Dress Generator', 'ai-dress-generator' ); ?></h1>
		<p class="aidg-subtitle"><?php esc_html_e( 'Create your perfect custom dress design using AI', 'ai-dress-generator' ); ?></p>

		<!-- Form Section -->
		<div class="aidg-form-section">
			<form id="aidg-form" class="aidg-form">
				<div class="aidg-form-group">
					<label for="aidg-style" class="aidg-label">
						<?php esc_html_e( 'Style Preference', 'ai-dress-generator' ); ?>
						<span class="required">*</span>
					</label>
					<select id="aidg-style" name="style" class="aidg-input" required>
						<option value=""><?php esc_html_e( 'Select a style...', 'ai-dress-generator' ); ?></option>
						<option value="casual"><?php esc_html_e( 'Casual', 'ai-dress-generator' ); ?></option>
						<option value="formal"><?php esc_html_e( 'Formal/Evening', 'ai-dress-generator' ); ?></option>
						<option value="cocktail"><?php esc_html_e( 'Cocktail', 'ai-dress-generator' ); ?></option>
						<option value="bohemian"><?php esc_html_e( 'Bohemian', 'ai-dress-generator' ); ?></option>
						<option value="elegant"><?php esc_html_e( 'Elegant', 'ai-dress-generator' ); ?></option>
						<option value="trendy"><?php esc_html_e( 'Trendy/Modern', 'ai-dress-generator' ); ?></option>
						<option value="vintage"><?php esc_html_e( 'Vintage', 'ai-dress-generator' ); ?></option>
						<option value="sports"><?php esc_html_e( 'Sports/Athletic', 'ai-dress-generator' ); ?></option>
					</select>
				</div>

				<div class="aidg-form-group">
					<label for="aidg-color" class="aidg-label">
						<?php esc_html_e( 'Primary Color', 'ai-dress-generator' ); ?>
						<span class="required">*</span>
					</label>
					<div class="aidg-color-input">
						<input type="color" id="aidg-color-picker" class="aidg-color-picker" value="#3498db">
						<input type="text" id="aidg-color" name="color" class="aidg-input" required placeholder="e.g., Deep Blue, Rose Gold">
					</div>
					<small><?php esc_html_e( 'Pick or describe your preferred color', 'ai-dress-generator' ); ?></small>
				</div>

				<div class="aidg-form-group">
					<label for="aidg-fabric" class="aidg-label">
						<?php esc_html_e( 'Fabric Type', 'ai-dress-generator' ); ?>
					</label>
					<select id="aidg-fabric" name="fabric" class="aidg-input">
						<option value=""><?php esc_html_e( 'Any', 'ai-dress-generator' ); ?></option>
						<option value="cotton"><?php esc_html_e( 'Cotton', 'ai-dress-generator' ); ?></option>
						<option value="silk"><?php esc_html_e( 'Silk', 'ai-dress-generator' ); ?></option>
						<option value="linen"><?php esc_html_e( 'Linen', 'ai-dress-generator' ); ?></option>
						<option value="satin"><?php esc_html_e( 'Satin', 'ai-dress-generator' ); ?></option>
						<option value="tulle"><?php esc_html_e( 'Tulle', 'ai-dress-generator' ); ?></option>
						<option value="denim"><?php esc_html_e( 'Denim', 'ai-dress-generator' ); ?></option>
						<option value="wool"><?php esc_html_e( 'Wool', 'ai-dress-generator' ); ?></option>
						<option value="polyester"><?php esc_html_e( 'Polyester Blend', 'ai-dress-generator' ); ?></option>
					</select>
				</div>

				<div class="aidg-form-group">
					<label for="aidg-occasion" class="aidg-label">
						<?php esc_html_e( 'Occasion', 'ai-dress-generator' ); ?>
					</label>
					<select id="aidg-occasion" name="occasion" class="aidg-input">
						<option value=""><?php esc_html_e( 'Any', 'ai-dress-generator' ); ?></option>
						<option value="daily wear"><?php esc_html_e( 'Daily Wear', 'ai-dress-generator' ); ?></option>
						<option value="office"><?php esc_html_e( 'Office', 'ai-dress-generator' ); ?></option>
						<option value="party"><?php esc_html_e( 'Party', 'ai-dress-generator' ); ?></option>
						<option value="wedding"><?php esc_html_e( 'Wedding', 'ai-dress-generator' ); ?></option>
						<option value="vacation"><?php esc_html_e( 'Vacation', 'ai-dress-generator' ); ?></option>
						<option value="date"><?php esc_html_e( 'Date Night', 'ai-dress-generator' ); ?></option>
						<option value="sports"><?php esc_html_e( 'Sports Event', 'ai-dress-generator' ); ?></option>
					</select>
				</div>

				<div class="aidg-form-group">
					<label for="aidg-body-type" class="aidg-label">
						<?php esc_html_e( 'Body Type', 'ai-dress-generator' ); ?>
					</label>
					<select id="aidg-body-type" name="body_type" class="aidg-input">
						<option value=""><?php esc_html_e( 'Any', 'ai-dress-generator' ); ?></option>
						<option value="petite"><?php esc_html_e( 'Petite', 'ai-dress-generator' ); ?></option>
						<option value="curvy"><?php esc_html_e( 'Curvy', 'ai-dress-generator' ); ?></option>
						<option value="athletic"><?php esc_html_e( 'Athletic', 'ai-dress-generator' ); ?></option>
						<option value="tall"><?php esc_html_e( 'Tall', 'ai-dress-generator' ); ?></option>
						<option value="pear"><?php esc_html_e( 'Pear-shaped', 'ai-dress-generator' ); ?></option>
						<option value="apple"><?php esc_html_e( 'Apple-shaped', 'ai-dress-generator' ); ?></option>
						<option value="hourglass"><?php esc_html_e( 'Hourglass', 'ai-dress-generator' ); ?></option>
					</select>
				</div>

				<div class="aidg-form-group">
					<label for="aidg-details" class="aidg-label">
						<?php esc_html_e( 'Special Details & Embellishments', 'ai-dress-generator' ); ?>
					</label>
					<textarea id="aidg-details" name="details" class="aidg-input aidg-textarea" 
							  placeholder="e.g., lace trim, beading, pleats, asymmetrical cut, high slit..."></textarea>
					<small><?php esc_html_e( 'Describe any special features you want', 'ai-dress-generator' ); ?></small>
				</div>

				<div class="aidg-form-group">
					<label for="aidg-image-desc" class="aidg-label">
						<?php esc_html_e( 'Inspiration Image Description (Optional)', 'ai-dress-generator' ); ?>
					</label>
					<textarea id="aidg-image-desc" name="image_description" class="aidg-input aidg-textarea" 
							  placeholder="Describe an image you'd like to use as style inspiration..."></textarea>
					<small><?php esc_html_e( 'Used as style inspiration only, not for face replication', 'ai-dress-generator' ); ?></small>
				</div>

				<button type="submit" class="aidg-btn aidg-btn-primary" id="aidg-submit-btn">
					<?php esc_html_e( 'Generate Design', 'ai-dress-generator' ); ?>
				</button>
			</form>
		</div>

		<!-- Results Section -->
		<div id="aidg-results" class="aidg-results-section" style="display:none;">
			<h2><?php esc_html_e( 'Your Generated Design', 'ai-dress-generator' ); ?></h2>
			
			<div class="aidg-results-content">
				<div class="aidg-image-container">
					<img id="aidg-result-image" src="" alt="Generated Dress Design" class="aidg-result-image">
				</div>

				<div class="aidg-result-info">
					<div class="aidg-prompt-section">
						<h3><?php esc_html_e( 'AI-Generated Prompt', 'ai-dress-generator' ); ?></h3>
						<p id="aidg-result-prompt" class="aidg-prompt-text"></p>
					</div>

					<div class="aidg-actions">
						<button type="button" class="aidg-btn aidg-btn-secondary" id="aidg-regenerate-btn">
							<span class="dashicon">⟳</span>
							<?php esc_html_e( 'Generate Variation', 'ai-dress-generator' ); ?>
						</button>
						<a href="#" id="aidg-download-btn" class="aidg-btn aidg-btn-success" download>
							<span class="dashicon">⬇</span>
							<?php esc_html_e( 'Download Image', 'ai-dress-generator' ); ?>
						</a>
						<button type="button" class="aidg-btn aidg-btn-secondary" id="aidg-new-design-btn">
							<?php esc_html_e( 'Create New Design', 'ai-dress-generator' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Loading State -->
		<div id="aidg-loading" class="aidg-loading" style="display:none;">
			<div class="aidg-spinner"></div>
			<p><?php esc_html_e( 'Generating your custom dress design...', 'ai-dress-generator' ); ?></p>
		</div>

		<!-- Error State -->
		<div id="aidg-error" class="aidg-error-message" style="display:none;"></div>
	</div>
</div>
