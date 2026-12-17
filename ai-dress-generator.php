<?php
/**
 * Plugin Name: AI Dress Generator
 * Plugin URI: https://example.com/ai-dress-generator
 * Description: Generate custom dress designs using AI with Gemini and image generation APIs
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ai-dress-generator
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'AIDG_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AIDG_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AIDG_PLUGIN_VERSION', '1.0.0' );

// Load required files
require_once AIDG_PLUGIN_DIR . 'includes/class-ai-dress-generator.php';
require_once AIDG_PLUGIN_DIR . 'includes/api/class-gemini-api.php';
require_once AIDG_PLUGIN_DIR . 'includes/api/class-image-generator.php';
require_once AIDG_PLUGIN_DIR . 'includes/api/class-replicate-api.php';
require_once AIDG_PLUGIN_DIR . 'includes/ajax-handlers.php';
require_once AIDG_PLUGIN_DIR . 'includes/class-quote-handler.php';

/**
 * Initialize the plugin
 */
function aidg_init() {
	AI_Dress_Generator::get_instance();
}
add_action( 'plugins_loaded', 'aidg_init' );

/**
 * Activation hook
 */
function aidg_activate() {
	// Create plugin options if they don't exist
	if ( ! get_option( 'aidg_settings' ) ) {
		add_option( 'aidg_settings', array(
			'gemini_api_key'        => '',
			'image_api_type'        => 'replicate',
			'replicate_api_key'     => '',
			'replicate_model'       => 'stable-diffusion-3.5-large',
			'huggingface_api_key'   => '',
			'stable_diffusion_url'  => '',
			'stable_diffusion_key'  => '',
		) );
	}
}
register_activation_hook( __FILE__, 'aidg_activate' );

/**
 * Deactivation hook
 */
function aidg_deactivate() {
	// Cleanup if needed
}
register_deactivation_hook( __FILE__, 'aidg_deactivate' );
