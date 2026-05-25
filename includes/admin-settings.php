<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu page for plugin settings
 */
function worknoon_chat_add_admin_menu() {
    add_options_page(
        __('Worknoon Chat Settings', 'worknoon-chat'),
        __('Worknoon Chat', 'worknoon-chat'),
        'manage_options',
        'worknoon-chat-settings',
        'worknoon_chat_render_settings_page'
    );
}
add_action('admin_menu', 'worknoon_chat_add_admin_menu');

/**
 * Register plugin settings, sections and fields
 */
function worknoon_chat_register_settings() {
    register_setting('worknoon_chat_settings_group', 'worknoon_chat_api_url', array(
        'type' => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default' => 'http://localhost:5000/api'
    ));
    register_setting('worknoon_chat_settings_group', 'worknoon_chat_admin_email', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_email',
        'default' => ''
    ));
    register_setting('worknoon_chat_settings_group', 'worknoon_chat_admin_password', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => ''
    ));
    register_setting('worknoon_chat_settings_group', 'worknoon_chat_api_key', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => ''
    ));

    add_settings_section(
        'worknoon_chat_main_section',
        __('API & Admin Configuration', 'worknoon-chat'),
        'worknoon_chat_render_main_section',
        'worknoon_chat_settings_group'
    );

    add_settings_field(
        'worknoon_chat_api_url',
        __('API URL', 'worknoon-chat'),
        'worknoon_chat_render_api_url_field',
        'worknoon_chat_settings_group',
        'worknoon_chat_main_section'
    );

    add_settings_field(
        'worknoon_chat_admin_email',
        __('Admin Email', 'worknoon-chat'),
        'worknoon_chat_render_admin_email_field',
        'worknoon_chat_settings_group',
        'worknoon_chat_main_section'
    );

    add_settings_field(
        'worknoon_chat_admin_password',
        __('Admin Password', 'worknoon-chat'),
        'worknoon_chat_render_admin_password_field',
        'worknoon_chat_settings_group',
        'worknoon_chat_main_section'
    );

    add_settings_field(
        'worknoon_chat_api_key',
        __('API Key (optional)', 'worknoon-chat'),
        'worknoon_chat_render_api_key_field',
        'worknoon_chat_settings_group',
        'worknoon_chat_main_section'
    );
}
add_action('admin_init', 'worknoon_chat_register_settings');

/**
 * Render main settings section
 */
function worknoon_chat_render_main_section() {
    echo '<p>' . esc_html__('Configure your Worknoon Chat backend connection and admin credentials.', 'worknoon-chat') . '</p>';
}

/**
 * Render API URL field
 */
function worknoon_chat_render_api_url_field() {
    $api_url = get_option('worknoon_chat_api_url', 'http://localhost:5000/api');
    ?>
    <input 
        type="url" 
        id="worknoon_chat_api_url" 
        name="worknoon_chat_api_url" 
        value="<?php echo esc_attr($api_url); ?>" 
        class="regular-text"
        required
    />
    <p class="description"><?php esc_html_e('URL of your Worknoon Chat backend API', 'worknoon-chat'); ?></p>
    <?php
}

/**
 * Render Admin Email field
 */
function worknoon_chat_render_admin_email_field() {
    $admin_email = get_option('worknoon_chat_admin_email', '');
    ?>
    <input 
        type="email" 
        id="worknoon_chat_admin_email" 
        name="worknoon_chat_admin_email" 
        value="<?php echo esc_attr($admin_email); ?>" 
        class="regular-text"
        required
    />
    <p class="description"><?php esc_html_e('Worknoon Chat admin email for proxy authentication', 'worknoon-chat'); ?></p>
    <?php
}

/**
 * Render Admin Password field
 */
function worknoon_chat_render_admin_password_field() {
    $admin_password = get_option('worknoon_chat_admin_password', '');
    ?>
    <input 
        type="password" 
        id="worknoon_chat_admin_password" 
        name="worknoon_chat_admin_password" 
        value="<?php echo esc_attr($admin_password); ?>" 
        class="regular-text"
        required
    />
    <p class="description"><?php esc_html_e('Worknoon Chat admin password for proxy authentication', 'worknoon-chat'); ?></p>
    <?php
}

/**
 * Render API Key field
 */
function worknoon_chat_render_api_key_field() {
    $api_key = get_option('worknoon_chat_api_key', '');
    ?>
    <input 
        type="password" 
        id="worknoon_chat_api_key" 
        name="worknoon_chat_api_key" 
        value="<?php echo esc_attr($api_key); ?>" 
        class="regular-text"
    />
    <p class="description"><?php esc_html_e('API key for secure communication with the backend', 'worknoon-chat'); ?></p>
    <?php
}

/**
 * Render the settings page
 */
function worknoon_chat_render_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('worknoon_chat_settings_group');
            do_settings_sections('worknoon_chat_settings_group');
            submit_button();
            ?>
        </form>
        
        <div style="margin-top: 30px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; border-radius: 4px;">
            <h3 style="margin-top:0;"><?php esc_html_e('Shortcode Usage', 'worknoon-chat'); ?></h3>
            <p><?php esc_html_e('To add the chat widget to any post or page, use this shortcode:', 'worknoon-chat'); ?></p>
            <code style="display:block; padding:10px; background:#f0f0f1; margin:10px 0;"><?php echo esc_html('[worknoon_chat_widget]'); ?></code>
            <p><?php esc_html_e('Available attributes:', 'worknoon-chat'); ?></p>
            <ul style="list-style-type:disc; margin-left:20px;">
                <li><code><?php echo esc_html('title'); ?></code> - <?php esc_html_e('Widget header title (default: "Chat with us!")', 'worknoon-chat'); ?></li>
                <li><code><?php echo esc_html('button_text'); ?></code> - <?php esc_html_e('Chat button text (default: "Chat Now")', 'worknoon-chat'); ?></li>
                <li><code><?php echo esc_html('recipient_type'); ?></code> - <?php esc_html_e('Recipient type: agent, merchant, designer (default: "agent")', 'worknoon-chat'); ?></li>
                <li><code><?php echo esc_html('show_button'); ?></code> - <?php esc_html_e('Show floating button (true/false, default: "true")', 'worknoon-chat'); ?></li>
            </ul>
        </div>
    </div>
    <?php
}
