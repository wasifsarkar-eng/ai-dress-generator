<?php
/**
 * Replicate API Integration Class
 * For nano/Stable Diffusion image generation via Replicate.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIDG_Replicate_API {
	private $api_key;
	
	// Alternative models available on Replicate
	private $model_options = array(
		'stable-diffusion-3.5-large' => 'stability-ai/stable-diffusion-3.5-large',
		'stable-diffusion-3-medium' => 'stability-ai/stable-diffusion-3-medium',
		'sdxl' => 'stability-ai/sdxl',
	);

	public function __construct() {
		$settings = get_option( 'aidg_settings', array() );
		$this->api_key = $settings['replicate_api_key'] ?? '';
	}

	/**
	 * Generate image from prompt using Replicate
	 * 
	 * @param string $prompt The image generation prompt
	 * @return array|WP_Error Array with image data or error
	 */
	public function generate( $prompt ) {
		if ( empty( $this->api_key ) ) {
			return new WP_Error( 'missing_api_key', __( 'Replicate API key not configured', 'ai-dress-generator' ) );
		}

		// Get the selected model
		$settings = get_option( 'aidg_settings', array() );
		$selected_model = $settings['replicate_model'] ?? 'stable-diffusion-3.5-large';
		$model_path = $this->model_options[ $selected_model ] ?? $this->model_options['stable-diffusion-3.5-large'];

		// Build model-specific endpoint
		$api_endpoint = 'https://api.replicate.com/v1/models/' . $model_path . '/predictions';

		// Input parameters for Stable Diffusion models on Replicate
		$input = array(
			'prompt' => $prompt,
			'cfg' => 4.5,
			'aspect_ratio' => '1:1',
			'output_format' => 'webp',
			'prompt_strength' => 0.85,
		);

		// Add negative prompt if supported
		if ( ! empty( $this->get_negative_prompt() ) ) {
			$input['negative_prompt'] = $this->get_negative_prompt();
		}

		$payload = array(
			'input' => $input,
		);

		$args = array(
			'headers' => array(
				'Content-Type'  => 'application/json',
				'Authorization' => 'Bearer ' . $this->api_key,
				'Prefer' => 'wait',
			),
			'body'    => json_encode( $payload ),
			'timeout' => 120,
		);

		$response = wp_remote_post( $api_endpoint, $args );

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'api_error', $response->get_error_message() );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		$status_code = wp_remote_retrieve_response_code( $response );
		
		// DEBUG: Log the full response for troubleshooting
		$raw_response = wp_remote_retrieve_body( $response );
		error_log( '===== REPLICATE API RESPONSE =====' );
		error_log( 'Status Code: ' . $status_code );
		error_log( 'Endpoint: ' . $api_endpoint );
		error_log( 'Response Body: ' . $raw_response );
		error_log( 'Parsed Body: ' . json_encode( $body, JSON_PRETTY_PRINT ) );
		error_log( '===== END RESPONSE =====' );
		
		// Store for debugging access
		set_transient( 'aidg_replicate_last_response_' . get_current_user_id(), $raw_response, 3600 );

		// Check for errors
		if ( isset( $body['error'] ) ) {
			return new WP_Error( 'api_error', $body['error'] );
		}

		// Check if completed (Prefer: wait should return completed status)
		if ( isset( $body['status'] ) && 'succeeded' === $body['status'] ) {
			if ( isset( $body['output'] ) ) {
				// Output can be a string URL or an array of URLs
				$image_url = is_array( $body['output'] ) ? $body['output'][0] : $body['output'];
				
				if ( ! empty( $image_url ) ) {
					return $this->save_image_from_url( $image_url );
				}
			}
		}

		// Check if request is still processing
		if ( isset( $body['status'] ) && in_array( $body['status'], array( 'starting', 'processing' ), true ) ) {
			return array(
				'status'        => 'processing',
				'prediction_id' => $body['id'] ?? null,
			);
		}

		// DEBUG: Return actual response for debugging
		$debug_response = json_encode( $body, JSON_PRETTY_PRINT );
		error_log( '===== UNEXPECTED REPLICATE RESPONSE =====' );
		error_log( $debug_response );
		error_log( '===== END =====' );

		return new WP_Error(
			'invalid_response',
			sprintf(
				__( 'Invalid response from Replicate API. Status Code: %d. Response: %s', 'ai-dress-generator' ),
				$status_code,
				$debug_response
			)
		);
	}

	/**
	 * Check prediction status
	 * 
	 * @param string $prediction_id Prediction ID from Replicate
	 * @return array|WP_Error
	 */
	public function check_status( $prediction_id ) {
		if ( empty( $this->api_key ) || empty( $prediction_id ) ) {
			return new WP_Error( 'invalid_input', 'Missing API key or prediction ID' );
		}

		$url = 'https://api.replicate.com/v1/predictions/' . $prediction_id;

		$args = array(
			'headers' => array(
				'Authorization' => 'Bearer ' . $this->api_key,
			),
			'timeout' => 30,
		);

		$response = wp_remote_get( $url, $args );

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'api_error', $response->get_error_message() );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( isset( $body['error'] ) ) {
			return new WP_Error( 'api_error', $body['error'] );
		}

		// Still processing
		if ( isset( $body['status'] ) && in_array( $body['status'], array( 'starting', 'processing' ), true ) ) {
			return array(
				'status' => 'processing',
			);
		}

		// Completed
		if ( isset( $body['status'] ) && 'succeeded' === $body['status'] ) {
			if ( isset( $body['output'] ) ) {
				// Output can be a string URL or an array of URLs
				$image_url = is_array( $body['output'] ) ? $body['output'][0] : $body['output'];
				
				if ( ! empty( $image_url ) ) {
					return $this->save_image_from_url( $image_url );
				}
			}
		}

		// DEBUG: Log unexpected response
		error_log( '===== REPLICATE STATUS CHECK RESPONSE =====' );
		error_log( 'Response: ' . wp_remote_retrieve_body( $response ) );
		error_log( 'Parsed: ' . json_encode( $body, JSON_PRETTY_PRINT ) );
		error_log( '===== END RESPONSE =====' );

		return new WP_Error( 'generation_failed', 'Image generation failed or is still processing' );
	}

	/**
	 * Get negative prompt
	 * 
	 * @return string
	 */
	private function get_negative_prompt() {
		return 'blurry, low quality, distorted, duplicate, extra limbs, bad anatomy, deformed, split image, mutated, bad face, ugly, poorly drawn, error, bad proportions, watermark, text, nsfw';
	}

	/**
	 * Save image from URL
	 * 
	 * @param string $image_url Image URL from Replicate
	 * @return array|WP_Error
	 */
	private function save_image_from_url( $image_url ) {
		if ( ! function_exists( 'wp_upload_dir' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$upload_dir = wp_upload_dir();

		// Create a unique filename
		$filename = 'ai-dress-' . sanitize_file_name( wp_generate_uuid4() ) . '.png';
		$filepath = $upload_dir['path'] . '/' . $filename;

		// Download the image
		$response = wp_remote_get( $image_url );

		if ( is_wp_error( $response ) ) {
			return new WP_Error(
				'download_error',
				__( 'Failed to download generated image', 'ai-dress-generator' )
			);
		}

		$image_data = wp_remote_retrieve_body( $response );

		// Write file
		$written = file_put_contents( $filepath, $image_data );

		if ( false === $written ) {
			return new WP_Error(
				'file_write_error',
				__( 'Failed to save generated image', 'ai-dress-generator' )
			);
		}

		// Create attachment
		$attachment = array(
			'post_mime_type' => 'image/png',
			'post_title'     => __( 'AI Generated Dress Design (Replicate)', 'ai-dress-generator' ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		);

		$attachment_id = wp_insert_attachment( $attachment, $filepath );

		if ( is_wp_error( $attachment_id ) ) {
			unlink( $filepath );
			return $attachment_id;
		}

		// Generate attachment metadata
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$attach_data = wp_generate_attachment_metadata( $attachment_id, $filepath );
		wp_update_attachment_metadata( $attachment_id, $attach_data );

		return array(
			'success'       => true,
			'attachment_id' => $attachment_id,
			'url'           => wp_get_attachment_url( $attachment_id ),
			'source'        => 'replicate',
		);
	}

	/**
	 * Check if API is configured
	 * 
	 * @return bool
	 */
	public function is_configured() {
		return ! empty( $this->api_key );
	}

	/**
	 * Get last response for debugging
	 * Returns the raw response from the last API call
	 * 
	 * @return string
	 */
	public function get_last_response() {
		$transient_key = 'aidg_replicate_last_response_' . get_current_user_id();
		return get_transient( $transient_key ) ?: 'No recent response';
	}
}
