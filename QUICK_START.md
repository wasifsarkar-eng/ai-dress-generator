# Quick Start Guide

## 5-Minute Setup

### Step 1: Activate Plugin
1. Go to WordPress Admin → **Plugins**
2. Find "AI Dress Generator"
3. Click **Activate**

### Step 2: Get Gemini API Key (Free)
1. Visit https://ai.google.dev
2. Click **"Get API Key"**
3. Sign in with Google account
4. Create an API key
5. Copy the key

### Step 3: Get Image Generation API Key
Choose **ONE** of the following:

#### Option A: Hugging Face (Easiest)
1. Sign up at https://huggingface.co
2. Go to https://huggingface.co/settings/tokens
3. Create new token (select "Read" access)
4. Copy the token

#### Option B: Stable Diffusion (Self-Hosted)
1. If you have Stable Diffusion running locally:
   - Default URL: `http://localhost:7860/api/`
   - No API key needed

### Step 4: Configure Plugin
1. Go to WordPress Admin
2. Click **"AI Dress Generator"** in left menu
3. Paste **Gemini API Key**
4. Select your image API:
   - **Hugging Face** → Paste token
   - **Stable Diffusion** → Enter URL and API key
5. Click **Save Changes**

### Step 5: Add Form to Page
1. Create or edit a page/post
2. Add shortcode:
   ```
   [ai_dress_generator]
   ```
3. Publish

## Done! 🎉

Your AI Dress Generator is ready to use!

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| "API key not configured" | Check plugin settings - paste all required keys |
| Form not showing | Verify shortcode is correctly placed: `[ai_dress_generator]` |
| Image generation fails | Check API key validity, try regenerating |
| Slow image generation | Hugging Face free tier may queue requests - wait and retry |

## Need Help?

- **Gemini API Issues:** Check https://ai.google.dev/docs
- **Hugging Face Issues:** See https://huggingface.co/docs
- **Stable Diffusion Issues:** Check https://github.com/AUTOMATIC1111/stable-diffusion-webui

---

## What Happens When User Generates

1. **Form Submitted** → User fills out style preferences
2. **Send to Gemini** → Plugin sends inputs to Google's Gemini API
3. **Gemini Refines** → AI creates detailed fashion description
4. **Generate Image** → Refined prompt sent to image API
5. **Display Result** → Generated image shown with options to:
   - Download image
   - Generate variations
   - Create new design

---

## Security Notes

✅ All inputs are sanitized
✅ AJAX requests use nonce verification
✅ Images stored in WordPress media library
✅ No direct API credentials exposed to frontend
✅ HTTPS recommended for production

---

## Tips for Best Results

1. **Be Specific** → More detailed descriptions = better results
2. **Use Style Names** → "Bohemian," "Elegant," "Trendy" get better results than vague descriptions
3. **Mention Details** → "lace trim," "asymmetrical," "high slit" help AI understand your vision
4. **Upload Inspirations** → Use image descriptions to convey style from reference images
5. **Generate Variations** → Try the same design multiple times for different interpretations

---

## API Costs

| API | Cost |
|-----|------|
| Google Gemini | Free (60 requests/min) |
| Hugging Face | Free tier + optional paid |
| Stable Diffusion | Free (self-hosted) or paid (cloud) |

**Total Cost for Testing:** $0 ✨

---

**Ready?** Go to your plugin settings and paste those API keys!
