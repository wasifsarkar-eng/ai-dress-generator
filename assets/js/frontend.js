/**
 * Frontend JavaScript for AI Dress Generator
 */

(function($) {
	'use strict';

	const AIDressGenerator = {
		init: function() {
			this.form = $('#aidg-form');
			this.resultsSection = $('#aidg-results');
			this.loadingSection = $('#aidg-loading');
			this.errorSection = $('#aidg-error');
			this.formSection = $('.aidg-form-section');
			this.currentAttachmentId = null;
			this.currentPrompt = null;

			this.bindEvents();
			this.setupColorPicker();
		},

		bindEvents: function() {
			const self = this;

			// Form submission
			this.form.on('submit', function(e) {
				e.preventDefault();
				self.submitForm();
			});

			// Regenerate button
			$(document).on('click', '#aidg-regenerate-btn', function() {
				self.regenerateImage();
			});

			// Download button
			$(document).on('click', '#aidg-download-btn', function(e) {
				e.preventDefault();
				self.downloadImage();
			});

			// New design button
			$(document).on('click', '#aidg-new-design-btn', function() {
				self.resetForm();
			});

			// Color picker sync
			$('#aidg-color-picker').on('change', function() {
				self.updateColorValue(this.value);
			});
		},

		setupColorPicker: function() {
			const colorPicker = document.getElementById('aidg-color-picker');
			const colorInput = document.getElementById('aidg-color');

			if (!colorPicker || !colorInput) return;

			// Update color input when picker changes
			colorPicker.addEventListener('input', (e) => {
				colorInput.value = this.hexToColor(e.target.value);
			});

			// Initialize with default
			colorInput.value = this.hexToColor(colorPicker.value);
		},

		hexToColor: function(hex) {
			// Simple color name mapping
			const colorMap = {
				'#FF0000': 'Red',
				'#00FF00': 'Green',
				'#0000FF': 'Blue',
				'#FFFF00': 'Yellow',
				'#FF00FF': 'Magenta',
				'#00FFFF': 'Cyan',
				'#800000': 'Maroon',
				'#008000': 'Dark Green',
				'#000080': 'Navy',
				'#808000': 'Olive',
				'#800080': 'Purple',
				'#008080': 'Teal',
				'#C0C0C0': 'Silver',
				'#808080': 'Gray',
				'#3498db': 'Sky Blue',
			};

			return colorMap[hex.toUpperCase()] || hex;
		},

		updateColorValue: function(hex) {
			$('#aidg-color').val(this.hexToColor(hex));
		},

		submitForm: function() {
			const self = this;

			// Validate form
			if (!this.form[0].checkValidity()) {
				this.showError(aidgAjax.messages.error);
				return;
			}

			// Collect form data
			const formData = {
				action: 'aidg_generate_image',
				nonce: aidgAjax.nonce,
				style: $('#aidg-style').val(),
				color: $('#aidg-color').val(),
				fabric: $('#aidg-fabric').val(),
				occasion: $('#aidg-occasion').val(),
				details: $('#aidg-details').val(),
				body_type: $('#aidg-body-type').val(),
				image_description: $('#aidg-image-desc').val(),
			};

			this.showLoading();

			// Send AJAX request
			$.ajax({
				url: aidgAjax.ajaxurl,
				type: 'POST',
				data: formData,
				success: function(response) {
					if (response.success) {
						self.handleSuccess(response.data);
					} else {
						self.handleError(response.data);
					}
				},
				error: function(xhr, status, error) {
					self.handleError(aidgAjax.messages.error);
				},
				complete: function() {
					self.hideLoading();
				}
			});
		},

		regenerateImage: function() {
			const self = this;

			if (!this.currentPrompt) {
				this.showError('No prompt available for regeneration');
				return;
			}

			const formData = {
				action: 'aidg_regenerate_image',
				nonce: aidgAjax.nonce,
				prompt: this.currentPrompt,
			};

			this.showLoading();

			$.ajax({
				url: aidgAjax.ajaxurl,
				type: 'POST',
				data: formData,
				success: function(response) {
					if (response.success) {
						self.updateImage(response.data);
					} else {
						self.handleError(response.data);
					}
				},
				error: function() {
					self.handleError(aidgAjax.messages.error);
				},
				complete: function() {
					self.hideLoading();
				}
			});
		},

		downloadImage: function() {
			const imageUrl = $('#aidg-result-image').attr('src');
			const filename = 'ai-dress-design.png';

			// Create a temporary link and trigger download
			const link = document.createElement('a');
			link.href = imageUrl;
			link.download = filename;
			document.body.appendChild(link);
			link.click();
			document.body.removeChild(link);
		},

		handleSuccess: function(data) {
			this.currentAttachmentId = data.attachment_id;
			this.currentPrompt = data.refined_prompt;
			this.updateImage(data);
			this.showResults();
		},

		updateImage: function(data) {
			$('#aidg-result-image').attr('src', data.image_url);
			$('#aidg-result-prompt').text(data.refined_prompt || this.currentPrompt);
			$('#aidg-download-btn').attr('href', data.image_url);
		},

		handleError: function(errorObj) {
			// Handle both string and object error responses
			let message = typeof errorObj === 'string' ? errorObj : (errorObj.message || aidgAjax.messages.error);
			let errorCode = typeof errorObj === 'object' ? (errorObj.error_code || '') : '';
			
			// Build full error message with details
			let fullMessage = message;
			if (errorCode) {
				fullMessage += ' [' + errorCode + ']';
			}
			
			this.showError(fullMessage);
		},

		showLoading: function() {
			this.formSection.hide();
			this.resultsSection.hide();
			this.errorSection.hide();
			this.loadingSection.show();
		},

		hideLoading: function() {
			this.loadingSection.hide();
		},

		showResults: function() {
			this.formSection.hide();
			this.errorSection.hide();
			this.resultsSection.show();
			// Scroll to results
			setTimeout(() => {
				$('html, body').animate({
					scrollTop: this.resultsSection.offset().top - 100
				}, 600);
			}, 300);
		},

		showError: function(message) {
			// Display error with monospace formatting for debugging
			const errorHTML = '<div style="background: #fee; border: 1px solid #f99; padding: 15px; border-radius: 4px; margin-top: 20px; word-break: break-all;"><strong>Error:</strong> <code style="display: block; margin-top: 8px; white-space: pre-wrap; font-size: 12px; background: #fff; padding: 8px; border-radius: 2px;">' + this.escapeHtml(message) + '</code></div>';
			this.errorSection.html(errorHTML).show();
			this.resultsSection.hide();
			this.loadingSection.hide();
			this.formSection.show();
			// Scroll to error
			$('html, body').animate({
				scrollTop: this.errorSection.offset().top - 100
			}, 600);
		},

		escapeHtml: function(text) {
			const map = {
				'&': '&amp;',
				'<': '&lt;',
				'>': '&gt;',
				'"': '&quot;',
				"'": '&#039;'
			};
			return text.replace(/[&<>"']/g, m => map[m]);
		},

		resetForm: function() {
			this.form[0].reset();
			this.resultsSection.hide();
			this.errorSection.hide();
			this.formSection.show();
			this.currentAttachmentId = null;
			this.currentPrompt = null;
			// Scroll to form
			$('html, body').animate({
				scrollTop: this.formSection.offset().top - 100
			}, 600);
		}
	};

	// Initialize when document is ready
	$(document).ready(function() {
		AIDressGenerator.init();
	});

})(jQuery);
