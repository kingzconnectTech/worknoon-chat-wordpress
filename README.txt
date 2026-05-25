=== Worknoon Chat ===
Contributors: worknoon
Tags: chat, ecommerce, support, live-chat
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Integrate Worknoon Chat into your WordPress eCommerce site!

== Description ==

Worknoon Chat is a complete chat integration plugin for WordPress that allows you to add a beautiful, modern chat widget to your eCommerce site.

### Features:

1. **Custom Post Type: Chat Session** - Store chat sessions locally in WordPress
2. **Chat Widget Shortcode** - Embed the chat widget anywhere using `[worknoon_chat_widget]`
3. **WordPress REST API Integration** - Custom endpoints for managing chat sessions
4. **Admin Settings Page** - Configure your Worknoon Chat API URL and API key
5. **Responsive Design** - Beautiful widget that works on all screen sizes

== Installation ==

1. Upload the `worknoon-chat-wordpress-plugin` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings > Worknoon Chat to configure your API settings
4. Use the `[worknoon_chat_widget]` shortcode to add the chat widget to any post or page

== Frequently Asked Questions ==

= How do I add the chat widget to my site? =

Use the shortcode `[worknoon_chat_widget]` anywhere you want the widget to appear!

= Can I customize the widget? =

Yes! The shortcode supports several attributes:
- `title` - Widget header title
- `button_text` - Floating button text
- `recipient_type` - Recipient type (agent/merchant/designer)
- `show_button` - Show/hide the floating button (true/false)

= What are the REST API endpoints? =

The plugin provides these custom REST endpoints:
- `POST /wp-json/worknoon-chat/v1/session` - Create a new chat session
- `GET /wp-json/worknoon-chat/v1/session/{id}` - Get a chat session
- `POST /wp-json/worknoon-chat/v1/message` - Send a message to the backend

== Screenshots ==

1. Chat widget floating button
2. Chat window in action
3. Admin settings page

== Changelog ==

= 1.0.0 =
* Initial release
