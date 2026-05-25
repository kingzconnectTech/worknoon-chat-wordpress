<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Chat Widget Shortcode
 */
function worknoon_chat_register_shortcodes() {
    add_shortcode('worknoon_chat_widget', 'worknoon_chat_render_widget');
}
add_action('init', 'worknoon_chat_register_shortcodes');

/**
 * Render the Chat Widget
 */
function worknoon_chat_render_widget($atts) {
    // Extract attributes
    $atts = shortcode_atts(array(
        'title' => __('Chat with us!', 'worknoon-chat'),
        'button_text' => __('Chat Now', 'worknoon-chat'),
        'recipient_type' => 'agent',
        'show_button' => 'true',
    ), $atts, 'worknoon_chat_widget');

    // Start output buffering
    ob_start();
    ?>
    <div id="worknoon-chat-widget-container" class="worknoon-chat-widget">
        <?php if ($atts['show_button'] === 'true'): ?>
            <button id="worknoon-chat-toggle" class="worknoon-chat-toggle">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <?php echo esc_html($atts['button_text']); ?>
            </button>
        <?php endif; ?>
        
        <div id="worknoon-chat-window" class="worknoon-chat-window" style="display: none;">
            <div class="worknoon-chat-header">
                <h3 class="worknoon-chat-title"><?php echo esc_html($atts['title']); ?></h3>
                <button id="worknoon-chat-close" class="worknoon-chat-close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="worknoon-chat-body" id="worknoon-chat-messages">
                <div class="worknoon-chat-message worknoon-chat-message-bot">
                    <p><?php esc_html_e('Hello! How can we help you today?', 'worknoon-chat'); ?></p>
                </div>
            </div>
            <div class="worknoon-chat-footer">
                <input type="text" id="worknoon-chat-input" class="worknoon-chat-input" placeholder="<?php esc_attr_e('Type your message...', 'worknoon-chat'); ?>" />
                <button id="worknoon-chat-send" class="worknoon-chat-send">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <?php
    // Return the buffered content
    return ob_get_clean();
}
