<?php
/**
 * Premium Form Quote Handler
 * Stores design quotes and sends notifications
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AIDG_Quote_Handler {
	
	public function __construct() {
		add_action( 'aidg_submit_quote_data', array( $this, 'handle_quote_submission' ), 10, 2 );
		add_action( 'init', array( $this, 'register_quote_post_type' ) );
		add_action( 'add_meta_boxes_aidg_quote', array( $this, 'add_quote_meta_box' ) );
		add_filter( 'manage_aidg_quote_posts_columns', array( $this, 'quote_columns' ) );
		add_action( 'manage_aidg_quote_posts_custom_column', array( $this, 'quote_column_content' ), 10, 2 );
		add_action( 'save_post_aidg_quote', array( $this, 'save_quote_meta' ) );
	}

	/**
	 * Register custom post type for quotes
	 */
	public function register_quote_post_type() {
		register_post_type( 'aidg_quote', array(
			'label'               => __( 'Design Quotes', 'ai-dress-generator' ),
			'labels'              => array(
				'name'                  => __( 'Design Quotes', 'ai-dress-generator' ),
				'singular_name'         => __( 'Design Quote', 'ai-dress-generator' ),
				'add_new'               => __( 'Add New Quote', 'ai-dress-generator' ),
				'add_new_item'          => __( 'Add New Design Quote', 'ai-dress-generator' ),
				'edit_item'             => __( 'Edit Quote', 'ai-dress-generator' ),
				'new_item'              => __( 'New Quote', 'ai-dress-generator' ),
				'view_item'             => __( 'View Quote', 'ai-dress-generator' ),
				'search_items'          => __( 'Search Quotes', 'ai-dress-generator' ),
				'not_found'             => __( 'No quotes found', 'ai-dress-generator' ),
				'not_found_in_trash'    => __( 'No quotes found in trash', 'ai-dress-generator' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => 'ai-dress-generator',
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'rest_base'           => 'aidg-quotes',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'delete_with_user'    => false,
			'capabilities'        => array(
				'create_posts'      => 'manage_options',
				'edit_posts'        => 'manage_options',
				'edit_others_posts' => 'manage_options',
				'delete_posts'      => 'manage_options',
				'delete_others_posts' => 'manage_options',
				'read'              => 'manage_options',
				'read_private_posts' => 'manage_options',
			),
			'taxonomies'          => array(),
			'menu_icon'           => 'dashicons-format-quote',
		) );
	}

	/**
	 * Add meta boxes for quote details
	 */
	public function add_quote_meta_box() {
		add_meta_box(
			'aidg_quote_customer_info',
			__( 'Customer & Design Information', 'ai-dress-generator' ),
			array( $this, 'render_customer_info_box' ),
			'aidg_quote',
			'normal',
			'high'
		);

		add_meta_box(
			'aidg_quote_design_details',
			__( 'Design Details & Assets', 'ai-dress-generator' ),
			array( $this, 'render_design_details_box' ),
			'aidg_quote',
			'normal',
			'high'
		);

		add_meta_box(
			'aidg_quote_status',
			__( 'Quote Status & Notes', 'ai-dress-generator' ),
			array( $this, 'render_status_notes_box' ),
			'aidg_quote',
			'side',
			'high'
		);
	}

	/**
	 * Render customer info meta box
	 *
	 * @param WP_Post $post Post object
	 */
	public function render_customer_info_box( $post ) {
		$customer_name = get_post_meta( $post->ID, 'aidg_customer_name', true );
		$customer_email = get_post_meta( $post->ID, 'aidg_customer_email', true );
		$customer_phone = get_post_meta( $post->ID, 'aidg_customer_phone', true );
		$submitted_at = get_post_meta( $post->ID, 'aidg_submitted_at', true );
		$ip_address = get_post_meta( $post->ID, 'aidg_ip_address', true );
		
		?>
		<style>
			.aidg-box-wrapper { padding: 0; }
			.aidg-info-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
			.aidg-info-row.full { grid-template-columns: 1fr; }
			.aidg-info-group { }
			.aidg-info-label { display: block; font-weight: 600; color: #333; margin-bottom: 5px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
			.aidg-info-value { color: #666; font-size: 14px; line-height: 1.6; word-break: break-word; }
			.aidg-info-value a { color: #0073aa; text-decoration: none; }
			.aidg-info-value a:hover { text-decoration: underline; }
			.aidg-divider { border-top: 1px solid #eee; margin: 20px 0; }
		</style>

		<div class="aidg-box-wrapper">
			<div class="aidg-info-row">
				<div class="aidg-info-group">
					<label class="aidg-info-label"><?php esc_html_e( 'Customer Name', 'ai-dress-generator' ); ?></label>
					<div class="aidg-info-value"><?php echo esc_html( $customer_name ?: '—' ); ?></div>
				</div>
				<div class="aidg-info-group">
					<label class="aidg-info-label"><?php esc_html_e( 'Email', 'ai-dress-generator' ); ?></label>
					<div class="aidg-info-value">
						<?php 
						if ( ! empty( $customer_email ) ) {
							echo '<a href="mailto:' . esc_attr( $customer_email ) . '">' . esc_html( $customer_email ) . '</a>';
						} else {
							echo '—';
						}
						?>
					</div>
				</div>
			</div>

			<div class="aidg-info-row">
				<div class="aidg-info-group">
					<label class="aidg-info-label"><?php esc_html_e( 'Phone', 'ai-dress-generator' ); ?></label>
					<div class="aidg-info-value"><?php echo esc_html( $customer_phone ?: '—' ); ?></div>
				</div>
				<div class="aidg-info-group">
					<label class="aidg-info-label"><?php esc_html_e( 'Submitted Date', 'ai-dress-generator' ); ?></label>
					<div class="aidg-info-value"><?php echo esc_html( $submitted_at ?: '—' ); ?></div>
				</div>
			</div>

			<div class="aidg-divider"></div>

			<div class="aidg-info-group">
				<label class="aidg-info-label"><?php esc_html_e( 'IP Address', 'ai-dress-generator' ); ?></label>
				<div class="aidg-info-value" style="font-family: 'Courier New', monospace; font-size: 13px;"><?php echo esc_html( $ip_address ?: '—' ); ?></div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render design details meta box
	 *
	 * @param WP_Post $post Post object
	 */
	public function render_design_details_box( $post ) {
		$occasion = get_post_meta( $post->ID, 'aidg_occasion', true );
		$style = get_post_meta( $post->ID, 'aidg_style', true );
		$color = get_post_meta( $post->ID, 'aidg_color', true );
		$design_id = get_post_meta( $post->ID, 'aidg_design_id', true );
		$design_url = get_post_meta( $post->ID, 'aidg_design_url', true );
		$fabric = get_post_meta( $post->ID, 'aidg_fabric', true );
		$body_type = get_post_meta( $post->ID, 'aidg_body_type', true );
		$photo_url = get_post_meta( $post->ID, 'aidg_photo_url', true );
		$details = get_post_meta( $post->ID, 'aidg_details', true );
		$refined_prompt = get_post_meta( $post->ID, 'aidg_refined_prompt', true );
		$customer_notes = get_post_meta( $post->ID, 'aidg_customer_notes', true );
		
		?>
		<style>
			.aidg-design-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
			.aidg-design-field { }
			.aidg-design-label { display: block; font-weight: 600; color: #333; margin-bottom: 8px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
			.aidg-design-value { color: #666; font-size: 14px; line-height: 1.6; }
			.aidg-color-preview { display: inline-block; width: 40px; height: 40px; border: 2px solid #ddd; border-radius: 4px; vertical-align: middle; margin-right: 10px; }
			.aidg-image-gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 15px; }
			.aidg-image-thumb { position: relative; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; aspect-ratio: 1; background: #f5f5f5; }
			.aidg-image-thumb img { width: 100%; height: 100%; object-fit: cover; }
			.aidg-image-link { display: block; text-align: center; padding: 5px; font-size: 11px; background: #f9f9f9; border-top: 1px solid #eee; }
			.aidg-section-title { font-weight: 600; color: #333; margin: 20px 0 15px 0; font-size: 14px; border-bottom: 2px solid #D4AF37; padding-bottom: 8px; }
			.aidg-notes-area { background: #f9f9f9; padding: 12px; border-left: 4px solid #D4AF37; margin-top: 10px; border-radius: 2px; }
		</style>

		<div class="aidg-box-wrapper">
			<h4 class="aidg-section-title"><?php esc_html_e( 'Design Preferences', 'ai-dress-generator' ); ?></h4>

			<div class="aidg-design-row">
				<div class="aidg-design-field">
					<label class="aidg-design-label"><?php esc_html_e( 'Occasion', 'ai-dress-generator' ); ?></label>
					<div class="aidg-design-value"><strong><?php echo esc_html( ucfirst( $occasion ) ?: '—' ); ?></strong></div>
				</div>
				<div class="aidg-design-field">
					<label class="aidg-design-label"><?php esc_html_e( 'Style', 'ai-dress-generator' ); ?></label>
					<div class="aidg-design-value"><strong><?php echo esc_html( ucfirst( $style ) ?: '—' ); ?></strong></div>
				</div>
			</div>

			<div class="aidg-design-row">
				<div class="aidg-design-field">
					<label class="aidg-design-label"><?php esc_html_e( 'Color Selection', 'ai-dress-generator' ); ?></label>
					<div class="aidg-design-value">
						<?php if ( ! empty( $color ) ) : ?>
							<span class="aidg-color-preview" style="background-color: <?php echo esc_attr( $color ); ?>;"></span>
							<strong><?php echo esc_html( $color ); ?></strong>
						<?php else : ?>
							—
						<?php endif; ?>
					</div>
				</div>
				<div class="aidg-design-field">
					<label class="aidg-design-label"><?php esc_html_e( 'Design ID', 'ai-dress-generator' ); ?></label>
					<div class="aidg-design-value"><code><?php echo esc_html( $design_id ?: '—' ); ?></code></div>
				</div>
			</div>

			<div class="aidg-design-row">
				<div class="aidg-design-field">
					<label class="aidg-design-label"><?php esc_html_e( 'Fabric Type', 'ai-dress-generator' ); ?></label>
					<div class="aidg-design-value"><?php echo esc_html( $fabric ?: '—' ); ?></div>
				</div>
				<div class="aidg-design-field">
					<label class="aidg-design-label"><?php esc_html_e( 'Body Type', 'ai-dress-generator' ); ?></label>
					<div class="aidg-design-value"><?php echo esc_html( $body_type ?: '—' ); ?></div>
				</div>
			</div>

			<div class="aidg-divider"></div>

			<h4 class="aidg-section-title"><?php esc_html_e( 'Design Images & Assets', 'ai-dress-generator' ); ?></h4>

			<?php if ( ! empty( $design_url ) || ! empty( $photo_url ) ) : ?>
				<div class="aidg-image-gallery">
					<?php if ( ! empty( $design_url ) ) : ?>
						<div class="aidg-image-thumb">
							<img src="<?php echo esc_url( $design_url ); ?>" alt="<?php esc_attr_e( 'Generated design', 'ai-dress-generator' ); ?>" loading="lazy">
							<a href="<?php echo esc_url( $design_url ); ?>" target="_blank" class="aidg-image-link" title="<?php esc_attr_e( 'View full size', 'ai-dress-generator' ); ?>">
								<?php esc_html_e( 'Generated Design', 'ai-dress-generator' ); ?>
							</a>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $photo_url ) ) : ?>
						<div class="aidg-image-thumb">
							<img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php esc_attr_e( 'Reference photo', 'ai-dress-generator' ); ?>" loading="lazy">
							<a href="<?php echo esc_url( $photo_url ); ?>" target="_blank" class="aidg-image-link" title="<?php esc_attr_e( 'View full size', 'ai-dress-generator' ); ?>">
								<?php esc_html_e( 'Reference Photo', 'ai-dress-generator' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div style="text-align: center; padding: 20px; color: #999;">
					<?php esc_html_e( 'No design images available', 'ai-dress-generator' ); ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $details ) ) : ?>
				<div style="margin-top: 20px;">
					<label class="aidg-design-label"><?php esc_html_e( 'Fabric / Vibe Notes', 'ai-dress-generator' ); ?></label>
					<div class="aidg-notes-area"><?php echo nl2br( esc_html( $details ) ); ?></div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $refined_prompt ) ) : ?>
				<div style="margin-top: 20px;">
					<label class="aidg-design-label"><?php esc_html_e( 'AI Generated Prompt', 'ai-dress-generator' ); ?></label>
					<div class="aidg-notes-area" style="font-size: 13px; line-height: 1.6;"><?php echo nl2br( esc_html( $refined_prompt ) ); ?></div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $customer_notes ) ) : ?>
				<div style="margin-top: 20px;">
					<label class="aidg-design-label"><?php esc_html_e( 'Customer Additional Notes', 'ai-dress-generator' ); ?></label>
					<div class="aidg-notes-area"><?php echo nl2br( esc_html( $customer_notes ) ); ?></div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render status and notes meta box
	 *
	 * @param WP_Post $post Post object
	 */
	public function render_status_notes_box( $post ) {
		$quote_status = get_post_meta( $post->ID, 'aidg_quote_status', true ) ?: 'approved';
		$admin_notes = get_post_meta( $post->ID, 'aidg_admin_notes', true );
		
		?>
		<style>
			.aidg-status-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px; }
			.aidg-status-pending { background: #fff8e5; color: #856404; }
			.aidg-status-in-progress { background: #cfe2ff; color: #084298; }
			.aidg-status-quoted { background: #d1e7dd; color: #0f5132; }
			.aidg-status-approved { background: #d1e7dd; color: #0f5132; }
			.aidg-status-completed { background: #d1e7dd; color: #0f5132; }
			.aidg-status-declined { background: #f8d7da; color: #842029; }
			.aidg-notes-textarea { width: 100%; min-height: 100px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
			.aidg-form-group { margin-bottom: 15px; }
			.aidg-form-label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 13px; }
		</style>

		<?php wp_nonce_field( 'aidg_quote_nonce_action', 'aidg_quote_nonce' ); ?>

		<div class="aidg-form-group">
			<label class="aidg-form-label"><?php esc_html_e( 'Quote Status', 'ai-dress-generator' ); ?></label>
			<select name="aidg_quote_status" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
				<option value="pending" <?php selected( $quote_status, 'pending' ); ?>><?php esc_html_e( 'Pending Review', 'ai-dress-generator' ); ?></option>
				<option value="in_progress" <?php selected( $quote_status, 'in_progress' ); ?>><?php esc_html_e( 'In Progress', 'ai-dress-generator' ); ?></option>
				<option value="quoted" <?php selected( $quote_status, 'quoted' ); ?>><?php esc_html_e( 'Quote Sent', 'ai-dress-generator' ); ?></option>
				<option value="approved" <?php selected( $quote_status, 'approved' ); ?>><?php esc_html_e( 'Approved', 'ai-dress-generator' ); ?></option>
				<option value="completed" <?php selected( $quote_status, 'completed' ); ?>><?php esc_html_e( 'Completed', 'ai-dress-generator' ); ?></option>
				<option value="declined" <?php selected( $quote_status, 'declined' ); ?>><?php esc_html_e( 'Declined', 'ai-dress-generator' ); ?></option>
			</select>
		</div>

		<div class="aidg-form-group">
			<label class="aidg-form-label"><?php esc_html_e( 'Internal Notes', 'ai-dress-generator' ); ?></label>
			<textarea name="aidg_admin_notes" class="aidg-notes-textarea" placeholder="<?php esc_attr_e( 'Add internal notes, special instructions, or follow-up reminders...', 'ai-dress-generator' ); ?>"><?php echo esc_textarea( $admin_notes ); ?></textarea>
			<small style="color: #999; display: block; margin-top: 5px;"><?php esc_html_e( 'Only visible to admins', 'ai-dress-generator' ); ?></small>
		</div>
		<?php
	}

	/**
	 * Define custom columns for quotes list view
	 *
	 * @param array $columns Columns array
	 * @return array Modified columns
	 */
	public function quote_columns( $columns ) {
		unset( $columns['author'] );
		unset( $columns['date'] );

		return array(
			'cb'        => '<input type="checkbox" />',
			'title'     => __( 'Customer Name', 'ai-dress-generator' ),
			'occasion'  => __( 'Occasion', 'ai-dress-generator' ),
			'style'     => __( 'Style', 'ai-dress-generator' ),
			'email'     => __( 'Email', 'ai-dress-generator' ),
			'status'    => __( 'Status', 'ai-dress-generator' ),
			'date'      => __( 'Date Submitted', 'ai-dress-generator' ),
		);
	}

	/**
	 * Render custom column content
	 *
	 * @param string $column Column name
	 * @param int    $post_id Post ID
	 */
	public function quote_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'occasion':
				$occasion = get_post_meta( $post_id, 'aidg_occasion', true );
				echo esc_html( ucfirst( $occasion ) ?: '—' );
				break;

			case 'style':
				$style = get_post_meta( $post_id, 'aidg_style', true );
				echo esc_html( ucfirst( $style ) ?: '—' );
				break;

			case 'email':
				$email = get_post_meta( $post_id, 'aidg_customer_email', true );
				if ( ! empty( $email ) ) {
					echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
				} else {
					echo '—';
				}
				break;

			case 'status':
				$status = get_post_meta( $post_id, 'aidg_quote_status', true ) ?: 'pending';
				$status_labels = array(
					'pending'      => __( 'Pending', 'ai-dress-generator' ),
					'in_progress'  => __( 'In Progress', 'ai-dress-generator' ),
					'quoted'       => __( 'Quoted', 'ai-dress-generator' ),
					'approved'     => __( 'Approved', 'ai-dress-generator' ),
					'completed'    => __( 'Completed', 'ai-dress-generator' ),
					'declined'     => __( 'Declined', 'ai-dress-generator' ),
				);
				$status_colors = array(
					'pending'      => '#fff8e5',
					'in_progress'  => '#cfe2ff',
					'quoted'       => '#e2e3e5',
					'approved'     => '#d1e7dd',
					'completed'    => '#d1e7dd',
					'declined'     => '#f8d7da',
				);
				$label = $status_labels[ $status ] ?? ucfirst( str_replace( '_', ' ', $status ) );
				$color = $status_colors[ $status ] ?? '#e2e3e5';
				?>
				<span style="display: inline-block; padding: 5px 10px; background-color: <?php echo esc_attr( $color ); ?>; border-radius: 12px; font-size: 12px; font-weight: 600;">
					<?php echo esc_html( $label ); ?>
				</span>
				<?php
				break;
		}
	}

	/**
	 * Save quote meta box data
	 *
	 * @param int $post_id Post ID
	 * @return void
	 */
	public function save_quote_meta( $post_id ) {
		// Verify nonce and post type
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( get_post_type( $post_id ) !== 'aidg_quote' ) {
			return;
		}

		// Save quote status
		if ( isset( $_POST['aidg_quote_status'] ) ) {
			$status = sanitize_text_field( wp_unslash( $_POST['aidg_quote_status'] ) );
			update_post_meta( $post_id, 'aidg_quote_status', $status );
		}

		// Save admin notes
		if ( isset( $_POST['aidg_admin_notes'] ) ) {
			$notes = sanitize_textarea_field( wp_unslash( $_POST['aidg_admin_notes'] ) );
			update_post_meta( $post_id, 'aidg_admin_notes', $notes );
		}
	}

	/**
	 * Handle quote submission
	 *
	 * @param bool $proceed Whether to proceed with default handling
	 * @param array $data Quote data
	 * @return bool|WP_Error
	 */
	public function handle_quote_submission( $proceed, $data ) {
		if ( ! $proceed ) {
			return new WP_Error( 'quote_error', __( 'Quote submission failed', 'ai-dress-generator' ) );
		}

		// Store quote as post
		$post_id = $this->store_quote_as_post( $data );

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		// Send email notification
		$this->send_quote_notification_email( $data, $post_id );

		return true;
	}

	/**
	 * Store quote as WordPress post
	 *
	 * @param array $data Quote data
	 * @return int|WP_Error Post ID or error
	 */
	private function store_quote_as_post( $data ) {
		$post_content = $this->format_quote_content( $data );

		$post_id = wp_insert_post( array(
			'post_type'    => 'aidg_quote',
			'post_title'   => $data['customer_name'] . ' - ' . $data['style'],
			'post_content' => $post_content,
			'post_status'  => 'publish',
			'post_author'  => get_current_user_id(),
		) );

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		// Store meta data
		foreach ( $data as $key => $value ) {
			if ( $key !== 'submitted_at' ) {
				update_post_meta( $post_id, 'aidg_' . $key, $value );
			}
		}

		update_post_meta( $post_id, 'aidg_submitted_at', $data['submitted_at'] );

		// Set featured image from design URL
		if ( ! empty( $data['design_url'] ) ) {
			$this->set_featured_image_from_url( $post_id, $data['design_url'], 'design' );
		}

		// Set quote status to pending
		update_post_meta( $post_id, 'aidg_quote_status', 'pending' );

		return $post_id;
	}

	/**
	 * Set featured image from external URL
	 *
	 * @param int    $post_id Post ID
	 * @param string $image_url Image URL
	 * @param string $image_name Image name for attachment
	 * @return int|false Attachment ID or false on failure
	 */
	private function set_featured_image_from_url( $post_id, $image_url, $image_name = 'design' ) {
		require_once( ABSPATH . 'wp-admin/includes/image.php' );
		require_once( ABSPATH . 'wp-admin/includes/file.php' );
		require_once( ABSPATH . 'wp-admin/includes/media.php' );

		$url = esc_url_raw( $image_url );
		$timeout_seconds = 5;

		// Download file to temp location
		$temp_file = download_url( $url, $timeout_seconds );

		if ( is_wp_error( $temp_file ) ) {
			return false;
		}

		// Create attachment
		$file_array = array(
			'name'     => $image_name . '_' . $post_id . '_' . time() . '.jpg',
			'tmp_name' => $temp_file,
		);

		// Insert attachment
		$attachment_id = media_handle_sideload( $file_array, $post_id, 'Design Image' );

		// Handle errors
		if ( is_wp_error( $attachment_id ) ) {
			@unlink( $temp_file );
			return false;
		}

		// Set as featured image
		set_post_thumbnail( $post_id, $attachment_id );

		return $attachment_id;
	}

	/**
	 * Format quote content for post body
	 *
	 * @param array $data Quote data
	 * @return string Formatted content
	 */
	private function format_quote_content( $data ) {
		$content = "<!-- wp:paragraph -->\n";
		$content .= "<p><strong>Customer Details</strong></p>\n";
		$content .= "<!-- /wp:paragraph -->\n";
		$content .= "<!-- wp:paragraph -->\n";
		$content .= "<p><strong>Name:</strong> " . esc_html( $data['customer_name'] ) . "<br>";
		$content .= "<strong>Email:</strong> " . esc_html( $data['customer_email'] ) . "<br>";
		if ( ! empty( $data['customer_phone'] ) ) {
			$content .= "<strong>Phone:</strong> " . esc_html( $data['customer_phone'] ) . "<br>";
		}
		$content .= "</p>\n";
		$content .= "<!-- /wp:paragraph -->\n";

		$content .= "<!-- wp:paragraph -->\n";
		$content .= "<p><strong>Design Preferences</strong></p>\n";
		$content .= "<!-- /wp:paragraph -->\n";
		$content .= "<!-- wp:paragraph -->\n";
		$content .= "<p><strong>Occasion:</strong> " . esc_html( $data['occasion'] ) . "<br>";
		$content .= "<strong>Style:</strong> " . esc_html( $data['style'] ) . "<br>";
		$content .= "<strong>Color:</strong> " . esc_html( $data['color'] ) . "<br>";
		if ( ! empty( $data['fabric'] ) ) {
			$content .= "<strong>Fabric:</strong> " . esc_html( $data['fabric'] ) . "<br>";
		}
		if ( ! empty( $data['body_type'] ) ) {
			$content .= "<strong>Body Type:</strong> " . esc_html( $data['body_type'] ) . "<br>";
		}
		if ( ! empty( $data['design_url'] ) ) {
			$content .= "<strong>Selected Design:</strong> <a href=\"" . esc_url( $data['design_url'] ) . "\">" . esc_html__( 'View design image', 'ai-dress-generator' ) . "</a><br>";
		}
		if ( ! empty( $data['photo_url'] ) ) {
			$content .= "<strong>Reference Photo:</strong> <a href=\"" . esc_url( $data['photo_url'] ) . "\">" . esc_html__( 'View uploaded photo', 'ai-dress-generator' ) . "</a><br>";
		}
		$content .= "</p>\n";
		$content .= "<!-- /wp:paragraph -->\n";

		if ( ! empty( $data['details'] ) || ! empty( $data['image_description'] ) || ! empty( $data['refined_prompt'] ) ) {
			$content .= "<!-- wp:paragraph -->\n";
			$content .= "<p><strong>Creative Direction</strong></p>\n";
			$content .= "<!-- /wp:paragraph -->\n";
			$content .= "<!-- wp:paragraph -->\n";
			$content .= "<p>";
			if ( ! empty( $data['details'] ) ) {
				$content .= "<strong>Fabric / Vibe Notes:</strong> " . nl2br( esc_html( $data['details'] ) ) . "<br>";
			}
			if ( ! empty( $data['image_description'] ) ) {
				$content .= "<strong>Inspiration Notes:</strong> " . nl2br( esc_html( $data['image_description'] ) ) . "<br>";
			}
			if ( ! empty( $data['refined_prompt'] ) ) {
				$content .= "<strong>Generated Prompt:</strong> " . nl2br( esc_html( $data['refined_prompt'] ) );
			}
			$content .= "</p>\n";
			$content .= "<!-- /wp:paragraph -->\n";
		}

		if ( ! empty( $data['customer_notes'] ) ) {
			$content .= "<!-- wp:paragraph -->\n";
			$content .= "<p><strong>Additional Notes</strong></p>\n";
			$content .= "<!-- /wp:paragraph -->\n";
			$content .= "<!-- wp:paragraph -->\n";
			$content .= "<p>" . nl2br( esc_html( $data['customer_notes'] ) ) . "</p>\n";
			$content .= "<!-- /wp:paragraph -->\n";
		}

		return $content;
	}

	/**
	 * Send quote notification email
	 *
	 * @param array $data Quote data
	 * @param int $post_id Quote post ID
	 */
	private function send_quote_notification_email( $data, $post_id ) {
		$admin_email = get_option( 'admin_email' );

		// Email to customer
		$customer_subject = __( 'Your Design Quote Request', 'ai-dress-generator' );
		$customer_message = $this->get_customer_email_template( $data );

		wp_mail(
			$data['customer_email'],
			$customer_subject,
			$customer_message,
			array( 'Content-Type: text/html; charset=UTF-8' )
		);

		// Email to admin
		$admin_subject = __( 'New Design Quote Request', 'ai-dress-generator' );
		$admin_message = $this->get_admin_email_template( $data, $post_id );

		wp_mail(
			$admin_email,
			$admin_subject,
			$admin_message,
			array( 'Content-Type: text/html; charset=UTF-8' )
		);
	}

	/**
	 * Get customer email template
	 *
	 * @param array $data Quote data
	 * @return string Email HTML
	 */
	private function get_customer_email_template( $data ) {
		$site_name = get_bloginfo( 'name' );
		$site_url = get_bloginfo( 'url' );

		return sprintf(
			'<html><body style="font-family: Arial, sans-serif; color: #333;">
			<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px;">
				<h2 style="color: #000; border-bottom: 2px solid #D4AF37; padding-bottom: 10px;">Quote Request Received</h2>
				<p>Hello %s,</p>
				<p>Thank you for your interest in our custom couture service. We have received your design quote request.</p>
				
				<h3 style="color: #000; margin-top: 30px;">Your Selections</h3>
				<ul style="list-style: none; padding: 0;">
					<li><strong>Occasion:</strong> %s</li>
					<li><strong>Style:</strong> %s</li>
					<li><strong>Color:</strong> %s</li>
					%s
				</ul>

				<p style="margin-top: 30px; color: #666;">Our team will review your request and contact you within 24 hours with a personalized quotation.</p>

				<p>Best regards,<br><strong>%s</strong></p>
				<p style="font-size: 12px; color: #999; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
					This is an automated message. Please do not reply to this email.
				</p>
			</div>
			</body></html>',
			esc_html( $data['customer_name'] ),
			esc_html( $data['occasion'] ),
			esc_html( $data['style'] ),
			esc_html( $data['color'] ),
			! empty( $data['fabric'] ) ? '<li><strong>Fabric:</strong> ' . esc_html( $data['fabric'] ) . '</li>' : '',
			esc_html( $site_name )
		);
	}

	/**
	 * Get admin email template
	 *
	 * @param array $data Quote data
	 * @param int $post_id Quote post ID
	 * @return string Email HTML
	 */
	private function get_admin_email_template( $data, $post_id ) {
		$edit_url = admin_url( 'post.php?post=' . $post_id . '&action=edit' );
		$site_url = get_bloginfo( 'url' );

		return sprintf(
			'<html><body style="font-family: Arial, sans-serif; color: #333;">
			<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px;">
				<h2 style="color: #000; border-bottom: 2px solid #D4AF37; padding-bottom: 10px;">New Design Quote Request</h2>

				<h3>Customer Information</h3>
				<ul style="list-style: none; padding: 0;">
					<li><strong>Name:</strong> %s</li>
					<li><strong>Email:</strong> <a href="mailto:%s">%s</a></li>
					<li><strong>Phone:</strong> %s</li>
					<li><strong>IP Address:</strong> %s</li>
				</ul>

				<h3 style="margin-top: 20px;">Design Preferences</h3>
				<ul style="list-style: none; padding: 0;">
					<li><strong>Occasion:</strong> %s</li>
					<li><strong>Style:</strong> %s</li>
					<li><strong>Color:</strong> %s</li>
					%s
				</ul>

				%s
				%s

				<div style="margin-top: 30px; padding: 20px; background: #f5f5f5; border-radius: 4px;">
					<a href="%s" style="display: inline-block; padding: 10px 20px; background: #000; color: #fff; text-decoration: none; border-radius: 2px;">View Quote in Admin</a>
				</div>

				<p style="font-size: 12px; color: #999; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
					Submitted at: %s
				</p>
			</div>
			</body></html>',
			esc_html( $data['customer_name'] ),
			esc_attr( $data['customer_email'] ),
			esc_html( $data['customer_email'] ),
			! empty( $data['customer_phone'] ) ? esc_html( $data['customer_phone'] ) : '--',
			esc_html( $data['ip_address'] ),
			esc_html( $data['occasion'] ),
			esc_html( $data['style'] ),
			esc_html( $data['color'] ),
			! empty( $data['fabric'] ) ? '<li><strong>Fabric:</strong> ' . esc_html( $data['fabric'] ) . '</li>' : '',
			! empty( $data['customer_notes'] ) ? '<h3 style="margin-top: 20px;">Customer Notes</h3><p>' . nl2br( esc_html( $data['customer_notes'] ) ) . '</p>' : '',
			! empty( $data['design_url'] ) || ! empty( $data['photo_url'] ) || ! empty( $data['refined_prompt'] )
				? '<h3 style="margin-top: 20px;">Design Assets</h3>'
					. ( ! empty( $data['design_url'] ) ? '<p><strong>Selected Design:</strong> <a href="' . esc_url( $data['design_url'] ) . '">' . esc_html__( 'View generated design', 'ai-dress-generator' ) . '</a></p>' : '' )
					. ( ! empty( $data['photo_url'] ) ? '<p><strong>Reference Photo:</strong> <a href="' . esc_url( $data['photo_url'] ) . '">' . esc_html__( 'View uploaded photo', 'ai-dress-generator' ) . '</a></p>' : '' )
					. ( ! empty( $data['refined_prompt'] ) ? '<p><strong>Generated Prompt:</strong><br>' . nl2br( esc_html( $data['refined_prompt'] ) ) . '</p>' : '' )
				: '',
			esc_url( $edit_url ),
			esc_html( $data['submitted_at'] )
		);
	}
}

// Initialize
new AIDG_Quote_Handler();
