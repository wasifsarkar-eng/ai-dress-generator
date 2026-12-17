/**
 * Premium AI Dress Generator - Frontend Script
 */

(function($) {
	'use strict';

	if (typeof gsap !== 'undefined' && typeof ScrollToPlugin !== 'undefined') {
		gsap.registerPlugin(ScrollToPlugin);
	}

	const AIDGPremium = {
		currentStep: 1,
		totalSteps: 5,
		selectedDesign: null,
		photoFile: null,
		photoAttachmentId: '',
		photoUrl: '',
		formData: {},
		results: [],
		loadingTimeline: null,
		loadingProgress: 0,
		generationCount: 4,
		stepSummaries: {
			1: 'Choose the setting so the overall design language feels intentional and occasion-aware.',
			2: 'Select the silhouette direction that best matches the mood you want the AI to explore.',
			3: 'Pair a palette choice with a descriptive shade name for richer fashion prompting.',
			4: 'Add fabric, fit, and finish notes that elevate the final concept.',
			5: 'Upload an optional reference photo that will stay attached to this request for review.'
		},

		init: function() {
			this.cacheDom();
			if (!this.$form.length) {
				return;
			}
			this.bindEvents();
			this.decorateColorPresets();
			this.updateProgress();
			this.refreshBriefSummary();
			this.animateStepIn(this.$steps.filter('[data-step="1"]'));
		},

		cacheDom: function() {
			this.$window = $(window);
			this.$wizardShell = $('.aidg-wizard-shell');
			this.$wizardContainer = $('.aidg-wizard-container');
			this.$stepsWrapper = $('.aidg-steps-wrapper');
			this.$form = $('#aidg-premium-form');
			this.$steps = $('.aidg-step');
			this.$prevBtn = $('#aidgPrevBtn');
			this.$nextBtn = $('#aidgNextBtn');
			this.$generateBtn = $('#aidgGenerateBtn');
			this.$generateWrapper = $('#aidgGenerateWrapper');
			this.$progressFill = $('#aidgProgressFill');
			this.$progressSteps = $('.aidg-progress-step');
			this.$currentStepLabel = $('#aidgCurrentStepLabel');
			this.$stepSummary = $('#aidgStepSummary');
			this.$briefSummary = $('#aidgBriefSummary');
			this.$colorPicker = $('#aidg-premium-color-picker');
			this.$colorInput = $('#aidg-premium-color-input');
			this.$presetBtns = $('.aidg-preset-btn');
			this.$uploadArea = $('#aidgUploadArea');
			this.$photoUpload = $('#aidgPhotoUpload');
			this.$photoPreview = $('#aidgPhotoPreview');
			this.$photoImg = $('#aidgPhotoImg');
			this.$photoMeta = $('#aidgPhotoMeta');
			this.$photoReplace = $('#aidgPhotoReplace');
			this.$photoRemove = $('#aidgPhotoRemove');
			this.$photoId = $('#aidgPhotoId');
			this.$photoUrl = $('#aidgPhotoUrl');
			this.$loadingState = $('#aidgLoadingState');
			this.$loadingMeterFill = $('#aidgLoadingMeterFill');
			this.$loadingStatus = $('#aidgLoadingStatus');
			this.$resultsGallery = $('#aidgResultsGallery');
			this.$imagesGrid = $('#aidgImagesGrid');
			this.$quoteForm = $('#aidgQuoteForm');
			this.$quoteFormElement = $('#aidgQuoteFormElement');
			this.$selectedImg = $('#aidgSelectedImg');
			this.$selectedPrompt = $('#aidgSelectedPrompt');
			this.$successState = $('#aidgSuccessState');
			this.$errorDisplay = $('#aidgErrorDisplay');
			this.$startOverBtn = $('#aidgStartOverBtn');
			this.$backToBriefBtn = $('#aidgBackToBriefBtn');
			this.$backToResultsBtn = $('#aidgBackToResultsBtn');
			this.$regenerateAllBtn = $('#aidgRegenerateAllBtn');
			this.$lightbox = $('#aidgLightbox');
			this.$lightboxImage = $('#aidgLightboxImage');
			this.$lightboxPrompt = $('#aidgLightboxPrompt');
			this.$lightboxClose = $('#aidgLightboxClose');
		},

		bindEvents: function() {
			this.$nextBtn.on('click', () => this.nextStep());
			this.$prevBtn.on('click', () => this.prevStep());
			this.$generateBtn.on('click', () => this.generateDesigns());
			this.$regenerateAllBtn.on('click', () => this.generateDesigns(true));
			this.$backToBriefBtn.on('click', () => this.backToBrief());
			this.$backToResultsBtn.on('click', () => this.backToResults());
			this.$startOverBtn.on('click', () => this.resetAll());
			this.$quoteFormElement.on('submit', (event) => this.submitQuote(event));

			this.$uploadArea.on('click', () => this.$photoUpload.trigger('click'));
			this.$uploadArea.on('keydown', (event) => {
				if (event.key === 'Enter' || event.key === ' ') {
					event.preventDefault();
					this.$photoUpload.trigger('click');
				}
			});
			this.$photoUpload.on('change', (event) => this.handlePhotoUpload(event));
			this.$photoReplace.on('click', () => this.$photoUpload.trigger('click'));
			this.$photoRemove.on('click', () => this.removePhoto());

			this.$uploadArea.on('dragenter dragover', (event) => {
				event.preventDefault();
				this.$uploadArea.addClass('drag-active');
			});
			this.$uploadArea.on('dragleave dragend drop', (event) => {
				event.preventDefault();
				this.$uploadArea.removeClass('drag-active');
			});
			this.$uploadArea.on('drop', (event) => {
				const files = event.originalEvent && event.originalEvent.dataTransfer ? event.originalEvent.dataTransfer.files : [];
				if (files && files.length) {
					this.handleSelectedFile(files[0]);
				}
			});

			this.$colorPicker.on('change', (event) => {
				const hex = event.target.value;
				const label = this.colorNameFromHex(hex);
				this.$colorInput.val(label);
				this.highlightPresetByValue(hex);
				this.refreshBriefSummary();
			});

			this.$colorInput.on('input', () => this.refreshBriefSummary());

			this.$presetBtns.on('click', (event) => {
				event.preventDefault();
				const $button = $(event.currentTarget);
				const hex = $button.data('color');
				const label = $button.data('label') || this.colorNameFromHex(hex);
				this.$colorPicker.val(hex);
				this.$colorInput.val(label);
				this.highlightPreset($button);
				this.refreshBriefSummary();
			});

			this.$form.on('change input', '[name]', () => {
				this.saveCurrentState();
				this.refreshBriefSummary();
			});

			this.$form.on('change', 'input[type="radio"]', (event) => {
				const $card = $(event.currentTarget).closest('.aidg-selection-card');
				this.pulseCard($card);
				this.refreshBriefSummary();
			});

			$(document).on('click', '.aidg-select-design', (event) => {
				const index = Number($(event.currentTarget).closest('.aidg-image-card').data('index'));
				this.selectDesign(index);
			});

			$(document).on('click', '.aidg-preview-design', (event) => {
				const index = Number($(event.currentTarget).closest('.aidg-image-card').data('index'));
				this.openLightbox(index);
			});

			this.$lightbox.on('click', '[data-lightbox-close="true"]', () => this.closeLightbox());
			this.$lightboxClose.on('click', () => this.closeLightbox());
			$(document).on('keydown', (event) => {
				if (event.key === 'Escape' && this.$lightbox.is(':visible')) {
					this.closeLightbox();
				}
			});
		},

		decorateColorPresets: function() {
			this.$presetBtns.each(function() {
				const $button = $(this);
				$button.css('backgroundColor', $button.data('color'));
			});
			this.highlightPresetByValue(this.$colorPicker.val());
		},

		nextStep: function() {
			if (!this.validateStep(this.currentStep)) {
				this.showError('Please complete the required selection before continuing.');
				return;
			}

			this.saveCurrentState();

			if (this.currentStep === this.totalSteps) {
				this.showGenerateScreen();
				return;
			}

			this.currentStep += 1;
			this.showStep(this.currentStep, 'next');
			this.updateProgress();
			this.scrollToModule();
		},

		prevStep: function() {
			if (this.currentStep === 1) {
				return;
			}

			this.saveCurrentState();
			this.currentStep -= 1;
			this.showStep(this.currentStep, 'prev');
			this.updateProgress();
			this.scrollToModule();
		},

		showStep: function(stepNum, direction) {
			const $current = this.$steps.filter('.is-active');
			const $target = this.$steps.filter(`[data-step="${stepNum}"]`);
			if (!$target.length || $current[0] === $target[0]) {
				return;
			}

			$current.removeClass('is-active');
			gsap.to($current, {
				autoAlpha: 0,
				x: direction === 'next' ? -24 : 24,
				duration: 0.28,
				ease: 'power2.out',
				onComplete: () => {
					$current.css('display', 'none');
				}
			});

			$target.css({ display: 'block', opacity: 1 }).addClass('is-active');
			this.animateStepIn($target, direction);

			this.$prevBtn.toggle(stepNum > 1);
			this.$nextBtn.toggle(stepNum <= this.totalSteps);
		},

		animateStepIn: function($step, direction) {
			const offset = direction === 'prev' ? -26 : 26;
			gsap.fromTo($step, { autoAlpha: 0, x: offset }, {
				autoAlpha: 1,
				x: 0,
				duration: 0.42,
				ease: 'power2.out'
			});
			gsap.fromTo($step.find('.aidg-selection-card, .aidg-form-field, .aidg-color-panel, .aidg-upload-area, .aidg-upload-tips'), {
				autoAlpha: 0,
				y: 18
			}, {
				autoAlpha: 1,
				y: 0,
				duration: 0.38,
				stagger: 0.05,
				delay: 0.08,
				ease: 'power2.out'
			});
		},

		updateProgress: function() {
			const progress = (this.currentStep / this.totalSteps) * 100;
			this.$currentStepLabel.text(this.currentStep);
			this.$stepSummary.text(this.stepSummaries[this.currentStep] || '');

			gsap.to(this.$progressFill, {
				width: `${progress}%`,
				duration: 0.5,
				ease: 'power2.out'
			});

			this.$progressSteps.removeClass('active completed');
			for (let step = 1; step < this.currentStep; step += 1) {
				this.$progressSteps.filter(`[data-step="${step}"]`).addClass('completed');
			}
			this.$progressSteps.filter(`[data-step="${this.currentStep}"]`).addClass('active');
		},

		validateStep: function(step) {
			const $step = this.$steps.filter(`[data-step="${step}"]`);
			const $required = $step.find('[required]');
			let isValid = true;

			$required.each((_, field) => {
				const $field = $(field);
				let hasValue = false;

				if ($field.is(':radio')) {
					hasValue = Boolean($step.find(`input[name="${$field.attr('name')}"]:checked`).length);
				} else {
					hasValue = Boolean(($field.val() || '').toString().trim());
				}

				if (!hasValue) {
					isValid = false;
					this.flashInvalid($field);
				}
			});

			return isValid;
		},

		flashInvalid: function($field) {
			const $target = $field.closest('.aidg-selection-card').length ? $field.closest('.aidg-selection-card').find('.aidg-card-content') : $field;
			gsap.fromTo($target, { borderColor: '#b14b45', x: 0 }, {
				borderColor: '#d4af37',
				x: -5,
				duration: 0.08,
				repeat: 3,
				yoyo: true,
				onComplete: () => {
					$target.css('borderColor', '');
				}
			});
		},

		saveCurrentState: function() {
			const values = {};
			this.$form.serializeArray().forEach((field) => {
				values[field.name] = field.value;
			});
			this.formData = Object.assign({}, this.formData, values, {
				photo_id: this.photoAttachmentId,
				photo_url: this.photoUrl
			});
		},

		refreshBriefSummary: function() {
			this.saveCurrentState();

			const summaryParts = [];
			if (this.formData.occasion) {
				summaryParts.push(`<span><strong>Occasion</strong>${this.escapeHtml(this.formData.occasion)}</span>`);
			}
			if (this.formData.style) {
				summaryParts.push(`<span><strong>Style</strong>${this.escapeHtml(this.formData.style)}</span>`);
			}
			if (this.formData.color) {
				summaryParts.push(`<span><strong>Color</strong>${this.escapeHtml(this.formData.color)}</span>`);
			}
			if (this.formData.fabric) {
				summaryParts.push(`<span><strong>Fabric</strong>${this.escapeHtml(this.formData.fabric)}</span>`);
			}
			if (this.formData.body_type) {
				summaryParts.push(`<span><strong>Body Type</strong>${this.escapeHtml(this.formData.body_type)}</span>`);
			}
			if (this.photoAttachmentId) {
				summaryParts.push('<span><strong>Photo</strong>Uploaded</span>');
			}

			if (summaryParts.length) {
				this.$briefSummary.html(summaryParts.join(''));
			} else {
				this.$briefSummary.html('<span><strong>Brief</strong>Selections will appear here as you move through the steps.</span>');
			}
		},

		handlePhotoUpload: function(event) {
			const file = event.target.files && event.target.files[0];
			if (file) {
				this.handleSelectedFile(file);
			}
		},

		handleSelectedFile: function(file) {
			if (!file.type.match(/^image\//)) {
				this.showError('Please upload a JPG, PNG, or WEBP image file.');
				return;
			}

			if (file.size > 10 * 1024 * 1024) {
				this.showError('Please keep the image under 10MB.');
				return;
			}

			this.photoFile = file;
			const reader = new FileReader();
			reader.onload = (event) => {
				this.$photoImg.attr('src', event.target.result);
				this.$photoMeta.text(`${file.name} - ${this.formatBytes(file.size)}`);
				this.$photoPreview.css('display', 'block');
				this.$uploadArea.addClass('is-uploading');
				gsap.fromTo(this.$photoPreview, { autoAlpha: 0, scale: 0.96 }, {
					autoAlpha: 1,
					scale: 1,
					duration: 0.35,
					ease: 'power2.out'
				});
			};
			reader.readAsDataURL(file);
			this.uploadReferencePhoto(file);
		},

		uploadReferencePhoto: function(file) {
			const payload = new FormData();
			payload.append('action', 'aidg_upload_reference_photo');
			payload.append('nonce', aidgAjax.nonce);
			payload.append('photo', file);

			this.$uploadArea.addClass('drag-active');

			$.ajax({
				url: aidgAjax.ajaxurl,
				type: 'POST',
				data: payload,
				processData: false,
				contentType: false
			}).done((response) => {
				if (!response.success) {
					this.showError(response.data && response.data.message ? response.data.message : 'Unable to save the uploaded photo.');
					this.clearPhotoState(true);
					return;
				}

				this.photoAttachmentId = response.data.attachment_id;
				this.photoUrl = response.data.url;
				this.$photoId.val(this.photoAttachmentId);
				this.$photoUrl.val(this.photoUrl);
				this.$photoMeta.text(`${file.name} - saved as reference photo`);
				this.refreshBriefSummary();
			}).fail(() => {
				this.showError('Unable to upload the photo right now. Please try again or continue without it.');
				this.clearPhotoState(true);
			}).always(() => {
				this.$uploadArea.removeClass('drag-active is-uploading');
			});
		},

		removePhoto: function() {
			this.clearPhotoState(false);
		},

		clearPhotoState: function(keepPreview) {
			this.photoFile = null;
			this.photoAttachmentId = '';
			this.photoUrl = '';
			this.$photoId.val('');
			this.$photoUrl.val('');
			this.$photoUpload.val('');
			if (!keepPreview) {
				gsap.to(this.$photoPreview, {
					autoAlpha: 0,
					scale: 0.96,
					duration: 0.25,
					onComplete: () => {
						this.$photoPreview.hide();
						this.$photoImg.attr('src', '');
					}
				});
			} else {
				this.$photoPreview.hide();
				this.$photoImg.attr('src', '');
			}
			this.refreshBriefSummary();
		},

		showGenerateScreen: function() {
			this.saveCurrentState();
			this.$generateWrapper.css('display', 'block');
			gsap.to(this.$stepsWrapper, {
				autoAlpha: 0,
				y: 20,
				duration: 0.28,
				ease: 'power2.in',
				onComplete: () => {
					this.$stepsWrapper.hide();
				}
			});
			gsap.fromTo(this.$generateWrapper, { autoAlpha: 0, y: 24 }, {
				autoAlpha: 1,
				y: 0,
				duration: 0.45,
				delay: 0.12,
				ease: 'power2.out'
			});
			this.$nextBtn.hide();
			this.$prevBtn.hide();
			this.scrollToModule();
		},

		backToBrief: function() {
			this.hidePanels(['results', 'quote', 'success', 'loading']);
			this.$generateWrapper.hide();
			this.$stepsWrapper.css('display', 'block');
			this.showStep(this.totalSteps, 'prev');
			this.currentStep = this.totalSteps;
			this.updateProgress();
			this.$prevBtn.show();
			this.$nextBtn.show();
			this.scrollToModule();
		},

		backToResults: function() {
			this.hidePanels(['quote']);
			this.showPanel(this.$resultsGallery);
			this.scrollToModule();
		},

		generateDesigns: function(regenerating) {
			if (!this.formData.style || !this.formData.color || !this.formData.occasion) {
				this.showError('Please complete the design brief before generating concepts.');
				return;
			}

			this.selectedDesign = null;
			this.results = [];
			this.$imagesGrid.empty();
			this.hidePanels(['quote', 'success', 'results']);
			this.$generateBtn.prop('disabled', true);
			this.$regenerateAllBtn.prop('disabled', true);
			this.showLoader(regenerating ? 'Refreshing your design directions...' : 'Preparing your design brief...');

			const requestData = {
				action: 'aidg_generate_image',
				nonce: aidgAjax.nonce,
				style: this.formData.style || '',
				color: this.formData.color || '',
				fabric: this.formData.fabric || '',
				occasion: this.formData.occasion || '',
				details: this.formData.details || '',
				body_type: this.formData.body_type || '',
				image_description: this.formData.image_description || '',
				photo_id: this.photoAttachmentId || '',
				photo_url: this.photoUrl || ''
			};

			const statuses = [
				'Preparing your design brief...',
				'Exploring silhouette directions...',
				'Refining palettes and textures...',
				'Curating your concept gallery...'
			];
			this.startLoadingAnimation(statuses);

			const calls = Array.from({ length: this.generationCount }).map((_, index) => this.generateSingleDesign(requestData, index));

			Promise.all(calls).then((results) => {
				this.stopLoadingAnimation();
				this.$generateBtn.prop('disabled', false);
				this.$regenerateAllBtn.prop('disabled', false);
				const successful = results.filter((item) => item && item.success);
				if (!successful.length) {
					const failure = results.find((item) => item && item.message);
					this.hidePanels(['loading']);
					this.showError(failure ? failure.message : 'No designs were returned. Please try again.');
					return;
				}
				this.results = successful;
				this.renderResults();
			}).catch(() => {
				this.stopLoadingAnimation();
				this.$generateBtn.prop('disabled', false);
				this.$regenerateAllBtn.prop('disabled', false);
				this.hidePanels(['loading']);
				this.showError('Something went wrong while generating your designs. Please try again.');
			});
		},

		generateSingleDesign: function(requestData, index) {
			return $.ajax({
				url: aidgAjax.ajaxurl,
				type: 'POST',
				data: requestData
			}).then((response) => {
				this.setLoadingProgress(((index + 1) / this.generationCount) * 100);
				if (response.success) {
					return {
						success: true,
						image_url: response.data.image_url,
						attachment_id: response.data.attachment_id,
						refined_prompt: response.data.refined_prompt,
						label: `Concept ${index + 1}`
					};
				}
				return {
					success: false,
					message: response.data && response.data.message ? response.data.message : 'Generation failed.'
				};
			}, (xhr) => {
				const fallback = xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message ? xhr.responseJSON.data.message : 'Generation failed.';
				return {
					success: false,
					message: fallback
				};
			});
		},

		showLoader: function(initialStatus) {
			this.$loadingStatus.text(initialStatus);
			this.$loadingMeterFill.css('width', '12%');
			this.showPanel(this.$loadingState, 'flex');
		},

		startLoadingAnimation: function(statuses) {
			this.loadingProgress = 12;
			this.setLoadingProgress(this.loadingProgress);
			if (this.loadingTimeline) {
				this.loadingTimeline.kill();
			}
			this.loadingTimeline = gsap.timeline({ repeat: -1 });
			statuses.forEach((status, index) => {
				this.loadingTimeline.call(() => {
					this.$loadingStatus.text(status);
				}, null, index * 1.1);
			});
			gsap.to('.aidg-skeleton', {
				backgroundPositionX: '-200%',
				duration: 1.8,
				ease: 'none',
				stagger: 0.08,
				repeat: -1
			});
		},

		stopLoadingAnimation: function() {
			if (this.loadingTimeline) {
				this.loadingTimeline.kill();
				this.loadingTimeline = null;
			}
			gsap.killTweensOf('.aidg-skeleton');
		},

		setLoadingProgress: function(value) {
			this.loadingProgress = Math.max(this.loadingProgress, Math.min(100, value));
			gsap.to(this.$loadingMeterFill, {
				width: `${this.loadingProgress}%`,
				duration: 0.35,
				ease: 'power2.out'
			});
		},

		renderResults: function() {
			this.hidePanels(['loading', 'quote', 'success']);
			this.$imagesGrid.empty();

			this.results.forEach((result, index) => {
				const promptPreview = this.escapeHtml(result.refined_prompt || '').slice(0, 140);
				const $card = $(`
					<article class="aidg-image-card" data-index="${index}">
						<div class="aidg-image-media">
							<img src="${this.escapeAttribute(result.image_url)}" alt="${this.escapeAttribute(result.label)}">
							<div class="aidg-card-overlay">
								<button type="button" class="aidg-card-button aidg-preview-design">Preview</button>
							</div>
						</div>
						<div class="aidg-image-card-body">
							<div class="aidg-image-card-meta">
								<span class="aidg-image-label">${this.escapeHtml(result.label)}</span>
								<span class="aidg-image-status">${this.escapeHtml(this.formData.style || 'Custom')}</span>
							</div>
							<p class="aidg-image-description">${promptPreview}${result.refined_prompt && result.refined_prompt.length > 140 ? '...' : ''}</p>
							<button type="button" class="aidg-btn aidg-btn-primary aidg-select-design">Select Design</button>
						</div>
					</article>
				`);
				this.$imagesGrid.append($card);
			});

			this.showPanel(this.$resultsGallery);
			gsap.fromTo(this.$imagesGrid.children(), { autoAlpha: 0, y: 26 }, {
				autoAlpha: 1,
				y: 0,
				duration: 0.5,
				stagger: 0.08,
				ease: 'power2.out'
			});
			this.scrollToModule();
		},

		selectDesign: function(index) {
			const result = this.results[index];
			if (!result) {
				return;
			}

			this.selectedDesign = result;
			this.$imagesGrid.find('.aidg-image-card').removeClass('selected');
			const $selectedCard = this.$imagesGrid.find(`.aidg-image-card[data-index="${index}"]`);
			$selectedCard.addClass('selected');

			gsap.fromTo($selectedCard, { scale: 1 }, {
				scale: 1.02,
				duration: 0.18,
				yoyo: true,
				repeat: 1
			});

			this.$selectedImg.attr('src', result.image_url);
			this.$selectedPrompt.text(result.refined_prompt || '');
			this.showPanel(this.$quoteForm);
			this.hidePanels(['results']);
			this.scrollToModule();
		},

		openLightbox: function(index) {
			const result = this.results[index];
			if (!result) {
				return;
			}
			this.$lightboxImage.attr('src', result.image_url);
			this.$lightboxPrompt.text(result.refined_prompt || '');
			this.$lightbox.css('display', 'flex');
			gsap.fromTo(this.$lightbox.find('.aidg-lightbox-dialog'), { autoAlpha: 0, y: 24 }, {
				autoAlpha: 1,
				y: 0,
				duration: 0.3,
				ease: 'power2.out'
			});
		},

		closeLightbox: function() {
			gsap.to(this.$lightbox.find('.aidg-lightbox-dialog'), {
				autoAlpha: 0,
				y: 12,
				duration: 0.22,
				ease: 'power2.in',
				onComplete: () => {
					this.$lightbox.hide();
				}
			});
		},

		submitQuote: function(event) {
			event.preventDefault();

			if (!this.selectedDesign) {
				this.showError('Please select a design before requesting a quote.');
				return;
			}

			const name = (this.$quoteFormElement.find('[name="customer_name"]').val() || '').trim();
			const email = (this.$quoteFormElement.find('[name="customer_email"]').val() || '').trim();
			const notes = (this.$quoteFormElement.find('[name="customer_notes"]').val() || '').trim();

			if (!name || !email) {
				this.showError('Please add your name and email address.');
				return;
			}

			const $submitBtn = this.$quoteFormElement.find('button[type="submit"]');
			$submitBtn.prop('disabled', true);

			$.ajax({
				url: aidgAjax.ajaxurl,
				type: 'POST',
				data: {
					action: 'aidg_submit_quote',
					nonce: aidgAjax.nonce,
					design_id: this.selectedDesign.attachment_id,
					design_url: this.selectedDesign.image_url,
					name: name,
					email: email,
					phone: '',
					notes: notes,
					occasion: this.formData.occasion || '',
					style: this.formData.style || '',
					color: this.formData.color || '',
					fabric: this.formData.fabric || '',
					body_type: this.formData.body_type || '',
					details: this.formData.details || '',
					image_description: this.formData.image_description || '',
					refined_prompt: this.selectedDesign.refined_prompt || '',
					photo_id: this.photoAttachmentId || '',
					photo_url: this.photoUrl || ''
				}
			}).done((response) => {
				if (!response.success) {
					this.showError(response.data && response.data.message ? response.data.message : 'Quote submission failed.');
					$submitBtn.prop('disabled', false);
					return;
				}
				this.showSuccess();
			}).fail(() => {
				this.showError('Quote submission failed. Please try again.');
				$submitBtn.prop('disabled', false);
			});
		},

		showSuccess: function() {
			this.hidePanels(['quote', 'results', 'loading']);
			this.showPanel(this.$successState, 'flex');
			this.scrollToModule();
		},

		showPanel: function($panel, displayMode) {
			const mode = displayMode || 'block';
			$panel.css('display', mode);
			gsap.fromTo($panel, { autoAlpha: 0, y: 22 }, {
				autoAlpha: 1,
				y: 0,
				duration: 0.36,
				ease: 'power2.out'
			});
		},

		hidePanels: function(panels) {
			const lookup = {
				loading: this.$loadingState,
				results: this.$resultsGallery,
				quote: this.$quoteForm,
				success: this.$successState
			};
			(panels || []).forEach((panel) => {
				const $target = lookup[panel];
				if ($target && $target.length) {
					$target.hide().css({ opacity: '', transform: '' });
				}
			});
		},

		resetAll: function() {
			this.currentStep = 1;
			this.selectedDesign = null;
			this.results = [];
			this.formData = {};
			this.stopLoadingAnimation();
			this.$form[0].reset();
			this.$quoteFormElement[0].reset();
			this.$imagesGrid.empty();
			this.$generateWrapper.hide();
			this.$resultsGallery.hide();
			this.$quoteForm.hide();
			this.$successState.hide();
			this.$loadingState.hide();
			this.$steps.hide().removeClass('is-active');
			const $firstStep = this.$steps.filter('[data-step="1"]');
			$firstStep.show().addClass('is-active');
			this.clearPhotoState(true);
			this.$prevBtn.hide();
			this.$nextBtn.show();
			this.highlightPresetByValue(this.$colorPicker.val());
			this.updateProgress();
			this.refreshBriefSummary();
			this.$stepsWrapper.show().css('opacity', 1);
			this.animateStepIn($firstStep, 'prev');
			this.scrollToModule();
		},

		showError: function(message) {
			this.$errorDisplay.text(message).show();
			gsap.fromTo(this.$errorDisplay, { autoAlpha: 0, y: -12 }, {
				autoAlpha: 1,
				y: 0,
				duration: 0.25,
				ease: 'power2.out'
			});
			clearTimeout(this.errorTimer);
			this.errorTimer = setTimeout(() => {
				gsap.to(this.$errorDisplay, {
					autoAlpha: 0,
					duration: 0.25,
					onComplete: () => this.$errorDisplay.hide()
				});
			}, 4200);
		},

		pulseCard: function($card) {
			gsap.fromTo($card.find('.aidg-card-content'), { scale: 1 }, {
				scale: 1.02,
				duration: 0.16,
				yoyo: true,
				repeat: 1,
				ease: 'power2.out'
			});
		},

		scrollToModule: function() {
			if (typeof gsap !== 'undefined' && typeof ScrollToPlugin !== 'undefined') {
				gsap.to(window, {
					scrollTo: {
						y: this.$wizardShell.length ? this.$wizardShell[0] : this.$wizardContainer[0],
						offsetY: 40
					},
					duration: 0.6,
					ease: 'power2.inOut'
				});
			}
		},

		colorNameFromHex: function(hex) {
			const map = {
				'#111111': 'Onyx Black',
				'#F2EDE3': 'Soft Ivory',
				'#D4AF37': 'Champagne Gold',
				'#8A1F2F': 'Garnet Red',
				'#133A63': 'Midnight Navy',
				'#B88F7D': 'Rose Beige',
				'#56705B': 'Sage Silk',
				'#7E6F96': 'Dusty Mauve'
			};
			return map[(hex || '').toUpperCase()] || hex;
		},

		highlightPreset: function($button) {
			this.$presetBtns.removeClass('is-active');
			$button.addClass('is-active');
		},

		highlightPresetByValue: function(hex) {
			const target = (hex || '').toLowerCase();
			const $match = this.$presetBtns.filter(function() {
				return ($(this).data('color') || '').toLowerCase() === target;
			}).first();
			this.$presetBtns.removeClass('is-active');
			if ($match.length) {
				$match.addClass('is-active');
			}
		},

		formatBytes: function(bytes) {
			if (!bytes) {
				return '0 B';
			}
			const units = ['B', 'KB', 'MB', 'GB'];
			const power = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
			const value = bytes / Math.pow(1024, power);
			return `${value.toFixed(power === 0 ? 0 : 1)} ${units[power]}`;
		},

		escapeHtml: function(value) {
			return String(value || '')
				.replace(/&/g, '&amp;')
				.replace(/</g, '&lt;')
				.replace(/>/g, '&gt;')
				.replace(/"/g, '&quot;')
				.replace(/'/g, '&#39;');
		},

		escapeAttribute: function(value) {
			return this.escapeHtml(value).replace(/`/g, '&#96;');
		}
	};

	$(document).ready(function() {
		AIDGPremium.init();
	});

})(jQuery);
