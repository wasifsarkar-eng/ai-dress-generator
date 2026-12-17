<?php
/**
 * Admin Settings Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = get_option( 'aidg_settings', array() );
?>

<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
	
	<div class="aidg-settings-container">
		<div class="aidg-settings-info">
			<h2><?php esc_html_e( 'API Configuration', 'ai-dress-generator' ); ?></h2>
			<p><?php esc_html_e( 'Configure your API keys to enable the AI Dress Generator. You\'ll need at least one image generation API.', 'ai-dress-generator' ); ?></p>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'aidg_settings_group' ); ?>

			<table class="form-table">
				<tr>
					<th scope="row">
						<label for="gemini_api_key"><?php esc_html_e( 'Google Gemini API Key', 'ai-dress-generator' ); ?> <span class="required">*</span></label>
					</th>
					<td>
						<input type="password" id="gemini_api_key" name="aidg_settings[gemini_api_key]" 
							   value="<?php echo esc_attr( $settings['gemini_api_key'] ?? '' ); ?>" 
							   class="large-text" placeholder="AIza..." />
						<p class="description">
							<?php printf(
								// translators: %s is the link to Google AI Studio
								esc_html__( 'Get your free API key from %s', 'ai-dress-generator' ),
								'<a href="https://ai.google.dev/tutorials/setup" target="_blank">Google AI Studio</a>'
							); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="image_api_type"><?php esc_html_e( 'Image Generation API', 'ai-dress-generator' ); ?> <span class="required">*</span></label>
					</th>
					<td>
						<select id="image_api_type" name="aidg_settings[image_api_type]">
							<option value="replicate" <?php selected( $settings['image_api_type'] ?? 'replicate', 'replicate' ); ?>>
								<?php esc_html_e( 'Replicate (Recommended)', 'ai-dress-generator' ); ?>
							</option>
							<option value="huggingface" <?php selected( $settings['image_api_type'] ?? '', 'huggingface' ); ?>>
								<?php esc_html_e( 'Hugging Face', 'ai-dress-generator' ); ?>
							</option>
							<option value="stable_diffusion" <?php selected( $settings['image_api_type'] ?? '', 'stable_diffusion' ); ?>>
								<?php esc_html_e( 'Stable Diffusion', 'ai-dress-generator' ); ?>
							</option>
						</select>
						<p class="description"><?php esc_html_e( 'Select your preferred image generation service', 'ai-dress-generator' ); ?></p>
					</td>
				</tr>

				<!-- Replicate Configuration -->
				<tr id="replicate-config" class="api-config">
					<th scope="row">
						<label for="replicate_api_key"><?php esc_html_e( 'Replicate API Token', 'ai-dress-generator' ); ?></label>
					</th>
					<td>
						<input type="password" id="replicate_api_key" name="aidg_settings[replicate_api_key]" 
							   value="<?php echo esc_attr( $settings['replicate_api_key'] ?? '' ); ?>" 
							   class="large-text" placeholder="r8_..." />
						<p class="description">
							<?php printf(
								esc_html__( 'Get your API token from %s. Set it in your environment: export REPLICATE_API_TOKEN=your_token', 'ai-dress-generator' ),
								'<a href="https://replicate.com/account/api-tokens" target="_blank">Replicate API Tokens</a>'
							); ?>
						</p>
					</td>
				</tr>

				<tr id="replicate-model" class="api-config">
					<th scope="row">
						<label for="replicate_model"><?php esc_html_e( 'Replicate Model', 'ai-dress-generator' ); ?></label>
					</th>
					<td>
						<select id="replicate_model" name="aidg_settings[replicate_model]">
							<option value="stable-diffusion-3.5-large" <?php selected( $settings['replicate_model'] ?? 'stable-diffusion-3.5-large', 'stable-diffusion-3.5-large' ); ?>>
								<?php esc_html_e( 'Stable Diffusion 3.5 Large (Recommended)', 'ai-dress-generator' ); ?>
							</option>
							<option value="stable-diffusion-3-medium" <?php selected( $settings['replicate_model'] ?? '', 'stable-diffusion-3-medium' ); ?>>
								<?php esc_html_e( 'Stable Diffusion 3 Medium', 'ai-dress-generator' ); ?>
							</option>
							<option value="sdxl" <?php selected( $settings['replicate_model'] ?? '', 'sdxl' ); ?>>
								<?php esc_html_e( 'Stable Diffusion XL', 'ai-dress-generator' ); ?>
							</option>
						</select>
						<p class="description"><?php esc_html_e( 'Select which Stable Diffusion model to use', 'ai-dress-generator' ); ?></p>
					</td>
				</tr>

				<!-- Hugging Face Configuration -->
				<tr id="hf-config" class="api-config" style="display:none;">
					<th scope="row">
						<label for="huggingface_api_key"><?php esc_html_e( 'Hugging Face API Key', 'ai-dress-generator' ); ?></label>
					</th>
					<td>
						<input type="password" id="huggingface_api_key" name="aidg_settings[huggingface_api_key]" 
							   value="<?php echo esc_attr( $settings['huggingface_api_key'] ?? '' ); ?>" 
							   class="large-text" placeholder="hf_..." />
						<p class="description">
							<?php printf(
								esc_html__( 'Required if using Hugging Face. Get your key from %s', 'ai-dress-generator' ),
								'<a href="https://huggingface.co/settings/tokens" target="_blank">Hugging Face Account Settings</a>'
							); ?>
						</p>
					</td>
				</tr>

				<!-- Stable Diffusion Configuration -->
				<tr id="sd-config-url" class="api-config" style="display:none;">
					<th scope="row">
						<label for="stable_diffusion_url"><?php esc_html_e( 'Stable Diffusion API URL', 'ai-dress-generator' ); ?></label>
					</th>
					<td>
						<input type="text" id="stable_diffusion_url" name="aidg_settings[stable_diffusion_url]" 
							   value="<?php echo esc_url( $settings['stable_diffusion_url'] ?? '' ); ?>" 
							   class="large-text" placeholder="https://api.stability.ai/v1/generate" />
						<p class="description">
							<?php esc_html_e( 'The API endpoint for your Stable Diffusion service', 'ai-dress-generator' ); ?>
						</p>
					</td>
				</tr>

				<tr id="sd-config-key" class="api-config" style="display:none;">
					<th scope="row">
						<label for="stable_diffusion_key"><?php esc_html_e( 'Stable Diffusion API Key', 'ai-dress-generator' ); ?></label>
					</th>
					<td>
						<input type="password" id="stable_diffusion_key" name="aidg_settings[stable_diffusion_key]" 
							   value="<?php echo esc_attr( $settings['stable_diffusion_key'] ?? '' ); ?>" 
							   class="large-text" />
						<p class="description">
							<?php esc_html_e( 'Required if using Stable Diffusion API', 'ai-dress-generator' ); ?>
						</p>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Plugin Usage', 'ai-dress-generator' ); ?></h2>
			<div class="aidg-usage-info">
				<p><?php esc_html_e( 'To display the AI Dress Generator form on your page or post, use the following shortcode:', 'ai-dress-generator' ); ?></p>
				<code>[ai_dress_generator]</code>
			</div>

			<h2><?php esc_html_e( 'API Documentation', 'ai-dress-generator' ); ?></h2>
			<div class="aidg-docs">
				<h3><?php esc_html_e( 'Supported APIs:', 'ai-dress-generator' ); ?></h3>
				<ul>
					<li>
						<strong><?php esc_html_e( 'Replicate', 'ai-dress-generator' ); ?>:</strong>
						<?php printf(
							esc_html__( 'Recommended. Fast image generation with multiple models. Get token at %s', 'ai-dress-generator' ),
							'<a href="https://replicate.com/account/api-tokens" target="_blank">replicate.com/account/api-tokens</a>'
						); ?>
					</li>
					<li>
						<strong><?php esc_html_e( 'Google Gemini', 'ai-dress-generator' ); ?>:</strong>
						<?php printf(
							esc_html__( 'Free API for prompt generation. Get started at %s', 'ai-dress-generator' ),
							'<a href="https://ai.google.dev" target="_blank">ai.google.dev</a>'
						); ?>
					</li>
					<li>
						<strong><?php esc_html_e( 'Hugging Face', 'ai-dress-generator' ); ?>:</strong>
						<?php printf(
							esc_html__( 'Free inference API. Free credits available. %s', 'ai-dress-generator' ),
							'<a href="https://huggingface.co" target="_blank">huggingface.co</a>'
						); ?>
					</li>
					<li>
						<strong><?php esc_html_e( 'Stable Diffusion', 'ai-dress-generator' ); ?>:</strong>
						<?php printf(
							esc_html__( 'Self-hosted or Stability API. %s', 'ai-dress-generator' ),
							'<a href="https://stability.ai" target="_blank">stability.ai</a>'
						); ?>
					</li>
				</ul>
			</div>

			<?php submit_button(); ?>
		</form>
	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function() {
		const apiType = document.getElementById('image_api_type');
		
		function updateApiConfig() {
			const replicateConfig = document.getElementById('replicate-config');
			const replicateModel = document.getElementById('replicate-model');
			const hfConfig = document.getElementById('hf-config');
			const sdUrlConfig = document.getElementById('sd-config-url');
			const sdKeyConfig = document.getElementById('sd-config-key');
			
			// Hide all first
			if (replicateConfig) replicateConfig.style.display = 'none';
			if (replicateModel) replicateModel.style.display = 'none';
			if (hfConfig) hfConfig.style.display = 'none';
			if (sdUrlConfig) sdUrlConfig.style.display = 'none';
			if (sdKeyConfig) sdKeyConfig.style.display = 'none';
			
			// Show relevant configs
			if (apiType.value === 'replicate') {
				if (replicateConfig) replicateConfig.style.display = 'table-row';
				if (replicateModel) replicateModel.style.display = 'table-row';
			} else if (apiType.value === 'huggingface') {
				if (hfConfig) hfConfig.style.display = 'table-row';
			} else if (apiType.value === 'stable_diffusion') {
				if (sdUrlConfig) sdUrlConfig.style.display = 'table-row';
				if (sdKeyConfig) sdKeyConfig.style.display = 'table-row';
			}
		}
		
		apiType.addEventListener('change', updateApiConfig);
		updateApiConfig();
	});
</script>

<style>
	.aidg-settings-container {
		max-width: 900px;
		margin: 20px 0;
	}

	.aidg-settings-info {
		background: #fff;
		padding: 20px;
		border-left: 4px solid #0073aa;
		margin-bottom: 20px;
	}

	.aidg-settings-info h2 {
		margin-top: 0;
	}

	.aidg-usage-info {
		background: #f5f5f5;
		padding: 15px;
		border-radius: 4px;
		margin: 20px 0;
	}

	.aidg-usage-info code {
		background: #fff;
		padding: 2px 6px;
		border-radius: 3px;
		font-size: 14px;
		display: inline-block;
		margin: 10px 0;
	}

	.aidg-docs {
		background: #f9f9f9;
		padding: 20px;
		border: 1px solid #ddd;
		border-radius: 4px;
		margin: 20px 0;
	}

	.aidg-docs ul {
		margin: 10px 0 10px 20px;
	}

	.aidg-docs li {
		margin: 10px 0;
		line-height: 1.6;
	}

	.aidg-docs a {
		color: #0073aa;
		text-decoration: none;
	}

	.aidg-docs a:hover {
		text-decoration: underline;
	}

	.required {
		color: #dc3545;
	}
</style>
