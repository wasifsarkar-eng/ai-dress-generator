<?php
/**
 * AJAX Handlers for AI Dress Generator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle image generation AJAX request
 */
add_action( 'wp_ajax_aidg_generate_image', 'aidg_ajax_generate_image' );
add_action( 'wp_ajax_nopriv_aidg_generate_image', 'aidg_ajax_generate_image' );

function aidg_ajax_generate_image() {
	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'aidg_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security verification failed', 'ai-dress-generator' ) ) );
	}

	// Sanitize inputs
	$inputs = array(
		'style'             => sanitize_text_field( $_POST['style'] ?? '' ),
		'color'             => sanitize_text_field( $_POST['color'] ?? '' ),
		'fabric'            => sanitize_text_field( $_POST['fabric'] ?? '' ),
		'occasion'          => sanitize_text_field( $_POST['occasion'] ?? '' ),
		'details'           => sanitize_text_field( $_POST['details'] ?? '' ),
		'body_type'         => sanitize_text_field( $_POST['body_type'] ?? '' ),
		'image_description' => sanitize_textarea_field( $_POST['image_description'] ?? '' ),
		'photo_id'          => intval( $_POST['photo_id'] ?? 0 ),
		'photo_url'         => esc_url_raw( $_POST['photo_url'] ?? '' ),
	);

	// Validate required fields
	if ( empty( $inputs['style'] ) || empty( $inputs['color'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in all required fields', 'ai-dress-generator' ) ) );
	}

	// Initialize APIs
	$gemini = new AIDG_Gemini_API();
	$image_gen = new AIDG_Image_Generator();
	$replicate = new AIDG_Replicate_API();

	$settings = get_option( 'aidg_settings', array() );
	$api_type = $settings['image_api_type'] ?? 'replicate';

	// Check if APIs are configured
	if ( ! $gemini->is_configured() ) {
		wp_send_json_error( array( 'message' => __( 'Gemini API key not configured. Please contact the administrator.', 'ai-dress-generator' ) ) );
	}

	// Check appropriate image API
	if ( 'replicate' === $api_type && ! $replicate->is_configured() ) {
		wp_send_json_error( array( 'message' => __( 'Replicate API key not configured. Please contact the administrator.', 'ai-dress-generator' ) ) );
	} elseif ( in_array( $api_type, array( 'huggingface', 'stable_diffusion' ), true ) && ! $image_gen->is_configured() ) {
		wp_send_json_error( array( 'message' => __( 'Image API not configured. Please contact the administrator.', 'ai-dress-generator' ) ) );
	}

	// Step 1: Generate refined prompt using Gemini
	$prompt = $gemini->generate_prompt( $inputs );

	if ( is_wp_error( $prompt ) ) {
		wp_send_json_error( array( 'message' => $prompt->get_error_message() ) );
	}

	// Step 2: Generate image using refined prompt
	if ( 'replicate' === $api_type ) {
		$image_result = $replicate->generate( $prompt );
	} else {
		$image_result = $image_gen->generate( $prompt );
	}

	if ( is_wp_error( $image_result ) ) {
		// Include error code and message for debugging
		wp_send_json_error( array( 
			'message'    => $image_result->get_error_message(),
			'error_code' => $image_result->get_error_code(),
		) );
	}

	// Check if still processing
	if ( isset( $image_result['status'] ) && 'processing' === $image_result['status'] ) {
		wp_send_json_error( array(
			'message'          => __( 'Image is still being generated. Please try again in a moment.', 'ai-dress-generator' ),
			'estimated_time'   => $image_result['estimated_time'] ?? 30,
			'still_processing' => true,
		) );
	}

	// Success response
	wp_send_json_success( array(
		'message'        => __( 'Design generated successfully!', 'ai-dress-generator' ),
		'image_url'      => $image_result['url'],
		'attachment_id'  => $image_result['attachment_id'],
		'refined_prompt' => $prompt,
		'photo_id'       => $inputs['photo_id'],
		'photo_url'      => $inputs['photo_url'],
	) );
}

/**
 * Handle reference photo upload
 */
add_action( 'wp_ajax_aidg_upload_reference_photo', 'aidg_ajax_upload_reference_photo' );
add_action( 'wp_ajax_nopriv_aidg_upload_reference_photo', 'aidg_ajax_upload_reference_photo' );

function aidg_ajax_upload_reference_photo() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'aidg_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security verification failed', 'ai-dress-generator' ) ) );
	}

	if ( empty( $_FILES['photo'] ) || empty( $_FILES['photo']['tmp_name'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Please choose a valid image file', 'ai-dress-generator' ) ) );
	}

	$file = $_FILES['photo'];
	$file_type = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'] );
	$allowed_types = array( 'image/jpeg', 'image/png', 'image/webp' );

	if ( empty( $file_type['type'] ) || ! in_array( $file_type['type'], $allowed_types, true ) ) {
		wp_send_json_error( array( 'message' => __( 'Only JPG, PNG, and WEBP images are supported', 'ai-dress-generator' ) ) );
	}

	if ( ! function_exists( 'media_handle_upload' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
	}

	$attachment_id = media_handle_upload( 'photo', 0 );

	if ( is_wp_error( $attachment_id ) ) {
		wp_send_json_error( array( 'message' => $attachment_id->get_error_message() ) );
	}

	$image_url = wp_get_attachment_url( $attachment_id );

	wp_send_json_success( array(
		'message'       => __( 'Photo uploaded successfully', 'ai-dress-generator' ),
		'attachment_id' => $attachment_id,
		'url'           => $image_url,
	) );
}

/**
 * Handle image download AJAX request
 */
add_action( 'wp_ajax_aidg_download_image', 'aidg_ajax_download_image' );
add_action( 'wp_ajax_nopriv_aidg_download_image', 'aidg_ajax_download_image' );

function aidg_ajax_download_image() {
	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'aidg_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security verification failed', 'ai-dress-generator' ) ) );
	}

	$attachment_id = intval( $_POST['attachment_id'] ?? 0 );

	if ( empty( $attachment_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid image', 'ai-dress-generator' ) ) );
	}

	$file_path = get_attached_file( $attachment_id );

	if ( ! file_exists( $file_path ) ) {
		wp_send_json_error( array( 'message' => __( 'File not found', 'ai-dress-generator' ) ) );
	}

	// Return download URL instead of direct download
	$download_url = wp_get_attachment_url( $attachment_id );

	wp_send_json_success( array(
		'download_url' => $download_url,
		'filename'     => basename( $file_path ),
	) );
}

/**
 * Handle image regeneration AJAX request
 */
add_action( 'wp_ajax_aidg_regenerate_image', 'aidg_ajax_regenerate_image' );
add_action( 'wp_ajax_nopriv_aidg_regenerate_image', 'aidg_ajax_regenerate_image' );

function aidg_ajax_regenerate_image() {
	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'aidg_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security verification failed', 'ai-dress-generator' ) ) );
	}

	$prompt = sanitize_textarea_field( $_POST['prompt'] ?? '' );

	if ( empty( $prompt ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid prompt', 'ai-dress-generator' ) ) );
	}

	// Initialize image generators
	$image_gen = new AIDG_Image_Generator();
	$replicate = new AIDG_Replicate_API();

	$settings = get_option( 'aidg_settings', array() );
	$api_type = $settings['image_api_type'] ?? 'replicate';

	if ( 'replicate' === $api_type ) {
		if ( ! $replicate->is_configured() ) {
			wp_send_json_error( array( 'message' => __( 'Replicate API not configured', 'ai-dress-generator' ) ) );
		}
		$image_result = $replicate->generate( $prompt );
	} else {
		if ( ! $image_gen->is_configured() ) {
			wp_send_json_error( array( 'message' => __( 'Image API not configured', 'ai-dress-generator' ) ) );
		}
		$image_result = $image_gen->generate( $prompt );
	}

	if ( is_wp_error( $image_result ) ) {
		wp_send_json_error( array( 'message' => $image_result->get_error_message() ) );
	}

	// Check if still processing
	if ( isset( $image_result['status'] ) && 'processing' === $image_result['status'] ) {
		wp_send_json_error( array(
			'message'          => __( 'Image is still being generated. Please try again in a moment.', 'ai-dress-generator' ),
			'estimated_time'   => $image_result['estimated_time'] ?? 30,
			'still_processing' => true,
		) );
	}

	wp_send_json_success( array(
		'message'       => __( 'New variation generated!', 'ai-dress-generator' ),
		'image_url'     => $image_result['url'],
		'attachment_id' => $image_result['attachment_id'],
	) );
}

/**
 * Handle quote submission
 */
add_action( 'wp_ajax_aidg_submit_quote', 'aidg_ajax_submit_quote' );
add_action( 'wp_ajax_nopriv_aidg_submit_quote', 'aidg_ajax_submit_quote' );

function aidg_ajax_submit_quote() {
	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'aidg_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security verification failed', 'ai-dress-generator' ) ) );
	}

	// Sanitize inputs
	$customer_name = sanitize_text_field( $_POST['name'] ?? '' );
	$customer_email = sanitize_email( $_POST['email'] ?? '' );
	$customer_phone = sanitize_text_field( $_POST['phone'] ?? '' );
	$customer_notes = sanitize_textarea_field( $_POST['notes'] ?? '' );
	$design_url = esc_url_raw( $_POST['design_url'] ?? '' );
	$design_id = intval( $_POST['design_id'] ?? 0 );
	$occasion = sanitize_text_field( $_POST['occasion'] ?? '' );
	$style = sanitize_text_field( $_POST['style'] ?? '' );
	$color = sanitize_text_field( $_POST['color'] ?? '' );
	$fabric = sanitize_text_field( $_POST['fabric'] ?? '' );
	$body_type = sanitize_text_field( $_POST['body_type'] ?? '' );
	$details = sanitize_textarea_field( $_POST['details'] ?? '' );
	$image_description = sanitize_textarea_field( $_POST['image_description'] ?? '' );
	$refined_prompt = sanitize_textarea_field( $_POST['refined_prompt'] ?? '' );
	$photo_id = intval( $_POST['photo_id'] ?? 0 );
	$photo_url = esc_url_raw( $_POST['photo_url'] ?? '' );

	// Validate required fields
	if ( empty( $customer_name ) || empty( $customer_email ) || empty( $design_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in all required fields', 'ai-dress-generator' ) ) );
	}

	if ( ! is_email( $customer_email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address', 'ai-dress-generator' ) ) );
	}

	// Prepare quote data
	$quote_data = array(
		'customer_name' => $customer_name,
		'customer_email' => $customer_email,
		'customer_phone' => $customer_phone,
		'customer_notes' => $customer_notes,
		'design_id' => $design_id,
		'design_url' => $design_url,
		'occasion' => $occasion,
		'style' => $style,
		'color' => $color,
		'fabric' => $fabric,
		'body_type' => $body_type,
		'details' => $details,
		'image_description' => $image_description,
		'refined_prompt' => $refined_prompt,
		'photo_id' => $photo_id,
		'photo_url' => $photo_url,
		'submitted_at' => current_time( 'mysql' ),
		'ip_address' => sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' ),
	);

	/**
	 * Allow custom handling of quote submission
	 * Filter: aidg_submit_quote_data
	 * This can be used to send emails, create posts, integrate with CRM, etc.
	 */
	$result = apply_filters( 'aidg_submit_quote_data', true, $quote_data );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => $result->get_error_message() ) );
	}

	// Success
	wp_send_json_success( array(
		'message' => __( 'Your quote request has been submitted! We will contact you soon.', 'ai-dress-generator' ),
		'quote_data' => $quote_data,
	) );
}
