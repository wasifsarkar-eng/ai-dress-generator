<?php
/**
 * Gemini API Integration Class
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIDG_Gemini_API {
	private $api_key;
	// Using gemini-2.5-flash (stable, best price-performance model)
	// Alternative: gemini-2.5-pro (more advanced reasoning)
	// Note: gemini-1.5-flash was deprecated as of April 2026
	private $api_endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

	public function __construct() {
		$settings = get_option( 'aidg_settings', array() );
		$this->api_key = $settings['gemini_api_key'] ?? '';
	}

	/**
	 * Generate refined prompt from user inputs
	 * 
	 * @param array $user_inputs User form inputs
	 * @return string|WP_Error Refined prompt or error
	 */
	public function generate_prompt( $user_inputs ) {
		if ( empty( $this->api_key ) ) {
			return new WP_Error( 'missing_api_key', __( 'Gemini API key not configured', 'ai-dress-generator' ) );
		}

		// Build the initial prompt for Gemini
		$system_prompt = $this->build_system_prompt( $user_inputs );

		// Prepare request
		$args = array(
			'headers' => array(
				'Content-Type' => 'application/json',
			),
			'body'    => json_encode( array(
				'contents' => array(
					array(
						'parts' => array(
							array(
								'text' => $system_prompt,
							),
						),
					),
				),
				'generationConfig' => array(
					'temperature'     => 0.7,
					'topK'            => 40,
					'topP'            => 0.95,
					'maxOutputTokens' => 1024,
				),
			) ),
			'timeout' => 30,
		);

		// Make API request
		$response = wp_remote_post(
			$this->api_endpoint . '?key=' . $this->api_key,
			$args
		);

		// Handle errors
		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'api_error', $response->get_error_message() );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		// Check for API errors
		if ( isset( $body['error'] ) ) {
			return new WP_Error(
				'api_error',
				sprintf(
					__( 'Gemini API Error: %s', 'ai-dress-generator' ),
					$body['error']['message'] ?? 'Unknown error'
				)
			);
		}

		// Extract and return the generated prompt
		if ( isset( $body['candidates'][0]['content']['parts'][0]['text'] ) ) {
			return trim( $body['candidates'][0]['content']['parts'][0]['text'] );
		}

		return new WP_Error( 'invalid_response', __( 'Invalid response from Gemini API', 'ai-dress-generator' ) );
	}

	/**
	 * Build system prompt for Gemini
	 * 
	 * @param array $inputs User inputs
	 * @return string System prompt
	 */
	private function build_system_prompt( $inputs ) {
		$prompt = "You are an expert fashion designer AI assistant. Your task is to create a highly detailed, vivid description of a custom dress design based on user inputs.\n\n";
		$prompt .= "User Requirements:\n";
		$prompt .= "- Style: " . ( $inputs['style'] ?? 'modern' ) . "\n";
		$prompt .= "- Color: " . ( $inputs['color'] ?? 'any' ) . "\n";
		$prompt .= "- Fabric: " . ( $inputs['fabric'] ?? 'any' ) . "\n";
		$prompt .= "- Occasion: " . ( $inputs['occasion'] ?? 'casual' ) . "\n";
		$prompt .= "- Details: " . ( $inputs['details'] ?? 'none specified' ) . "\n";
		$prompt .= "- Body Type: " . ( $inputs['body_type'] ?? 'any' ) . "\n";

		if ( ! empty( $inputs['image_description'] ) ) {
			$prompt .= "- Inspiration Image Details: " . $inputs['image_description'] . "\n";
		}

		if ( ! empty( $inputs['photo_id'] ) || ! empty( $inputs['photo_url'] ) ) {
			$prompt .= "- Reference Photo Uploaded: yes (treat as broad styling context only)\n";
		}

		$prompt .= "\nIMPORTANT CONSTRAINTS:\n";
		$prompt .= "1. Do NOT attempt to replicate any specific person's face or features\n";
		$prompt .= "2. Treat any uploaded images only as style inspiration, not as templates to copy\n";
		$prompt .= "3. Create an original dress design that incorporates the style elements mentioned\n";
		$prompt .= "4. Include details about: silhouette, neckline, sleeves, length, embellishments, textures\n\n";

		$prompt .= "Generate a detailed fashion prompt for image generation. The prompt should be vivid, specific, and suitable for AI image generation models. ";
		$prompt .= "Return ONLY the fashion description prompt, nothing else. No explanations or additional text.";

		return $prompt;
	}

	/**
	 * Check if API is configured
	 * 
	 * @return bool
	 */
	public function is_configured() {
		return ! empty( $this->api_key );
	}
}
