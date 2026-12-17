# Deployment & Configuration Guide

## Local Development Setup

### Prerequisites
- WordPress 5.0+
- PHP 7.4+
- cURL enabled
- wp-content/uploads directory with write permissions

### Installation Steps

1. **Clone/Download Plugin**
   ```bash
   cd wp-content/plugins
   # Copy ai-dress-generator folder
   ```

2. **Activate Plugin**
   - WordPress Admin → Plugins → Activate "AI Dress Generator"

3. **Configure APIs**
   - Go to AI Dress Generator settings
   - Add API keys (see sections below)

---

## Google Gemini API Configuration

### Getting API Key

#### Method 1: Google AI Studio (Easiest)
1. Visit https://ai.google.dev
2. Click **"Get API Key"**
3. Create new project or use existing
4. Create API key
5. Copy the key (format: `AIza...`)

#### Method 2: Google Cloud Console
1. Visit https://console.cloud.google.com
2. Create new project
3. Enable "Generative Language API"
4. Create API key under Credentials
5. Restrict API key to Generative Language API only

### Configuration
```
Admin → AI Dress Generator → Google Gemini API Key
Paste: AIza[...your key...]
Save
```

### Model Information
**Current Model:** `gemini-2.5-flash`
- ✅ Best price-performance (stable production model)
- ✅ Excellent for text generation and reasoning
- ✅ Fast response times
- ✅ Superior cost efficiency
- ✅ Replaced deprecated gemini-1.5-flash (April 2026)

**Optional:** For advanced reasoning, developers can extend the plugin to use `gemini-2.5-pro`. See [API_REFERENCE.md](API_REFERENCE.md) for examples.

### Rate Limits (Free Tier)
- 15 requests per minute
- 500,000 requests per month
- Sufficient for testing and small-scale use
- Upgrade for higher limits

### Troubleshooting
| Issue | Solution |
|-------|----------|
| Invalid API key | Verify key format starts with `AIza` |
| 403 Forbidden | Check API hasn't been restricted |
| Model not found error | Ensure plugin is up to date with latest model |
| Rate limit exceeded | Wait before generating more or upgrade plan |
| Quota exceeded | Check Google Cloud Console limits

---

## Hugging Face Configuration (Recommended)

### Getting API Token

1. **Create Account**
   - Visit https://huggingface.co
   - Sign up with email or social account
   - Verify email

2. **Generate Token**
   - Go to https://huggingface.co/settings/tokens
   - Click **"New token"**
   - Name: "AI Dress Generator"
   - Type: **Read** access
   - Create token
   - Copy token (format: `hf_...`)

3. **Accept Model License** (one-time)
   - Visit https://huggingface.co/stabilityai/stable-diffusion-2-1
   - Accept the license agreement
   - This unlocks access to the model

### Configuration
```
Admin → AI Dress Generator
Image Generation API: Select "Hugging Face"
Hugging Face API Key: hf_[...your token...]
Save
```

### Free Tier Limits
- 10 API calls per minute
- 3-4 concurrent requests
- Running requests auto-queued
- Free credits renew monthly

### Upgrade Options
| Plan | Cost | Benefit |
|------|------|---------|
| Free | $0 | Good for testing |
| Starter | $5/month | Priority queue |
| Premium | $15+/month | Faster generation |

---

## Stable Diffusion Configuration

### Option 1: Self-Hosted (Recommended for Control)

#### Windows Installation
```bash
# Clone repository
git clone https://github.com/AUTOMATIC1111/stable-diffusion-webui.git
cd stable-diffusion-webui

# Run installer
webui-user.bat
```

#### Linux Installation
```bash
git clone https://github.com/AUTOMATIC1111/stable-diffusion-webui.git
cd stable-diffusion-webui
./webui.sh
```

#### macOS Installation
```bash
git clone https://github.com/AUTOMATIC1111/stable-diffusion-webui.git
cd stable-diffusion-webui
./webui.sh
```

#### Configuration
```
Admin → AI Dress Generator
Image Generation API: Select "Stable Diffusion"
API URL: http://localhost:7860/api
API Key: (leave empty if self-hosted)
Save
```

**Verify Setup:**
- Visit http://localhost:7860 (UI should load)
- Plugin should connect automatically

### Option 2: Cloud-Hosted (Stability AI)

#### Getting API Key

1. **Sign Up**
   - Visit https://stability.ai
   - Create account
   - Add payment method (even for free tier)

2. **Get API Key**
   - Go to Account → API Keys
   - Create new API key
   - Copy key (format: `sk-...`)

3. **Get Endpoint**
   - API endpoint: `https://api.stability.ai/v1/generate`
   - Or check your dashboard for correct endpoint

#### Configuration
```
Admin → AI Dress Generator
Image Generation API: Select "Stable Diffusion"
API URL: https://api.stability.ai/v1/generate
API Key: sk_[...your key...]
Save
```

### Costs
| Provider | Free Tier | Paid Starting |
|----------|-----------|---------------|
| Self-Hosted | $0 | $0 (hardware only) |
| Stability AI | Free credits | $10/month |
| RunwayML | 10 free credits | $0.004 per image |

---

## Production Deployment

### Server Requirements
- WordPress 5.0 or higher
- PHP 7.4 or higher
- HTTPS enabled (required for most APIs)
- cURL with SSL/TLS support
- Minimum 5GB free disk space (for image uploads)

### Security Checklist

✅ **API Key Security**
```php
// Store in wp-config.php instead of database
define('AIDG_GEMINI_KEY', 'your-key-here');
define('AIDG_HF_KEY', 'your-key-here');
```

✅ **File Permissions**
```bash
# Set proper permissions
chmod 755 wp-content/uploads
chmod 755 wp-content/plugins/ai-dress-generator
```

✅ **SSL/TLS**
- Enable HTTPS (required by APIs)
- Update WordPress home/siteurl to HTTPS

✅ **Input Validation**
- All inputs are sanitized by default
- No additional action needed

✅ **Rate Limiting**
- Consider CloudFlare or similar for DDoS protection
- Set upload size limits in wp-config.php:
```php
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');
```

### Performance Optimization

**Caching**
```php
// Enable object caching
define('WP_CACHE', true);
```

**Image Optimization**
```php
// In wp-config.php
define('AIDG_IMAGE_QUALITY', 85); // Reduce file size
```

**API Response Caching** (Custom)
```php
// Prevent duplicate Gemini calls for identical inputs
add_action('aidg_before_gemini_request', function($inputs) {
    $cache_key = 'aidg_' . md5(json_encode($inputs));
    $cached = wp_cache_get($cache_key);
    if ($cached) {
        return $cached; // Use cached prompt
    }
});
```

### Monitoring

**Error Logging**
```php
// wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

**Monitor These Metrics**
- API response times
- Image generation success rate
- Storage usage (wp-content/uploads)
- Error logs (wp-content/debug.log)

---

## Multi-Site Configuration

### SubDomain Setup
Each site can have different API keys:

```php
// Use get_blog_option to store per-site settings
$blog_settings = get_blog_option(2, 'aidg_settings');
```

### SubDirectory Setup
Same approach - each site gets its own options.

### Network-Wide Settings
```php
// Store at network level
$network_settings = get_site_option('aidg_settings_network');
```

---

## Troubleshooting Checklist

### Plugin Won't Activate
- [ ] PHP version 7.4+ installed
- [ ] WordPress 5.0+ running
- [ ] No fatal PHP errors
- [ ] Check debug.log file

### Form Won't Appear
- [ ] Shortcode syntax correct: `[ai_dress_generator]`
- [ ] jQuery loaded (check browser console)
- [ ] No JavaScript errors (F12 → Console)
- [ ] JavaScript file is enqueued

### API Errors
- [ ] API keys correct and valid
- [ ] API key hasn't been revoked
- [ ] HTTPS enabled (not HTTP)
- [ ] Network access to API endpoints allowed
- [ ] Rate limits not exceeded

### Image Won't Generate
- [ ] Both APIs configured (Gemini + Image Gen)
- [ ] wp-content/uploads writable
- [ ] Sufficient disk space
- [ ] Check WordPress error log

### Performance Issues
- [ ] Reduce form submissions
- [ ] Enable object caching
- [ ] Optimize uploaded images
- [ ] Use CDN for media files

---

## Backup & Recovery

### Backup Procedure
```bash
# Backup plugin
tar -czf ai-dress-generator-backup.tar.gz \
  wp-content/plugins/ai-dress-generator

# Backup settings
mysqldump wordpress_db | gzip > db-backup.sql.gz
```

### Recovery
```bash
# Restore from backup
tar -xzf ai-dress-generator-backup.tar.gz
mysql wordpress_db < db-backup.sql
```

---

## Migration Guide

### Moving to New Server

1. **Export Current Setup**
   ```bash
   # Get current settings
   wp option get aidg_settings
   ```

2. **Install on New Server**
   - Follow installation steps above

3. **Restore Settings**
   ```bash
   # Re-enter API keys in new environment
   # (Don't copy between servers directly for security)
   ```

4. **Test Generation**
   - Create test post with shortcode
   - Generate test image
   - Verify downloads work

---

## Version Updates

### Before Updating
1. Backup plugin folder
2. Backup WordPress database
3. Test on staging environment first

### Update Process
1. Go to Plugins → Updates
2. Click "Update" next to AI Dress Generator
3. Wait for completion
4. Test functionality

### Rollback (if needed)
```bash
# Restore from backup
rm -rf wp-content/plugins/ai-dress-generator
tar -xzf ai-dress-generator-backup.tar.gz
```

---

## Support Resources

- **Google Gemini Docs:** https://ai.google.dev/docs
- **Hugging Face API:** https://huggingface.co/docs/hub/security-tokens
- **Stable Diffusion WebUI:** https://github.com/AUTOMATIC1111/stable-diffusion-webui
- **WordPress Codex:** https://developer.wordpress.org/

---

## FAQ

**Q: Can I use multiple image APIs?**
A: Currently, configure one at a time. Select preferred API in settings.

**Q: How long are generated images stored?**
A: Indefinitely, in WordPress media library. Delete manually as needed.

**Q: Can I use the plugin without WordPress?**
A: No, it's WordPress-specific. APIs can be used directly without plugin.

**Q: Is there a usage limit?**
A: Limited by your API quotas/pricing plans.

**Q: Can I customize the prompts?**
A: Yes, via hooks/filters (see API_REFERENCE.md).

**Q: Is data sent to external services?**
A: Only form inputs sent to Gemini; prompts sent to image API. See Privacy Policy.

---

**Version:** 1.0.0  
**Last Updated:** 2024
