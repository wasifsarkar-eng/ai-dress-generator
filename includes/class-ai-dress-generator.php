<?php
/**
 * Main Plugin Class
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AI_Dress_Generator {
	private static $instance = null;

	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		// Admin hooks
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		
		// Frontend hooks
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		
		// Shortcode
		add_shortcode( 'ai_dress_generator', array( $this, 'render_generator_form' ) );
	}

	/**
	 * Register admin menu
	 */
	public function register_admin_menu() {
		add_menu_page(
			__( 'AI Dress Generator', 'ai-dress-generator' ),
			__( 'AI Dress Generator', 'ai-dress-generator' ),
			'manage_options',
			'ai-dress-generator',
			array( $this, 'render_settings_page' ),
			'dashicons-admin-generic',
			99
		);
	}

	/**
	 * Register plugin settings
	 */
	public function register_settings() {
		register_setting( 'aidg_settings_group', 'aidg_settings', array(
			'sanitize_callback' => array( $this, 'sanitize_settings' ),
		) );
	}

	/**
	 * Sanitize settings
	 */
	public function sanitize_settings( $input ) {
		$output = get_option( 'aidg_settings', array() );

		$output['gemini_api_key'] = sanitize_text_field( $input['gemini_api_key'] ?? '' );
		$output['image_api_type'] = sanitize_text_field( $input['image_api_type'] ?? 'replicate' );
		$output['replicate_api_key'] = sanitize_text_field( $input['replicate_api_key'] ?? '' );
		$output['replicate_model'] = sanitize_text_field( $input['replicate_model'] ?? 'stable-diffusion-3.5-large' );
		$output['huggingface_api_key'] = sanitize_text_field( $input['huggingface_api_key'] ?? '' );
		$output['stable_diffusion_url'] = esc_url_raw( $input['stable_diffusion_url'] ?? '' );
		$output['stable_diffusion_key'] = sanitize_text_field( $input['stable_diffusion_key'] ?? '' );

		return $output;
	}

	/**
	 * Render settings page
	 */
	public function render_settings_page() {
		include AIDG_PLUGIN_DIR . 'admin/settings.php';
	}

	/**
	 * Enqueue frontend assets
	 */
	public function enqueue_frontend_assets() {
		// Check if premium form should be used
		$use_premium = apply_filters( 'aidg_use_premium_form', true );

		if ( $use_premium ) {
			// Register GSAP from CDN
			wp_register_script(
				'gsap',
				'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js',
				array(),
				'3.12.2',
				false
			);

			// Register GSAP ScrollToPlugin
			wp_register_script(
				'gsap-scrollto',
				'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js',
				array( 'gsap' ),
				'3.12.2',
				false
			);

			// Premium form assets
			wp_register_style(
				'aidg-premium-style',
				AIDG_PLUGIN_URL . 'assets/css/premium.css',
				array(),
				AIDG_PLUGIN_VERSION
			);

			wp_register_script(
				'aidg-premium-script',
				AIDG_PLUGIN_URL . 'assets/js/premium.js',
				array( 'jquery', 'gsap', 'gsap-scrollto' ),
				AIDG_PLUGIN_VERSION,
				true
			);

			wp_localize_script( 'aidg-premium-script', 'aidgAjax', array(
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'aidg_nonce' ),
				'messages' => array(
					'processing'  => __( 'Generating dress design...', 'ai-dress-generator' ),
					'error'       => __( 'An error occurred. Please try again.', 'ai-dress-generator' ),
					'success'     => __( 'Design generated successfully!', 'ai-dress-generator' ),
				),
			) );
		} else {
			// Legacy form assets
			wp_register_style(
				'aidg-frontend-style',
				AIDG_PLUGIN_URL . 'assets/css/frontend.css',
				array(),
				AIDG_PLUGIN_VERSION
			);

			wp_register_script(
				'aidg-frontend-script',
				AIDG_PLUGIN_URL . 'assets/js/frontend.js',
				array( 'jquery' ),
				AIDG_PLUGIN_VERSION,
				true
			);

			wp_localize_script( 'aidg-frontend-script', 'aidgAjax', array(
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'aidg_nonce' ),
				'messages' => array(
					'processing'  => __( 'Generating dress design...', 'ai-dress-generator' ),
					'error'       => __( 'An error occurred. Please try again.', 'ai-dress-generator' ),
					'success'     => __( 'Design generated successfully!', 'ai-dress-generator' ),
				),
			) );
		}
	}

	/**
	 * Enqueue admin assets
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( 'toplevel_page_ai-dress-generator' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'aidg-admin-style',
			AIDG_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			AIDG_PLUGIN_VERSION
		);
	}

	/**
	 * Render generator form shortcode
	 */
	public function render_generator_form() {
		$use_premium = apply_filters( 'aidg_use_premium_form', true );

		if ( $use_premium ) {
			wp_enqueue_style( 'aidg-premium-style' );
			wp_enqueue_script( 'aidg-premium-script' );
			$form_file = AIDG_PLUGIN_DIR . 'frontend/form-premium.php';
		} else {
			wp_enqueue_style( 'aidg-frontend-style' );
			wp_enqueue_script( 'aidg-frontend-script' );
			$form_file = AIDG_PLUGIN_DIR . 'frontend/form.php';
		}

		ob_start();
		if ( file_exists( $form_file ) ) {
			include $form_file;
		}
		return ob_get_clean();
	}
}
