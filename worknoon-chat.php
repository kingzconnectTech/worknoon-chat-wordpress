<?php
/**
 * Plugin Name: Worknoon Chat
 * Plugin URI: https://worknoon.com/chat
 * Description: Integrate Worknoon Chat into your WordPress eCommerce site.
 * Version: 1.0.0
 * Author: Worknoon
 * Author URI: https://worknoon.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: worknoon-chat
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('WORKNOON_CHAT_VERSION', '1.0.0');
define('WORKNOON_CHAT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WORKNOON_CHAT_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once WORKNOON_CHAT_PLUGIN_DIR . 'includes/custom-post-types.php';
require_once WORKNOON_CHAT_PLUGIN_DIR . 'includes/shortcodes.php';
require_once WORKNOON_CHAT_PLUGIN_DIR . 'includes/rest-api.php';
require_once WORKNOON_CHAT_PLUGIN_DIR . 'includes/admin-settings.php';

function worknoon_chat_load_textdomain() {
    load_plugin_textdomain('worknoon-chat', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'worknoon_chat_load_textdomain');

function worknoon_chat_enqueue_scripts() {
    $api_url = get_option('worknoon_chat_api_url', 'http://localhost:5000/api');
    
    wp_enqueue_style('worknoon-chat-widget', WORKNOON_CHAT_PLUGIN_URL . 'assets/css/widget.css', array(), WORKNOON_CHAT_VERSION);
    wp_enqueue_script('worknoon-chat-widget', WORKNOON_CHAT_PLUGIN_URL . 'assets/js/widget.js', array('jquery'), WORKNOON_CHAT_VERSION, true);
    
    wp_localize_script('worknoon-chat-widget', 'worknoonChat', array(
        'apiUrl' => $api_url,
        'nonce' => wp_create_nonce('worknoon_chat_nonce'),
        'ajaxUrl' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'worknoon_chat_enqueue_scripts');

function worknoon_chat_activate() {
    flush_rewrite_rules();
    if (!get_option('worknoon_chat_api_url')) {
        add_option('worknoon_chat_api_url', 'http://localhost:5000/api');
    }
}
register_activation_hook(__FILE__, 'worknoon_chat_activate');

function worknoon_chat_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'worknoon_chat_deactivate');
