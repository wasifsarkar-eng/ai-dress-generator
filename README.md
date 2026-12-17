# AI Dress Generator Plugin

A sophisticated WordPress plugin that generates custom dress designs using AI. It combines Google Gemini for prompt refinement with image generation APIs (Hugging Face or Stable Diffusion).

## Features

✨ **Multi-Step Form Interface**
- Style preferences (casual, formal, bohemian, etc.)
- Color selection with color picker
- Fabric type selection
- Occasion and body type options
- Special details and embellishments
- Inspiration image descriptions

🤖 **AI-Powered Generation**
- Google Gemini API for intelligent prompt refinement
- User inputs → Detailed fashion prompt → Image generation
- Treats uploaded images as inspiration only (no face replication)

🎨 **Image Generation**
- Hugging Face Stable Diffusion 2.1 support
- Stable Diffusion API integration
- Automatic image optimization
- WordPress media library integration

⚙️ **User-Friendly Controls**
- Generate new variations with one click
- Download generated designs
- Create new designs with different parameters
- Responsive design for mobile/desktop

## Installation

### 1. Upload the Plugin
```
wp-content/plugins/ai-dress-generator/
```

### 2. Activate
Go to WordPress Admin → Plugins → Activate "AI Dress Generator"

### 3. Configure API Keys
Navigate to **AI Dress Generator** in the admin menu and add your API keys.

## Setup Guide

### Google Gemini API (Required)

1. Visit [Google AI Studio](https://ai.google.dev)
2. Click "Get API Key" or go to [Google AI Console](https://aistudio.google.com/app/apikey)
3. Create a new API key (free tier available)
4. Copy the key to **Plugin Settings → Gemini API Key**

**Note:** The plugin uses `gemini-1.5-flash` (latest available model). This model is:
- ✅ Always available and supported
- ✅ Fast and reliable
- ✅ Perfect for fashion prompt generation
- ℹ️ Alternative: Use `gemini-1.5-pro` in code for higher quality outputs

**Features:**
- Free API with generous rate limits
- Powers the prompt refinement engine
- Transforms user inputs into detailed fashion descriptions
- Latest Google AI technology

### Hugging Face (Option 1 - Recommended)

1. Sign up at [huggingface.co](https://huggingface.co)
2. Go to [Settings → Tokens](https://huggingface.co/settings/tokens)
3. Create a new token with **read** permissions
4. Copy the token to **Plugin Settings → Hugging Face API Key**
5. Select "Hugging Face" as your Image Generation API

**Features:**
- Free inference API with credits
- Uses Stable Diffusion 2.1 model
- No setup complexity
- Good for testing and production

### Stable Diffusion API (Option 2)

#### Self-Hosted Option
1. Install Stable Diffusion locally or on a server
2. Set up the API endpoint (typically `http://localhost:7860/api/`)
3. Enter the endpoint URL in plugin settings
4. No API key needed if self-hosted

#### Stability AI (Cloud Option)
1. Sign up at [stability.ai](https://stability.ai)
2. Create an API key
3. Use their API endpoint
4. Enter both URL and API key in settings

## Usage

### For End Users

1. **Display the form** by adding this shortcode to any page/post:
   ```
   [ai_dress_generator]
   ```

2. **Fill out the form:**
   - Select style preference
   - Choose color
   - Specify fabric, occasion, body type
   - Add special details (optional)
   - Add inspiration image description (optional)

3. **Generate:** Click "Generate Design"

4. **Review & Download:**
   - View the generated image
   - See the AI-generated prompt
   - Generate variations with different parameters
   - Download the final design

### For Developers

#### API Classes

**AIDG_Gemini_API**
```php
$gemini = new AIDG_Gemini_API();
$prompt = $gemini->generate_prompt($user_inputs);
```

**AIDG_Image_Generator**
```php
$image_gen = new AIDG_Image_Generator();
$result = $image_gen->generate($prompt);
```

#### AJAX Endpoints

**Generate Image**
- Action: `aidg_generate_image`
- Parameters: `style`, `color`, `fabric`, `occasion`, `details`, `body_type`, `image_description`, `nonce`
- Response: Image URL, attachment ID, refined prompt

**Regenerate Image**
- Action: `aidg_regenerate_image`
- Parameters: `prompt`, `nonce`
- Response: New image URL, attachment ID

**Download Image**
- Action: `aidg_download_image`
- Parameters: `attachment_id`, `nonce`
- Response: Download URL

## Plugin Architecture

```
ai-dress-generator/
├── ai-dress-generator.php          # Main plugin file
├── admin/
│   └── settings.php                # Admin settings page
├── frontend/
│   └── form.php                    # Frontend form template
├── includes/
│   ├── class-ai-dress-generator.php # Main plugin class
│   ├── ajax-handlers.php           # AJAX request handlers
│   └── api/
│       ├── class-gemini-api.php    # Gemini API integration
│       └── class-image-generator.php # Image generation APIs
└── assets/
    ├── css/
    │   ├── frontend.css            # Frontend styles
    │   └── admin.css               # Admin panel styles
    └── js/
        └── frontend.js             # Frontend JavaScript
```

## Key Constraints & Design Decisions

### No Face Replication
- The plugin explicitly prevents face replication
- Inspiration images are treated as style references only
- Negative prompts filter out face-related outputs
- User inputs focus on fashion elements, not facial features

### Security
- All user inputs are sanitized using WordPress functions
- AJAX requests use nonce verification
- Database operations use proper escaping
- No direct file access vulnerabilities

### Performance
- Images are stored in WordPress media library
- Asynchronous AJAX requests prevent blocking
- API response caching recommended for production
- Graceful error handling for API failures

## Configuration Options

**Plugin Settings:** `wp-content/plugins/ai-dress-generator/ai-dress-generator.php`

```php
// Settings stored as option 'aidg_settings':
array(
    'gemini_api_key'        => '',  // Google Gemini API key
    'image_api_type'        => '',  // 'huggingface' or 'stable_diffusion'
    'huggingface_api_key'   => '',  // Hugging Face token
    'stable_diffusion_url'  => '',  // Stable Diffusion endpoint
    'stable_diffusion_key'  => '',  // Stable Diffusion API key
)
```

## Troubleshooting

### "API key not configured" Error
- Ensure you've added API keys in **AI Dress Generator** admin menu
- Check that keys have not been revoked or expired
- Verify correct API is selected

### Image Generation Times Out
- Hugging Face: May queue requests if busy (free tier)
- Try regenerating after a few seconds
- Consider upgrading Hugging Face account for priority

### Permission Denied Errors
- Check WordPress file permissions
- Ensure `wp-content/uploads` is writable
- Verify user role has media upload permissions

### Missing Generated Images
- Check WordPress media library
- Verify upload directory path is correct
- Check server disk space

## API Rate Limits & Quotas

**Google Gemini:**
- Free: 60 requests per minute
- Sufficient for most use cases

**Hugging Face:**
- Free: Limited inference time
- Paid: Higher priority and speed

**Stable Diffusion:**
- Depends on your plan
- Self-hosted: Unlimited (hardware dependent)

## Advanced Customization

### Modify Negative Prompt
Edit `includes/api/class-image-generator.php`:
```php
private function get_negative_prompt() {
    return 'your custom negative prompt here';
}
```

### Customize Form Fields
Edit `frontend/form.php`:
- Add/remove style options
- Modify placeholder text
- Change form layout

### Style Customization
Edit `assets/css/frontend.css`:
- Change color scheme
- Adjust form layout
- Modify responsive breakpoints

## Support & Documentation

For issues or questions:
1. Check the troubleshooting section above
2. Review API documentation for your service
3. Check WordPress error logs
4. Verify API keys and configurations

## License

GPL v2 or later

## Version History

### 1.0.0
- Initial release
- Gemini API integration
- Hugging Face support
- Stable Diffusion support
- Multi-step form interface
- Image download functionality

---

**Disclaimer:** This plugin generates AI images for fashion inspiration. Always verify that generated designs comply with your intended use. The plugin does not replicate faces or specific individuals' features.
