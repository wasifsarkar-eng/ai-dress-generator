# Premium UI/UX Implementation Guide

## Overview

The AI Dress Generator plugin now includes a complete premium multi-step wizard experience for designing custom dresses. This guide documents the new components, how they work, and how to customize them.

---

## New Components Created

### 1. **Frontend Template** (`frontend/form-premium.php`)
Complete 5-step multi-step wizard interface with results and quote submission.

**Features:**
- **Step 1: Occasion Selection** - 6 emoji cards (Daily Wear, Office, Party, Wedding, Vacation, Date Night)
- **Step 2: Style Selection** - 6 emoji cards (Casual, Formal, Cocktail, Bohemian, Elegant, Trendy)
- **Step 3: Color Selection** - Color picker + text input + 8 preset colors in circular grid
- **Step 4: Details** - Fabric type, body type, special features, inspiration notes
- **Step 5: Photo Upload** - Drag & drop image upload with preview

**Results Flow:**
- **Design Gallery** - 3-column responsive grid with generated designs
- **Design Selection** - Selected design shown with quote form
- **Quote Form** - Customer contact info (name, email, phone, notes)
- **Success Screen** - Confirmation message with "Start Over" button

---

### 2. **Premium Stylesheet** (`assets/css/premium.css`)
Luxury fashion brand aesthetic with responsive design.

**Design System:**
- **Colors:** Black (#000), White (#FFF), Gold (#D4AF37), Light Gray (#fafafa)
- **Typography:** 300-600 weight, serif hierarchy, uppercase labels
- **Layout:** Grid-based, max-width 1200px, centered design

**Key Sections:**
- Header with gold underline (56px title, 300 weight)
- Progress bar with animated fill (2px line, gold gradient)
- Selection cards with hover scale and dark selection state
- Color selector with dual inputs and preset buttons
- Upload area with drag-active state and image preview
- Results gallery with staggered animations
- Quote form with 2-column desktop layout

**Responsive Breakpoints:**
- Mobile: 320px-767px
- Tablet: 768px-1024px
- Desktop: 1920px+

**Animation System:**
- `fadeInUp` - Entrance animations
- `spin` - Loading state
- `shimmer` - Skeleton loading
- `scaleIn` - Success confirmation
- All transitions: 0.3s cubic-bezier(0.4, 0, 0.2, 1)

---

### 3. **Premium JavaScript** (`assets/js/premium.js`)
Multi-step wizard logic with state management and GSAP animations.

**Class: `AIDGPremium`**

**State Management:**
```javascript
{
  currentStep: 1,
  totalSteps: 5,
  selectedImageUrl: null,
  selectedImageId: null,
  formData: {},
  photoFile: null
}
```

**Key Methods:**

#### Navigation
- `nextStep()` - Validates current step, saves data, moves to next
- `prevStep()` - Moves back one step
- `showStep(stepNum)` - Displays step with fade/slide animation
- `updateProgress()` - Animates progress bar, updates indicators

#### Validation
- `validateStep(step)` - Checks required fields on current step
- Shows red border on invalid fields with 0.2s animation

#### Photo Upload
- `handlePhotoUpload(e)` - Processes uploaded image, shows preview
- `removePhoto()` - Removes photo with reverse animation
- Supports drag & drop with drag-active visual feedback

#### Design Generation
- `generateDesigns()` - Calls `aidg_generate_image` AJAX action 3 times
- Shows loading state with spinner animation
- Displays results gallery with staggered fade-in (0.15s delay)

#### Image Selection
- `bindImageSelection()` - Handles design selection
- Shows quote form after selection
- Animates transition between gallery and form

#### Quote Submission
- `submitQuote(e)` - Submits quote via `aidg_submit_quote` AJAX action
- Validates required fields (name, email, design)
- Shows success screen on completion

#### Utilities
- `hexToColorName(hex)` - Converts hex to color names
- `scrollToStep()` - Smooth scroll to step with GSAP

**GSAP Integration:**
```javascript
// Step transitions
gsap.to(elements, { 
  opacity: 0, 
  y: 30, 
  duration: 0.3 
});

// Progress fill animation
gsap.to(progressFill, { 
  width: progress + '%', 
  duration: 0.6 
});

// Image gallery stagger
gsap.from($card, {
  opacity: 0,
  y: 30,
  duration: 0.5,
  delay: index * 0.15
});
```

**Event Bindings:**
- Next/Prev button clicks
- Radio selection with scale animation
- File upload (click or drag & drop)
- Color picker changes
- Preset color button clicks
- Image selection to show quote form
- Quote form submission

**Dependencies:**
- jQuery (WordPress)
- GSAP 3.12.2 (CDN loaded)
- aidgAjax object (nonce, ajaxurl)

---

### 4. **Quote Handler** (`includes/class-quote-handler.php`)
Optional integration for storing quotes and sending notifications.

**Features:**
- **Custom Post Type** - Stores quotes as `aidg_quote` posts
- **Email Notifications** - Sends to customer and admin
- **Meta Data Storage** - All quote details stored as post meta
- **Formatted Content** - WordPress block-editor compatible format

**Methods:**

#### `register_quote_post_type()`
Registers custom post type visible in admin under "AI Dress Generator" menu.
- Custom capability checks (manage_options)
- Supports title and editor
- Admin only visibility

#### `handle_quote_submission($proceed, $data)`
Filter hook handler for `aidg_submit_quote_data`.
- Stores quote as post
- Sends notification emails
- Returns success or WP_Error

#### `store_quote_as_post($data)`
Creates WordPress post with quote details.
- Post title: "{Customer Name} - {Style}"
- Post content: Formatted block-editor HTML
- Meta fields: All quote data stored as `aidg_{key}`

#### `send_quote_notification_email($data, $post_id)`
Sends two emails:
1. **Customer Email** - Confirmation with design selections
2. **Admin Email** - Full details with admin edit link

---

### 5. **AJAX Handler Enhancement** (`includes/ajax-handlers.php`)
New `aidg_ajax_submit_quote()` function.

**Endpoint:** `wp_ajax_aidg_submit_quote` (both authenticated and non-authenticated)

**Parameters:**
```javascript
{
  action: 'aidg_submit_quote',
  nonce: aidgAjax.nonce,
  design_id: {number},
  design_url: {url},
  name: {string},
  email: {email},
  phone: {string},
  notes: {text},
  occasion: {string},
  style: {string},
  color: {string}
}
```

**Validation:**
- Nonce verification
- Required fields: name, email, design_id
- Email format validation
- Sanitization of all inputs

**Response:**
```javascript
// Success
{
  success: true,
  data: {
    message: 'Your quote request has been submitted!',
    quote_data: {...}
  }
}

// Error
{
  success: false,
  data: {
    message: 'Error message here'
  }
}
```

**Filter Hook:**
`apply_filters('aidg_submit_quote_data', true, $data)`

Allows plugins to intercept and customize quote handling:
```php
add_filter('aidg_submit_quote_data', function($proceed, $data) {
  // Custom handling (CRM integration, etc.)
  return true; // or WP_Error
}, 10, 2);
```

---

### 6. **Main Plugin Integration** (`includes/class-ai-dress-generator.php`)
Updated to support premium form with fallback.

**New Filter Hook:**
`apply_filters('aidg_use_premium_form', true)`

Control which form template is used:
```php
// Use legacy form instead of premium
add_filter('aidg_use_premium_form', '__return_false');
```

**Updated Methods:**

#### `enqueue_frontend_assets()`
Conditionally loads premium or legacy assets:
- Premium: `premium.css`, `premium.js`, GSAP
- Legacy: `frontend.css`, `frontend.js`

Both versions localize the same `aidgAjax` object with nonce and messages.

#### `render_generator_form()`
Checks filter and includes appropriate template:
- Premium: `frontend/form-premium.php`
- Legacy: `frontend/form.php`

---

## Integration Points

### With Existing Backend APIs

**Gemini API Integration:**
```
User Input (Steps 1-4) 
  ↓
AIDG_Gemini_API::generate_prompt($user_inputs)
  ↓
Detailed Fashion Prompt
  ↓
AJAX: aidg_generate_image
```

**Image Generation:**
```
Fashion Prompt
  ↓
Replicate API (or legacy API)
  ↓
AIDG_Replicate_API::generate($prompt)
  ↓
Image URL + Attachment ID
  ↓
jQuery AJAX Response
  ↓
Premium.js::displayResults()
```

**Photo Upload:**
The uploaded photo from Step 5 is stored in `formData.image_description` and can be referenced in the Gemini prompt generation. Update `class-gemini-api.php` to include photo context if needed.

---

## Form Data Flow

```javascript
Step 1: occasion
Step 2: style
Step 3: color
Step 4: fabric, body_type, details, image_description
Step 5: (upload photo, store in photoFile)
        ↓
        3x AJAX to aidg_generate_image
        ↓
        User selects design (selectedImageUrl, selectedImageId)
        ↓
        Quote form: customer_name, customer_email, customer_phone, customer_notes
        ↓
        AJAX to aidg_submit_quote
        ↓
        AIDG_Quote_Handler processes submission
```

---

## Customization Guide

### Change Form Fields

Edit `frontend/form-premium.php`:

**Add new field in Step 2:**
```html
<label class="aidg-selection-card">
  <input type="radio" name="neckline" value="v-neck" required>
  <span class="aidg-card-emoji">👔</span>
  <span class="aidg-card-label">V-Neck</span>
</label>
```

Update `premium.js` to save the field:
```javascript
// In saveStepData()
// Automatically captured by [name] selector
```

Update Gemini prompt in `class-gemini-api.php`:
```php
'neckline' => $user_inputs['neckline'] ?? '',
```

### Change Colors & Styling

Edit `assets/css/premium.css`:

**Color palette variables:**
```css
--color-primary: #000;        /* Black */
--color-accent: #D4AF37;      /* Gold */
--color-light: #fafafa;       /* Light gray */
```

**Update animation speeds:**
```css
/* Default: 0.3s */
transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
```

### Custom Quote Processing

Create plugin in `wp-content/plugins/aidg-custom-quotes/`:

```php
<?php
// Custom quote handler - integration with CRM, etc.

add_filter('aidg_submit_quote_data', function($proceed, $data) {
  // Custom logic here
  if ($proceed) {
    // Send to Salesforce, Pipedrive, etc.
    send_to_crm($data);
  }
  return $proceed;
}, 10, 2);
```

### Disable Premium Form

In theme's `functions.php`:
```php
add_filter('aidg_use_premium_form', '__return_false');
```

This reverts to the original form template.

---

## Email Customization

The AIDG_Quote_Handler sends two emails. To customize:

1. **Override the handler class:**
```php
// In custom plugin
class My_Quote_Handler extends AIDG_Quote_Handler {
  private function get_customer_email_template($data) {
    // Custom template here
    return $html;
  }
}
```

2. **Or use WordPress hooks:**
```php
add_filter('wp_mail_content_type', function() {
  return 'text/html';
});

add_filter('aidg_submit_quote_data', function($proceed, $data) {
  // Custom email sending
  wp_mail(...);
  return $proceed;
}, 10, 2);
```

---

## Database Schema

### Quote Post Type
- **Post Type:** `aidg_quote`
- **Title:** "{Customer Name} - {Style}"
- **Content:** Formatted block-editor HTML
- **Status:** publish
- **Author:** Current user (admin)

### Post Meta Fields
- `aidg_customer_name`
- `aidg_customer_email`
- `aidg_customer_phone`
- `aidg_customer_notes`
- `aidg_design_id` (attachment ID)
- `aidg_design_url`
- `aidg_occasion`
- `aidg_style`
- `aidg_color`
- `aidg_submitted_at` (MySQL timestamp)
- `aidg_ip_address`

**Query quotes:**
```php
$quotes = get_posts(array(
  'post_type' => 'aidg_quote',
  'posts_per_page' => -1,
));

foreach ($quotes as $quote) {
  $data = array(
    'name' => get_post_meta($quote->ID, 'aidg_customer_name', true),
    'email' => get_post_meta($quote->ID, 'aidg_customer_email', true),
    // etc.
  );
}
```

---

## Performance Considerations

### Image Generation
- Calls `aidg_generate_image` 3 times for design variations
- Each request may take 20-60 seconds depending on API
- Consider showing animation during processing
- Cache results if API allows

### GSAP Animations
- Loads GSAP from CDN (3.12.2)
- ~50KB minified
- Alternative: Load from local assets if offline
- Animations use GPU acceleration (transform, opacity)

### File Upload
- Currently supports drag & drop
- Max 10MB (configurable in js)
- Image validation by MIME type
- Stored as base64 in formData (not uploaded to server)

---

## Troubleshooting

### Premium Form Not Showing
1. Check `apply_filters('aidg_use_premium_form', true)`
2. Verify `frontend/form-premium.php` exists
3. Check browser console for AJAX errors
4. Verify CSS/JS enqueued in source

### GSAP Not Animating
1. Check CDN load: Inspect Network tab
2. Verify `window.gsap` exists: `console.log(gsap)`
3. Check for JS errors in console
4. Fallback: Animations fail gracefully without GSAP

### Quote Submission Failing
1. Check nonce verification: Browser console logs
2. Verify `aidg_submit_quote` action registered
3. Check email configuration: `wp_mail()` function
4. Review server error logs for SMTP issues

### Images Not Generating
1. Check Gemini API key configured
2. Verify Replicate API token and model
3. Check Replicate API response in console
4. Review WordPress debug.log for API errors

---

## Advanced: Multi-Language Support

To support translations:

1. Update `frontend/form-premium.php`:
```html
<button><?php _e('Next', 'ai-dress-generator'); ?></button>
```

2. Generate `.pot` file:
```bash
wp i18n make-pot . languages/ai-dress-generator.pot
```

3. Create translations:
```
languages/ai-dress-generator-es_ES.po
languages/ai-dress-generator-fr_FR.po
```

4. Load in plugin:
```php
load_plugin_textdomain(
  'ai-dress-generator',
  false,
  dirname(plugin_basename(__FILE__)) . '/languages'
);
```

---

## File Structure Summary

```
ai-dress-generator/
├── frontend/
│   ├── form.php                 (legacy)
│   └── form-premium.php         (NEW - multi-step wizard)
├── assets/
│   ├── css/
│   │   ├── frontend.css         (legacy)
│   │   └── premium.css          (NEW - luxury styling)
│   └── js/
│       ├── frontend.js          (legacy)
│       └── premium.js           (NEW - wizard logic + GSAP)
├── includes/
│   ├── class-ai-dress-generator.php  (UPDATED - enqueue premium assets)
│   ├── class-quote-handler.php       (NEW - quote storage & emails)
│   ├── ajax-handlers.php             (UPDATED - quote submission)
│   └── api/
│       ├── class-gemini-api.php
│       ├── class-replicate-api.php
│       └── class-image-generator.php
└── ai-dress-generator.php       (UPDATED - require quote handler)
```

---

## API Reference

### Frontend JavaScript API

```javascript
// Initialize manually (auto-initializes on document ready)
AIDGPremium.init();

// Navigate programmatically
AIDGPremium.nextStep();
AIDGPremium.prevStep();

// Get current state
AIDGPremium.currentStep       // 1-5
AIDGPremium.selectedImageUrl  // Design image URL
AIDGPremium.formData          // { occasion, style, color, ... }

// Trigger generation manually
AIDGPremium.generateDesigns();

// Show error
AIDGPremium.showError('Custom error message');

// Reset form
AIDGPremium.resetAll();
```

### Backend Hooks

```php
// Customize form usage
add_filter('aidg_use_premium_form', function() {
  return true; // or false for legacy
});

// Intercept quote submission
add_filter('aidg_submit_quote_data', function($proceed, $data) {
  // $data keys: customer_name, email, phone, notes, design_id, 
  //            design_url, occasion, style, color, submitted_at, ip_address
  
  // Return true to proceed with default handling
  // Return WP_Error to fail with message
  return $proceed;
}, 10, 2);
```

---

## Support & Maintenance

### Regular Checks
- Monitor GSAP CDN availability
- Keep Replicate API model updated
- Check email deliverability
- Review quote backlog in admin

### Updates
- Update GSAP version: Modify CDN URL in premium.js
- Update color scheme: Edit premium.css color variables
- Update form fields: Edit form-premium.php and update premium.js
- Update email templates: Edit class-quote-handler.php methods

---

## Version History

- **v1.0.0** - Initial premium UI/UX release
  - 5-step multi-step wizard
  - GSAP animations
  - Quote submission system
  - Email notifications
  - Luxury design aesthetic

---

End of Guide
