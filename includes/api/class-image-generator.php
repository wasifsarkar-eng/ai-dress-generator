<?php
/**
 * Image Generation API Integration Class
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIDG_Image_Generator {
	private $api_type;
	private $huggingface_key;
	private $stable_diffusion_url;
	private $stable_diffusion_key;

	// Hugging Face endpoints
	const HF_ENDPOINT = 'https://api-inference.huggingface.co/models/stabilityai/stable-diffusion-2-1';

	public function __construct() {
		$settings = get_option( 'aidg_settings', array() );
		
		$this->api_type              = $settings['image_api_type'] ?? 'huggingface';
		$this->huggingface_key       = $settings['huggingface_api_key'] ?? '';
		$this->stable_diffusion_url  = $settings['stable_diffusion_url'] ?? '';
		$this->stable_diffusion_key  = $settings['stable_diffusion_key'] ?? '';
	}

	/**
	 * Generate image from prompt
	 * 
	 * @param string $prompt The image generation prompt
	 * @return array|WP_Error Array with image data or error
	 */
	public function generate( $prompt ) {
		switch ( $this->api_type ) {
			case 'stable_diffusion':
				return $this->generate_stable_diffusion( $prompt );
			case 'huggingface':
			default:
				return $this->generate_huggingface( $prompt );
		}
	}

	/**
	 * Generate using Hugging Face API
	 * 
	 * @param string $prompt The prompt
	 * @return array|WP_Error
	 */
	private function generate_huggingface( $prompt ) {
		if ( empty( $this->huggingface_key ) ) {
			return new WP_Error( 'missing_api_key', __( 'Hugging Face API key not configured', 'ai-dress-generator' ) );
		}

		$payload = array(
			'inputs' => $prompt,
		);

		$args = array(
			'headers' => array(
				'Authorization' => 'Bearer ' . $this->huggingface_key,
				'Content-Type'  => 'application/json',
			),
			'body'    => json_encode( $payload ),
			'timeout' => 60,
		);

		$response = wp_remote_post( self::HF_ENDPOINT, $args );

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'api_error', $response->get_error_message() );
		}

		$status_code = wp_remote_retrieve_response_code( $response );

		if ( 200 !== $status_code ) {
			$body = wp_remote_retrieve_body( $response );
			$error_data = json_decode( $body, true );

			// Check for processing status
			if ( 200 === $status_code || isset( $error_data['estimated_time'] ) ) {
				return array(
					'status'          => 'processing',
					'estimated_time'  => $error_data['estimated_time'] ?? 30,
				);
			}

			return new WP_Error(
				'api_error',
				sprintf(
					__( 'Image generation failed: %s', 'ai-dress-generator' ),
					$error_data['error'] ?? 'Unknown error'
				)
			);
		}

		// Save the image
		$image_data = wp_remote_retrieve_body( $response );
		return $this->save_image( $image_data, 'huggingface' );
	}

	/**
	 * Generate using Stable Diffusion API
	 * 
	 * @param string $prompt The prompt
	 * @return array|WP_Error
	 */
	private function generate_stable_diffusion( $prompt ) {
		if ( empty( $this->stable_diffusion_url ) || empty( $this->stable_diffusion_key ) ) {
			return new WP_Error(
				'missing_config',
				__( 'Stable Diffusion configuration not complete', 'ai-dress-generator' )
			);
		}

		$payload = array(
			'prompt'        => $prompt,
			'negative_prompt' => $this->get_negative_prompt(),
			'num_outputs'   => 1,
			'num_inference_steps' => 50,
			'guidance_scale' => 7.5,
		);

		$args = array(
			'headers' => array(
				'Content-Type' => 'application/json',
			),
			'body'    => json_encode( $payload ),
			'timeout' => 120,
		);

		// Add authentication if needed (depends on the Stable Diffusion instance)
		if ( ! empty( $this->stable_diffusion_key ) ) {
			$args['headers']['Authorization'] = 'Bearer ' . $this->stable_diffusion_key;
		}

		$response = wp_remote_post( $this->stable_diffusion_url, $args );

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'api_error', $response->get_error_message() );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		// Check for errors
		if ( isset( $body['error'] ) ) {
			return new WP_Error( 'api_error', $body['error'] );
		}

		// Extract base64 image
		if ( isset( $body['output'][0] ) ) {
			return $this->save_image( $body['output'][0], 'stable_diffusion' );
		}

		return new WP_Error(
			'invalid_response',
			__( 'Invalid response from Stable Diffusion', 'ai-dress-generator' )
		);
	}

	/**
	 * Get negative prompt
	 * 
	 * @return string
	 */
	private function get_negative_prompt() {
		return 'blurry, low quality, distorted, duplicate, extra limbs, bad anatomy, deformed, split image, mutated, bad face, ugly, poorly drawn, error, bad proportions, watermark, text';
	}

	/**
	 * Save image to media library
	 * 
	 * @param mixed $image_data Image data (binary or base64)
	 * @param string $source API source
	 * @return array|WP_Error
	 */
	private function save_image( $image_data, $source ) {
		// Ensure media library directory exists
		if ( ! function_exists( 'wp_upload_dir' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$upload_dir = wp_upload_dir();

		// Create a unique filename
		$filename = 'ai-dress-' . sanitize_file_name( wp_generate_uuid4() ) . '.png';
		$filepath = $upload_dir['path'] . '/' . $filename;

		// Handle different image formats
		if ( strpos( $image_data, 'data:image' ) === 0 ) {
			// Base64 encoded image
			$image_data = preg_replace( '#^data:image/\w+;base64,#i', '', $image_data );
			$image_data = base64_decode( $image_data, true );
		}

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
			'post_title'     => __( 'AI Generated Dress Design', 'ai-dress-generator' ),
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
			'source'        => $source,
		);
	}

	/**
	 * Check if image API is configured
	 * 
	 * @return bool
	 */
	public function is_configured() {
		if ( 'stable_diffusion' === $this->api_type ) {
			return ! empty( $this->stable_diffusion_url ) && ! empty( $this->stable_diffusion_key );
		}

		return ! empty( $this->huggingface_key );
	}
}
