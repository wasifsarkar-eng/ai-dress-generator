# AI Dress Generator - API Reference

## Overview

The plugin provides two main API classes for developers who want to extend or customize the functionality.

---

## AIDG_Gemini_API Class

Handles communication with Google's Gemini API for prompt refinement.

### Initialization
```php
$gemini = new AIDG_Gemini_API();
```

**Note:** The class uses `gemini-2.5-flash` by default. To use a different model, modify the `$api_endpoint` property in the class or extend the class:

```php
class Custom_Gemini_API extends AIDG_Gemini_API {
    public function __construct() {
        parent::__construct();
        // Change to gemini-2.5-pro for higher reasoning capability
        $this->api_endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-pro:generateContent';
    }
}
```

**Available Models:**
- `gemini-2.5-flash` - Default (best price-performance)
- `gemini-2.5-pro` - Advanced reasoning and problem-solving
- `gemini-3-flash-preview` - Latest preview model

### Methods

#### generate_prompt( $user_inputs )
Transforms raw user inputs into a detailed fashion prompt.

**Parameters:**
```php
$user_inputs = array(
    'style'             => 'formal',           // string: Style preference
    'color'             => 'Deep Blue',        // string: Primary color
    'fabric'            => 'silk',             // string: Fabric type
    'occasion'          => 'wedding',          // string: Occasion
    'details'           => 'lace trim, beads', // string: Special details
    'body_type'         => 'curvy',            // string: Body type
    'image_description' => 'long flowing...'   // string: Inspiration description
);
```

**Returns:**
```php
// Success:
string "A sophisticated formal gown featuring..."

// Error:
WP_Error with message
```

**Example:**
```php
$gemini = new AIDG_Gemini_API();

$inputs = array(
    'style'    => 'bohemian',
    'color'    => 'Rose Gold',
    'fabric'   => 'silk',
    'occasion' => 'vacation'
);

$prompt = $gemini->generate_prompt($inputs);

if ( is_wp_error($prompt) ) {
    echo 'Error: ' . $prompt->get_error_message();
} else {
    echo $prompt; // Detailed fashion description
}
```

#### is_configured()
Check if Gemini API is properly configured.

**Returns:** `bool`

**Example:**
```php
if ( $gemini->is_configured() ) {
    // API is ready to use
}
```

---

## AIDG_Image_Generator Class

Handles image generation using Hugging Face or Stable Diffusion APIs.

### Initialization
```php
$image_gen = new AIDG_Image_Generator();
```

### Methods

#### generate( $prompt )
Generates an image from a detailed fashion prompt.

**Parameters:**
- `$prompt` (string) - Detailed fashion description from Gemini

**Returns:**
```php
// Success:
array(
    'success'       => true,
    'attachment_id' => 123,
    'url'           => 'https://example.com/wp-content/uploads/...',
    'source'        => 'huggingface' // or 'stable_diffusion'
)

// Error:
WP_Error with message

// Still Processing (Hugging Face):
array(
    'status'        => 'processing',
    'estimated_time' => 30
)
```

**Example:**
```php
$image_gen = new AIDG_Image_Generator();

$prompt = "A sophisticated formal gown with lace details...";

$result = $image_gen->generate($prompt);

if ( is_wp_error($result) ) {
    echo 'Error: ' . $result->get_error_message();
} elseif ( isset($result['status']) && $result['status'] === 'processing' ) {
    echo 'Still generating. Try again in ' . $result['estimated_time'] . ' seconds.';
} else {
    echo '<img src="' . esc_url($result['url']) . '">';
}
```

#### is_configured()
Check if image API is properly configured.

**Returns:** `bool`

**Example:**
```php
if ( ! $image_gen->is_configured() ) {
    die('Image API not configured');
}
```

---

## AJAX Handlers

### aidg_generate_image

Handles the complete generation workflow (Gemini → Image Generation).

**Action:** `wp_ajax_aidg_generate_image` / `wp_ajax_nopriv_aidg_generate_image`

**Parameters:**
```javascript
{
    action: 'aidg_generate_image',
    nonce: 'nonce_string',
    style: 'formal',
    color: 'blue',
    fabric: 'silk',
    occasion: 'wedding',
    details: 'lace trim',
    body_type: 'curvy',
    image_description: 'optional inspiration'
}
```

**Response (Success):**
```javascript
{
    success: true,
    data: {
        message: 'Design generated successfully!',
        image_url: 'https://...',
        attachment_id: 123,
        refined_prompt: 'Full prompt from Gemini...'
    }
}
```

**Response (Error):**
```javascript
{
    success: false,
    data: {
        message: 'Error description'
    }
}
```

**JavaScript Example:**
```javascript
jQuery.ajax({
    url: aidgAjax.ajaxurl,
    type: 'POST',
    data: {
        action: 'aidg_generate_image',
        nonce: aidgAjax.nonce,
        style: 'formal',
        color: 'blue'
    },
    success: function(response) {
        if (response.success) {
            console.log('Generated:', response.data.image_url);
        }
    }
});
```

### aidg_regenerate_image

Generates a new variation using the same prompt.

**Action:** `wp_ajax_aidg_regenerate_image` / `wp_ajax_nopriv_aidg_regenerate_image`

**Parameters:**
```javascript
{
    action: 'aidg_regenerate_image',
    nonce: 'nonce_string',
    prompt: 'Full prompt from previous generation'
}
```

**Response:** Same as `aidg_generate_image`

### aidg_download_image

Returns the download URL for an image.

**Action:** `wp_ajax_aidg_download_image` / `wp_ajax_nopriv_aidg_download_image`

**Parameters:**
```javascript
{
    action: 'aidg_download_image',
    nonce: 'nonce_string',
    attachment_id: 123
}
```

**Response (Success):**
```javascript
{
    success: true,
    data: {
        download_url: 'https://...',
        filename: 'ai-dress-[uuid].png'
    }
}
```

---

## Hooks & Filters

### Actions

**aidg_before_gemini_request**
Fires before sending request to Gemini API.

```php
do_action('aidg_before_gemini_request', $user_inputs);
```

**aidg_after_gemini_request**
Fires after Gemini generates prompt.

```php
do_action('aidg_after_gemini_request', $refined_prompt, $user_inputs);
```

**aidg_before_image_generation**
Fires before generating image.

```php
do_action('aidg_before_image_generation', $prompt);
```

**aidg_after_image_generation**
Fires after image is generated.

```php
do_action('aidg_after_image_generation', $result);
```

### Filters

**aidg_gemini_system_prompt**
Modify the system prompt sent to Gemini.

```php
apply_filters('aidg_gemini_system_prompt', $system_prompt, $user_inputs);
```

**aidg_negative_prompt**
Customize the negative prompt for image generation.

```php
apply_filters('aidg_negative_prompt', $negative_prompt);
```

**aidg_image_attachment_args**
Customize attachment metadata.

```php
apply_filters('aidg_image_attachment_args', $attachment_args, $attachment_id);
```

---

## Plugin Options

Settings are stored in `wp_options` table as `aidg_settings`:

```php
$settings = get_option('aidg_settings');

// Structure:
array(
    'gemini_api_key'       => 'AIza...',
    'image_api_type'       => 'huggingface',
    'huggingface_api_key'  => 'hf_...',
    'stable_diffusion_url' => 'https://...',
    'stable_diffusion_key' => 'sk-...'
)
```

**Access in Code:**
```php
$settings = get_option('aidg_settings', array());
$gemini_key = $settings['gemini_api_key'] ?? '';
```

---

## Error Codes

| Code | Meaning | Solution |
|------|---------|----------|
| `missing_api_key` | API key not configured | Add API key in settings |
| `api_error` | API request failed | Check API status, key validity |
| `invalid_response` | Unexpected response format | Check API documentation |
| `file_write_error` | Can't save image file | Check upload directory permissions |
| `security_verification_failed` | Nonce verification failed | Check nonce generation |
| `missing_config` | Configuration incomplete | Complete setup in admin |

---

## Development Tips

### Testing Gemini Integration
```php
// Test prompt generation
$gemini = new AIDG_Gemini_API();
$test_inputs = array(
    'style'   => 'casual',
    'color'   => 'Blue',
    'fabric'  => 'cotton'
);

$prompt = $gemini->generate_prompt($test_inputs);
echo $prompt;
```

### Testing Image Generation
```php
// Test image generation
$image_gen = new AIDG_Image_Generator();
$test_prompt = "A blue casual cotton summer dress...";

$result = $image_gen->generate($test_prompt);
if (!is_wp_error($result)) {
    echo $result['url'];
}
```

### Debugging
Enable WordPress debug mode in `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Check debug log at `wp-content/debug.log`

---

## Performance Considerations

### Caching Prompts
```php
// Cache generated prompts to avoid re-generation
$cache_key = 'aidg_prompt_' . md5(json_encode($inputs));
$prompt = wp_cache_get($cache_key);

if (!$prompt) {
    $gemini = new AIDG_Gemini_API();
    $prompt = $gemini->generate_prompt($inputs);
    wp_cache_set($cache_key, $prompt, '', HOUR_IN_SECONDS);
}
```

### Async Image Generation
For production, consider making image generation async:

```php
// Pseudo-code for async job queue
wp_schedule_single_event(time() + 5, 'aidg_async_image_gen', array($prompt));
```

---

## Extending the Plugin

### Custom Image Generator

Create a child plugin:

```php
// custom-image-gen.php
class Custom_Image_Generator extends AIDG_Image_Generator {
    public function generate($prompt) {
        // Your custom implementation
    }
}
```

### Custom Validation

Add custom validation hooks:

```php
add_filter('aidg_gemini_system_prompt', function($prompt, $inputs) {
    // Validate and modify inputs
    return $prompt;
}, 10, 2);
```

---

## Support & Debugging

For API-specific issues:
- Gemini: https://ai.google.dev/docs
- Hugging Face: https://huggingface.co/docs
- Stable Diffusion: https://github.com/AUTOMATIC1111/stable-diffusion-webui/wiki

Check WordPress debug log for detailed error messages.
