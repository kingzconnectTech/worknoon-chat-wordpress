<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Post Type: Chat Session
 */
function worknoon_chat_register_cpt() {
    $labels = array(
        'name'               => _x('Chat Sessions', 'Post Type General Name', 'worknoon-chat'),
        'singular_name'      => _x('Chat Session', 'Post Type Singular Name', 'worknoon-chat'),
        'menu_name'          => __('Chat Sessions', 'worknoon-chat'),
        'name_admin_bar'     => __('Chat Session', 'worknoon-chat'),
        'add_new'            => __('Add New', 'worknoon-chat'),
        'add_new_item'       => __('Add New Chat Session', 'worknoon-chat'),
        'new_item'           => __('New Chat Session', 'worknoon-chat'),
        'edit_item'          => __('Edit Chat Session', 'worknoon-chat'),
        'view_item'          => __('View Chat Session', 'worknoon-chat'),
        'all_items'          => __('All Chat Sessions', 'worknoon-chat'),
        'search_items'       => __('Search Chat Sessions', 'worknoon-chat'),
        'not_found'          => __('No chat sessions found.', 'worknoon-chat'),
        'not_found_in_trash' => __('No chat sessions found in Trash.', 'worknoon-chat'),
    );

    $args = array(
        'label'               => __('Chat Session', 'worknoon-chat'),
        'description'         => __('Worknoon Chat Sessions', 'worknoon-chat'),
        'labels'              => $labels,
        'supports'            => array('title', 'editor', 'custom-fields'),
        'hierarchical'        => false,
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 25,
        'menu_icon'           => 'dashicons-format-chat',
        'show_in_admin_bar'   => true,
        'show_in_nav_menus'   => false,
        'can_export'          => true,
        'has_archive'         => false,
        'exclude_from_search' => true,
        'publicly_queryable'  => false,
        'capability_type'     => 'post',
        'rewrite'             => false,
    );

    register_post_type('worknoon_chat', $args);
}
add_action('init', 'worknoon_chat_register_cpt');

/**
 * Add custom meta boxes for Chat Session
 */
function worknoon_chat_add_meta_boxes() {
    add_meta_box(
        'worknoon_chat_session_details',
        __('Chat Session Details', 'worknoon-chat'),
        'worknoon_chat_render_meta_box',
        'worknoon_chat',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'worknoon_chat_add_meta_boxes');

/**
 * Render the meta box
 */
function worknoon_chat_render_meta_box($post) {
    // Get saved values
    $conversation_id = get_post_meta($post->ID, '_worknoon_chat_conversation_id', true);
    $participant_ids = get_post_meta($post->ID, '_worknoon_chat_participant_ids', true);
    $chat_status = get_post_meta($post->ID, '_worknoon_chat_status', true);
    
    // Add nonce field for security
    wp_nonce_field('worknoon_chat_meta_box', 'worknoon_chat_meta_box_nonce');
    ?>
    <p>
        <label for="worknoon_chat_conversation_id" style="display: block; font-weight: 600; margin-bottom: 5px;"><?php _e('Conversation ID:', 'worknoon-chat'); ?></label>
        <input type="text" id="worknoon_chat_conversation_id" name="worknoon_chat_conversation_id" value="<?php echo esc_attr($conversation_id); ?>" style="width: 100%; padding: 8px;" />
    </p>
    <p>
        <label for="worknoon_chat_participant_ids" style="display: block; font-weight: 600; margin-bottom: 5px;"><?php _e('Participant IDs (comma-separated):', 'worknoon-chat'); ?></label>
        <input type="text" id="worknoon_chat_participant_ids" name="worknoon_chat_participant_ids" value="<?php echo esc_attr($participant_ids); ?>" style="width: 100%; padding: 8px;" />
    </p>
    <p>
        <label for="worknoon_chat_status" style="display: block; font-weight: 600; margin-bottom: 5px;"><?php _e('Chat Status:', 'worknoon-chat'); ?></label>
        <select id="worknoon_chat_status" name="worknoon_chat_status" style="width: 100%; padding: 8px;">
            <option value="active" <?php selected($chat_status, 'active'); ?>><?php _e('Active', 'worknoon-chat'); ?></option>
            <option value="closed" <?php selected($chat_status, 'closed'); ?>><?php _e('Closed', 'worknoon-chat'); ?></option>
            <option value="pending" <?php selected($chat_status, 'pending'); ?>><?php _e('Pending', 'worknoon-chat'); ?></option>
        </select>
    </p>
    <?php
}

/**
 * Save meta box data
 */
function worknoon_chat_save_meta_box($post_id) {
    // Check if nonce is set and valid
    if (!isset($_POST['worknoon_chat_meta_box_nonce']) || !wp_verify_nonce($_POST['worknoon_chat_meta_box_nonce'], 'worknoon_chat_meta_box')) {
        return;
    }

    // Check if autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save conversation ID
    if (isset($_POST['worknoon_chat_conversation_id'])) {
        update_post_meta($post_id, '_worknoon_chat_conversation_id', sanitize_text_field($_POST['worknoon_chat_conversation_id']));
    }

    // Save participant IDs
    if (isset($_POST['worknoon_chat_participant_ids'])) {
        update_post_meta($post_id, '_worknoon_chat_participant_ids', sanitize_text_field($_POST['worknoon_chat_participant_ids']));
    }

    // Save chat status
    if (isset($_POST['worknoon_chat_status'])) {
        update_post_meta($post_id, '_worknoon_chat_status', sanitize_text_field($_POST['worknoon_chat_status']));
    }
}
add_action('save_post', 'worknoon_chat_save_meta_box');
