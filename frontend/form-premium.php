<?php
/**
 * Premium AI Dress Generator - Multi-Step Wizard Experience
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="aidg-premium-wrapper" id="aidgPremiumExperience">
	<div class="aidg-premium-header">
		<div class="aidg-premium-container aidg-hero-grid">
			<div class="aidg-hero-copy">
				<span class="aidg-kicker"><?php esc_html_e( 'Luxury AI Atelier', 'ai-dress-generator' ); ?></span>
				<h1 class="aidg-premium-title"><?php esc_html_e( 'Design Your Dress', 'ai-dress-generator' ); ?></h1>
				<p class="aidg-premium-subtitle"><?php esc_html_e( 'Move through a guided couture consultation, preview curated AI concepts, and request a bespoke quotation without leaving the page.', 'ai-dress-generator' ); ?></p>
				<div class="aidg-hero-notes">
					<div class="aidg-hero-note">
						<strong><?php esc_html_e( 'Multiple concepts', 'ai-dress-generator' ); ?></strong>
						<span><?php esc_html_e( 'Generate several design directions in one session.', 'ai-dress-generator' ); ?></span>
					</div>
					<div class="aidg-hero-note">
						<strong><?php esc_html_e( 'Guided selections', 'ai-dress-generator' ); ?></strong>
						<span><?php esc_html_e( 'Curated cards keep the process visual and elegant.', 'ai-dress-generator' ); ?></span>
					</div>
					<div class="aidg-hero-note">
						<strong><?php esc_html_e( 'Quote-ready handoff', 'ai-dress-generator' ); ?></strong>
						<span><?php esc_html_e( 'Your chosen concept and details flow directly into the request form.', 'ai-dress-generator' ); ?></span>
					</div>
				</div>
			</div>

			<div class="aidg-hero-panel">
				<div class="aidg-hero-lookbook">
					<div class="aidg-lookbook-card aidg-lookbook-card-main">
						<span><?php esc_html_e( 'Editorial silhouettes', 'ai-dress-generator' ); ?></span>
					</div>
					<div class="aidg-lookbook-card aidg-lookbook-card-accent">
						<span><?php esc_html_e( 'Neutral palette', 'ai-dress-generator' ); ?></span>
					</div>
					<div class="aidg-lookbook-card aidg-lookbook-card-line">
						<span><?php esc_html_e( 'Precision tailoring', 'ai-dress-generator' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="aidg-premium-container">
		<div class="aidg-wizard-shell">
			<div class="aidg-wizard-sidebar">
				<div class="aidg-progress-wrapper">
					<div class="aidg-progress-meta">
						<span class="aidg-progress-kicker"><?php esc_html_e( 'Couture Flow', 'ai-dress-generator' ); ?></span>
						<span class="aidg-progress-count"><span id="aidgCurrentStepLabel">1</span>/5</span>
					</div>
					<div class="aidg-progress-bar">
						<div class="aidg-progress-fill" id="aidgProgressFill" style="width: 20%;"></div>
					</div>
					<div class="aidg-progress-steps">
						<div class="aidg-progress-step active" data-step="1">
							<span class="aidg-step-number">1</span>
							<span class="aidg-step-label"><?php esc_html_e( 'Occasion', 'ai-dress-generator' ); ?></span>
						</div>
						<div class="aidg-progress-step" data-step="2">
							<span class="aidg-step-number">2</span>
							<span class="aidg-step-label"><?php esc_html_e( 'Dress Style', 'ai-dress-generator' ); ?></span>
						</div>
						<div class="aidg-progress-step" data-step="3">
							<span class="aidg-step-number">3</span>
							<span class="aidg-step-label"><?php esc_html_e( 'Color', 'ai-dress-generator' ); ?></span>
						</div>
						<div class="aidg-progress-step" data-step="4">
							<span class="aidg-step-number">4</span>
							<span class="aidg-step-label"><?php esc_html_e( 'Fabric & Vibe', 'ai-dress-generator' ); ?></span>
						</div>
						<div class="aidg-progress-step" data-step="5">
							<span class="aidg-step-number">5</span>
							<span class="aidg-step-label"><?php esc_html_e( 'Upload Photo', 'ai-dress-generator' ); ?></span>
						</div>
					</div>
				</div>

				<div class="aidg-sidebar-card">
					<span class="aidg-sidebar-eyebrow"><?php esc_html_e( 'What Happens Next', 'ai-dress-generator' ); ?></span>
					<p id="aidgStepSummary" class="aidg-sidebar-copy"><?php esc_html_e( 'Choose the moment you are dressing for so the generated concepts feel context-aware and styled with intent.', 'ai-dress-generator' ); ?></p>
				</div>
			</div>

			<div class="aidg-wizard-main">
				<div class="aidg-wizard-container">
					<div class="aidg-step-intro">
						<span class="aidg-kicker"><?php esc_html_e( 'Custom Dress Brief', 'ai-dress-generator' ); ?></span>
						<h2 class="aidg-step-intro-title"><?php esc_html_e( 'Shape your design direction', 'ai-dress-generator' ); ?></h2>
					</div>

					<div class="aidg-steps-wrapper">
						<form id="aidg-premium-form" class="aidg-premium-form">
							<input type="hidden" name="photo_id" id="aidgPhotoId" value="">
							<input type="hidden" name="photo_url" id="aidgPhotoUrl" value="">

							<div class="aidg-step is-active" data-step="1">
								<div class="aidg-step-content">
									<div class="aidg-step-heading">
										<span class="aidg-step-pill"><?php esc_html_e( 'Step 1', 'ai-dress-generator' ); ?></span>
										<h3 class="aidg-step-title"><?php esc_html_e( 'What is the occasion?', 'ai-dress-generator' ); ?></h3>
										<p class="aidg-step-description"><?php esc_html_e( 'Lead with the setting so your concepts feel polished, intentional, and event-ready.', 'ai-dress-generator' ); ?></p>
									</div>

									<div class="aidg-cards-grid">
										<label class="aidg-selection-card">
											<input type="radio" name="occasion" value="daily wear" required>
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Relaxed', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Daily Wear', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Refined ease for daytime dressing.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="occasion" value="office">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Tailored', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Office', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Clean lines with professional polish.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="occasion" value="party">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Statement', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Party', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Playful glamour with after-dark energy.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="occasion" value="wedding">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Ceremony', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Wedding', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Elegant silhouettes suited to a grand entrance.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="occasion" value="vacation">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Resort', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Vacation', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Light movement and destination ease.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="occasion" value="date">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Romantic', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Date Night', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Soft drama with flattering detail.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
									</div>
								</div>
							</div>

							<div class="aidg-step" data-step="2" style="display:none;">
								<div class="aidg-step-content">
									<div class="aidg-step-heading">
										<span class="aidg-step-pill"><?php esc_html_e( 'Step 2', 'ai-dress-generator' ); ?></span>
										<h3 class="aidg-step-title"><?php esc_html_e( 'Which dress style feels right?', 'ai-dress-generator' ); ?></h3>
										<p class="aidg-step-description"><?php esc_html_e( 'Pick the fashion direction you want the AI to explore first.', 'ai-dress-generator' ); ?></p>
									</div>

									<div class="aidg-cards-grid aidg-cards-grid-style">
										<label class="aidg-selection-card">
											<input type="radio" name="style" value="casual" required>
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Modern Ease', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Casual', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Elevated essentials with clean proportion.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="style" value="formal">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Black Tie', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Formal', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Graceful silhouettes with couture poise.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="style" value="cocktail">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Evening', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Cocktail', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Structured glamour for intimate events.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="style" value="bohemian">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Textural', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Bohemian', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Airy details, movement, and romance.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="style" value="elegant">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Editorial', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Elegant', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Understated luxury with sculpted detail.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
										<label class="aidg-selection-card">
											<input type="radio" name="style" value="trendy">
											<div class="aidg-card-content">
												<span class="aidg-card-tag"><?php esc_html_e( 'Forward', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-title"><?php esc_html_e( 'Trendy', 'ai-dress-generator' ); ?></span>
												<span class="aidg-card-description"><?php esc_html_e( 'Current fashion cues with standout edge.', 'ai-dress-generator' ); ?></span>
											</div>
										</label>
									</div>
								</div>
							</div>

							<div class="aidg-step" data-step="3" style="display:none;">
								<div class="aidg-step-content">
									<div class="aidg-step-heading">
										<span class="aidg-step-pill"><?php esc_html_e( 'Step 3', 'ai-dress-generator' ); ?></span>
										<h3 class="aidg-step-title"><?php esc_html_e( 'Choose your color story', 'ai-dress-generator' ); ?></h3>
										<p class="aidg-step-description"><?php esc_html_e( 'Blend a quick palette pick with a written shade description for richer outputs.', 'ai-dress-generator' ); ?></p>
									</div>

									<div class="aidg-color-selector">
										<div class="aidg-color-panel">
											<label class="aidg-field-label" for="aidg-premium-color-picker"><?php esc_html_e( 'Palette', 'ai-dress-generator' ); ?></label>
											<input type="color" id="aidg-premium-color-picker" class="aidg-premium-color-picker" value="#d4af37">
											<p class="aidg-field-help"><?php esc_html_e( 'Use the palette as a quick starting point.', 'ai-dress-generator' ); ?></p>
										</div>

										<div class="aidg-color-panel">
											<label class="aidg-field-label" for="aidg-premium-color-input"><?php esc_html_e( 'Describe the shade', 'ai-dress-generator' ); ?></label>
											<input type="text" id="aidg-premium-color-input" name="color" class="aidg-premium-text-input" placeholder="<?php esc_attr_e( 'Ivory pearl, champagne gold, deep onyx...', 'ai-dress-generator' ); ?>" required>
											<p class="aidg-field-help"><?php esc_html_e( 'Specific tone names help the prompt feel more editorial.', 'ai-dress-generator' ); ?></p>
										</div>
									</div>

									<div class="aidg-color-presets">
										<span class="aidg-preset-label"><?php esc_html_e( 'Curated palette', 'ai-dress-generator' ); ?></span>
										<div class="aidg-preset-buttons">
											<button type="button" class="aidg-preset-btn" data-color="#111111" data-label="Onyx Black" title="Onyx Black"></button>
											<button type="button" class="aidg-preset-btn" data-color="#f2ede3" data-label="Soft Ivory" title="Soft Ivory"></button>
											<button type="button" class="aidg-preset-btn" data-color="#d4af37" data-label="Champagne Gold" title="Champagne Gold"></button>
											<button type="button" class="aidg-preset-btn" data-color="#8a1f2f" data-label="Garnet Red" title="Garnet Red"></button>
											<button type="button" class="aidg-preset-btn" data-color="#133a63" data-label="Midnight Navy" title="Midnight Navy"></button>
											<button type="button" class="aidg-preset-btn" data-color="#b88f7d" data-label="Rose Beige" title="Rose Beige"></button>
											<button type="button" class="aidg-preset-btn" data-color="#56705b" data-label="Sage Silk" title="Sage Silk"></button>
											<button type="button" class="aidg-preset-btn" data-color="#7e6f96" data-label="Dusty Mauve" title="Dusty Mauve"></button>
										</div>
									</div>
								</div>
							</div>

							<div class="aidg-step" data-step="4" style="display:none;">
								<div class="aidg-step-content">
									<div class="aidg-step-heading">
										<span class="aidg-step-pill"><?php esc_html_e( 'Step 4', 'ai-dress-generator' ); ?></span>
										<h3 class="aidg-step-title"><?php esc_html_e( 'Set the fabric and overall vibe', 'ai-dress-generator' ); ?></h3>
										<p class="aidg-step-description"><?php esc_html_e( 'Define texture, fit references, and finishing notes before the AI begins sketching concepts.', 'ai-dress-generator' ); ?></p>
									</div>

									<div class="aidg-details-grid">
										<div class="aidg-form-field">
											<label class="aidg-field-label" for="aidgFabric"><?php esc_html_e( 'Fabric', 'ai-dress-generator' ); ?></label>
											<select id="aidgFabric" name="fabric" class="aidg-premium-select">
												<option value=""><?php esc_html_e( 'Any fabric', 'ai-dress-generator' ); ?></option>
												<option value="cotton"><?php esc_html_e( 'Cotton', 'ai-dress-generator' ); ?></option>
												<option value="silk"><?php esc_html_e( 'Silk', 'ai-dress-generator' ); ?></option>
												<option value="linen"><?php esc_html_e( 'Linen', 'ai-dress-generator' ); ?></option>
												<option value="satin"><?php esc_html_e( 'Satin', 'ai-dress-generator' ); ?></option>
												<option value="tulle"><?php esc_html_e( 'Tulle', 'ai-dress-generator' ); ?></option>
												<option value="denim"><?php esc_html_e( 'Denim', 'ai-dress-generator' ); ?></option>
											</select>
										</div>

										<div class="aidg-form-field">
											<label class="aidg-field-label" for="aidgBodyType"><?php esc_html_e( 'Body type reference', 'ai-dress-generator' ); ?></label>
											<select id="aidgBodyType" name="body_type" class="aidg-premium-select">
												<option value=""><?php esc_html_e( 'Any silhouette', 'ai-dress-generator' ); ?></option>
												<option value="petite"><?php esc_html_e( 'Petite', 'ai-dress-generator' ); ?></option>
												<option value="curvy"><?php esc_html_e( 'Curvy', 'ai-dress-generator' ); ?></option>
												<option value="athletic"><?php esc_html_e( 'Athletic', 'ai-dress-generator' ); ?></option>
												<option value="tall"><?php esc_html_e( 'Tall', 'ai-dress-generator' ); ?></option>
												<option value="hourglass"><?php esc_html_e( 'Hourglass', 'ai-dress-generator' ); ?></option>
											</select>
										</div>

										<div class="aidg-form-field full">
											<label class="aidg-field-label" for="aidgDetails"><?php esc_html_e( 'Fabric / vibe notes', 'ai-dress-generator' ); ?></label>
											<textarea id="aidgDetails" name="details" class="aidg-premium-textarea" placeholder="<?php esc_attr_e( 'Structured corsetry, pearl beading, soft drape, dramatic train, clean neckline...', 'ai-dress-generator' ); ?>"></textarea>
										</div>

										<div class="aidg-form-field full">
											<label class="aidg-field-label" for="aidgImageDescription"><?php esc_html_e( 'Inspiration or mood board notes', 'ai-dress-generator' ); ?></label>
											<textarea id="aidgImageDescription" name="image_description" class="aidg-premium-textarea" placeholder="<?php esc_attr_e( 'Share the mood, references, or visual direction you want the concept to echo.', 'ai-dress-generator' ); ?>"></textarea>
										</div>
									</div>
								</div>
							</div>

							<div class="aidg-step" data-step="5" style="display:none;">
								<div class="aidg-step-content">
									<div class="aidg-step-heading">
										<span class="aidg-step-pill"><?php esc_html_e( 'Step 5', 'ai-dress-generator' ); ?></span>
										<h3 class="aidg-step-title"><?php esc_html_e( 'Upload your photo', 'ai-dress-generator' ); ?></h3>
										<p class="aidg-step-description"><?php esc_html_e( 'Optional, but helpful. A reference photo is saved with your design request to support styling context and quotation review.', 'ai-dress-generator' ); ?></p>
									</div>

									<div class="aidg-upload-layout">
										<div class="aidg-upload-area" id="aidgUploadArea" role="button" tabindex="0">
											<div class="aidg-upload-badge"><?php esc_html_e( 'Reference Photo', 'ai-dress-generator' ); ?></div>
											<div class="aidg-upload-icon" aria-hidden="true">+</div>
											<h4><?php esc_html_e( 'Drag & drop a full-body image', 'ai-dress-generator' ); ?></h4>
											<p><?php esc_html_e( 'or click to browse your device', 'ai-dress-generator' ); ?></p>
											<input type="file" id="aidgPhotoUpload" name="photo" accept="image/*" style="display:none;">
											<small><?php esc_html_e( 'JPG, PNG, WEBP up to 10MB. Full-body images in clear lighting work best.', 'ai-dress-generator' ); ?></small>
										</div>

										<div id="aidgPhotoPreview" class="aidg-photo-preview" style="display:none;">
											<div class="aidg-photo-preview-frame">
												<img id="aidgPhotoImg" src="" alt="<?php esc_attr_e( 'Photo Preview', 'ai-dress-generator' ); ?>">
											</div>
											<div class="aidg-photo-preview-actions">
												<div>
													<strong><?php esc_html_e( 'Photo uploaded', 'ai-dress-generator' ); ?></strong>
													<p id="aidgPhotoMeta"><?php esc_html_e( 'Saved as your styling reference for this session.', 'ai-dress-generator' ); ?></p>
												</div>
												<div class="aidg-inline-actions">
													<button type="button" id="aidgPhotoReplace" class="aidg-btn aidg-btn-secondary"><?php esc_html_e( 'Replace', 'ai-dress-generator' ); ?></button>
													<button type="button" id="aidgPhotoRemove" class="aidg-btn aidg-btn-tertiary"><?php esc_html_e( 'Remove', 'ai-dress-generator' ); ?></button>
												</div>
											</div>
										</div>
									</div>

									<div class="aidg-upload-tips">
										<p><strong><?php esc_html_e( 'For the best result quality', 'ai-dress-generator' ); ?></strong></p>
										<ul>
											<li><?php esc_html_e( 'Stand in soft, even lighting.', 'ai-dress-generator' ); ?></li>
											<li><?php esc_html_e( 'Keep the frame clean from head to hemline where possible.', 'ai-dress-generator' ); ?></li>
											<li><?php esc_html_e( 'Use a neutral background so garment proportions read clearly.', 'ai-dress-generator' ); ?></li>
											<li><?php esc_html_e( 'Your upload is treated as reference context, not face replication.', 'ai-dress-generator' ); ?></li>
										</ul>
									</div>
								</div>
							</div>

							<div class="aidg-step-navigation">
								<button type="button" class="aidg-btn aidg-btn-secondary" id="aidgPrevBtn" style="display:none;">
									<?php esc_html_e( 'Back', 'ai-dress-generator' ); ?>
								</button>
								<button type="button" class="aidg-btn aidg-btn-primary" id="aidgNextBtn">
									<?php esc_html_e( 'Next Step', 'ai-dress-generator' ); ?>
								</button>
							</div>
						</form>
					</div>

					<div class="aidg-generate-wrapper" id="aidgGenerateWrapper" style="display:none;">
						<div class="aidg-generate-content">
							<span class="aidg-kicker"><?php esc_html_e( 'Final Review', 'ai-dress-generator' ); ?></span>
							<h3 class="aidg-step-title"><?php esc_html_e( 'Ready to generate your designs?', 'ai-dress-generator' ); ?></h3>
							<p class="aidg-step-description"><?php esc_html_e( 'We will create a small set of fashion concepts based on your selections so you can choose the strongest direction.', 'ai-dress-generator' ); ?></p>
							<div class="aidg-brief-summary" id="aidgBriefSummary"></div>
							<button type="button" class="aidg-btn aidg-btn-primary aidg-btn-large" id="aidgGenerateBtn">
								<?php esc_html_e( 'Generate My Designs', 'ai-dress-generator' ); ?>
							</button>
						</div>
					</div>
				</div>

				<div id="aidgLoadingState" class="aidg-loading-state" style="display:none;">
					<div class="aidg-loading-content">
						<span class="aidg-kicker"><?php esc_html_e( 'AI In Progress', 'ai-dress-generator' ); ?></span>
						<h2><?php esc_html_e( 'Designing your dresses...', 'ai-dress-generator' ); ?></h2>
						<p><?php esc_html_e( 'Generating premium concepts with your selected silhouette, color story, and finishing notes.', 'ai-dress-generator' ); ?></p>
						<div class="aidg-loading-meter">
							<div class="aidg-loading-meter-fill" id="aidgLoadingMeterFill"></div>
						</div>
						<div class="aidg-loading-status" id="aidgLoadingStatus"><?php esc_html_e( 'Preparing your design brief...', 'ai-dress-generator' ); ?></div>
						<div class="aidg-loading-skeletons">
							<div class="aidg-skeleton"></div>
							<div class="aidg-skeleton"></div>
							<div class="aidg-skeleton"></div>
						</div>
					</div>
				</div>

				<div id="aidgResultsGallery" class="aidg-results-gallery" style="display:none;">
					<div class="aidg-gallery-header">
						<span class="aidg-kicker"><?php esc_html_e( 'Generated Concepts', 'ai-dress-generator' ); ?></span>
						<h2><?php esc_html_e( 'Choose your preferred design direction', 'ai-dress-generator' ); ?></h2>
						<p><?php esc_html_e( 'Review the concepts below, open any design for a larger preview, then select the one you want quoted.', 'ai-dress-generator' ); ?></p>
					</div>

					<div class="aidg-images-grid" id="aidgImagesGrid"></div>

					<div class="aidg-gallery-actions">
						<button type="button" class="aidg-btn aidg-btn-secondary" id="aidgBackToBriefBtn"><?php esc_html_e( 'Edit Brief', 'ai-dress-generator' ); ?></button>
						<button type="button" class="aidg-btn aidg-btn-primary" id="aidgRegenerateAllBtn"><?php esc_html_e( 'Generate Different Designs', 'ai-dress-generator' ); ?></button>
					</div>
				</div>

				<div id="aidgQuoteForm" class="aidg-quote-form" style="display:none;">
					<div class="aidg-quote-content">
						<div class="aidg-selected-design">
							<span class="aidg-kicker"><?php esc_html_e( 'Selected Concept', 'ai-dress-generator' ); ?></span>
							<h2><?php esc_html_e( 'Your chosen design', 'ai-dress-generator' ); ?></h2>
							<div class="aidg-selected-image-container">
								<img id="aidgSelectedImg" src="" alt="<?php esc_attr_e( 'Selected Design', 'ai-dress-generator' ); ?>">
							</div>
							<p id="aidgSelectedPrompt" class="aidg-selected-prompt"></p>
						</div>

						<div class="aidg-quote-form-container">
							<span class="aidg-kicker"><?php esc_html_e( 'Request Quote', 'ai-dress-generator' ); ?></span>
							<h2><?php esc_html_e( 'Submit your quotation request', 'ai-dress-generator' ); ?></h2>
							<p><?php esc_html_e( 'Share your contact details and any finishing notes. Your selected design and brief will be attached to the request.', 'ai-dress-generator' ); ?></p>

							<form id="aidgQuoteFormElement" class="aidg-quote-form-fields" novalidate>
								<div class="aidg-form-field">
									<label class="aidg-field-label" for="aidgCustomerName"><?php esc_html_e( 'Name', 'ai-dress-generator' ); ?></label>
									<input type="text" id="aidgCustomerName" name="customer_name" class="aidg-premium-input" placeholder="<?php esc_attr_e( 'Full name', 'ai-dress-generator' ); ?>" required>
								</div>
								<div class="aidg-form-field">
									<label class="aidg-field-label" for="aidgCustomerEmail"><?php esc_html_e( 'Email', 'ai-dress-generator' ); ?></label>
									<input type="email" id="aidgCustomerEmail" name="customer_email" class="aidg-premium-input" placeholder="<?php esc_attr_e( 'Email address', 'ai-dress-generator' ); ?>" required>
								</div>
								<div class="aidg-form-field full">
									<label class="aidg-field-label" for="aidgCustomerNotes"><?php esc_html_e( 'Notes', 'ai-dress-generator' ); ?></label>
									<textarea id="aidgCustomerNotes" name="customer_notes" class="aidg-premium-textarea" placeholder="<?php esc_attr_e( 'Optional notes about fit, timeline, embroidery, budget range, or event details.', 'ai-dress-generator' ); ?>"></textarea>
								</div>
								<div class="aidg-quote-actions">
									<button type="button" class="aidg-btn aidg-btn-secondary" id="aidgBackToResultsBtn"><?php esc_html_e( 'Back to Designs', 'ai-dress-generator' ); ?></button>
									<button type="submit" class="aidg-btn aidg-btn-primary"><?php esc_html_e( 'Request Quote', 'ai-dress-generator' ); ?></button>
								</div>
							</form>
						</div>
					</div>
				</div>

				<div id="aidgSuccessState" class="aidg-success-state" style="display:none;">
					<div class="aidg-success-content">
						<span class="aidg-success-icon" aria-hidden="true">OK</span>
						<span class="aidg-kicker"><?php esc_html_e( 'Submission Complete', 'ai-dress-generator' ); ?></span>
						<h2><?php esc_html_e( 'Your design request has been submitted', 'ai-dress-generator' ); ?></h2>
						<p><?php esc_html_e( 'Our team has received your preferred concept, styling brief, and quotation request. We will follow up with a personalized response shortly.', 'ai-dress-generator' ); ?></p>
						<button type="button" class="aidg-btn aidg-btn-primary" id="aidgStartOverBtn"><?php esc_html_e( 'Design Another Dress', 'ai-dress-generator' ); ?></button>
					</div>
				</div>

				<div id="aidgErrorDisplay" class="aidg-error-display" style="display:none;"></div>
			</div>
		</div>
	</div>

	<div id="aidgLightbox" class="aidg-lightbox" style="display:none;">
		<div class="aidg-lightbox-backdrop" data-lightbox-close="true"></div>
		<div class="aidg-lightbox-dialog" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Design preview', 'ai-dress-generator' ); ?>">
			<button type="button" class="aidg-lightbox-close" id="aidgLightboxClose" aria-label="<?php esc_attr_e( 'Close preview', 'ai-dress-generator' ); ?>">X</button>
			<img id="aidgLightboxImage" src="" alt="<?php esc_attr_e( 'Expanded design preview', 'ai-dress-generator' ); ?>">
			<p id="aidgLightboxPrompt"></p>
		</div>
	</div>
</div>
