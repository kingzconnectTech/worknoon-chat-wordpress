<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get auth token from Worknoon backend using stored admin credentials
 */
function worknoon_chat_get_auth_token() {
    static $token = null;
    if ($token) return $token;

    $api_url = get_option('worknoon_chat_api_url', 'http://localhost:5000/api');
    $admin_email = get_option('worknoon_chat_admin_email', '');
    $admin_password = get_option('worknoon_chat_admin_password', '');

    if (empty($admin_email) || empty($admin_password)) {
        return null;
    }

    $response = wp_remote_post($api_url . '/auth/login', array(
        'headers' => array('Content-Type' => 'application/json'),
        'body' => json_encode(array('email' => $admin_email, 'password' => $admin_password)),
        'timeout' => 30,
    ));

    if (is_wp_error($response)) {
        return null;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (isset($body['data']['token'])) {
        $token = $body['data']['token'];
        return $token;
    }

    return null;
}

/**
 * Register WordPress REST API endpoints for Worknoon Chat
 */
function worknoon_chat_register_rest_routes() {
    register_rest_route('worknoon-chat/v1', '/session', array(
        'methods' => 'POST',
        'callback' => 'worknoon_chat_create_session',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('worknoon-chat/v1', '/session/(?P<id>\d+)', array(
        'methods' => 'GET',
        'callback' => 'worknoon_chat_get_session',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('worknoon-chat/v1', '/proxy/(?P<path>.*)', array(
        'methods' => array('GET', 'POST', 'PUT', 'DELETE'),
        'callback' => 'worknoon_chat_proxy_request',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'worknoon_chat_register_rest_routes');

/**
 * Create a new chat session
 */
function worknoon_chat_create_session($request) {
    $params = $request->get_json_params();
    
    $post_id = wp_insert_post(array(
        'post_title'   => isset($params['title']) ? sanitize_text_field($params['title']) : __('Chat Session', 'worknoon-chat'),
        'post_type'    => 'worknoon_chat',
        'post_status'  => 'publish',
        'post_content' => isset($params['content']) ? sanitize_textarea_field($params['content']) : '',
    ));

    if (is_wp_error($post_id)) {
        return new WP_Error('create_session_failed', __('Failed to create chat session', 'worknoon-chat'), array('status' => 500));
    }

    if (isset($params['conversation_id'])) {
        update_post_meta($post_id, '_worknoon_chat_conversation_id', sanitize_text_field($params['conversation_id']));
    }
    if (isset($params['participant_ids'])) {
        update_post_meta($post_id, '_worknoon_chat_participant_ids', sanitize_text_field($params['participant_ids']));
    }
    update_post_meta($post_id, '_worknoon_chat_status', 'active');

    return rest_ensure_response(array(
        'success' => true,
        'session_id' => $post_id,
        'message' => __('Chat session created successfully', 'worknoon-chat'),
    ));
}

/**
 * Get a chat session
 */
function worknoon_chat_get_session($request) {
    $post_id = $request->get_param('id');
    $post = get_post($post_id);

    if (!$post || $post->post_type !== 'worknoon_chat') {
        return new WP_Error('session_not_found', __('Chat session not found', 'worknoon-chat'), array('status' => 404));
    }

    $conversation_id = get_post_meta($post_id, '_worknoon_chat_conversation_id', true);
    $participant_ids = get_post_meta($post_id, '_worknoon_chat_participant_ids', true);
    $chat_status = get_post_meta($post_id, '_worknoon_chat_status', true);

    return rest_ensure_response(array(
        'success' => true,
        'session' => array(
            'id' => $post_id,
            'title' => $post->post_title,
            'content' => $post->post_content,
            'conversation_id' => $conversation_id,
            'participant_ids' => $participant_ids,
            'status' => $chat_status,
            'created_at' => get_the_date('c', $post_id),
            'updated_at' => get_the_modified_date('c', $post_id),
        ),
    ));
}

/**
 * Proxy request to Worknoon Chat backend
 */
function worknoon_chat_proxy_request($request) {
    $api_url = get_option('worknoon_chat_api_url', 'http://localhost:5000/api');
    $path = $request->get_param('path');
    $method = $request->get_method();
    $params = $request->get_params();
    $body = $request->get_json_params() ?: array();
    
    $url = trailingslashit($api_url) . ltrim($path, '/');
    
    $args = array(
        'method' => $method,
        'headers' => array(
            'Content-Type' => 'application/json',
        ),
        'timeout' => 30,
    );

    $token = worknoon_chat_get_auth_token();
    if ($token) {
        $args['headers']['Authorization'] = 'Bearer ' . $token;
    }

    if ($method !== 'GET' && !empty($body)) {
        $args['body'] = json_encode($body);
    }

    if (!empty($params) && $method === 'GET') {
        $url = add_query_arg($params, $url);
    }

    $response = wp_remote_request($url, $args);

    if (is_wp_error($response)) {
        return new WP_Error('proxy_error', $response->get_error_message(), array('status' => 500));
    }

    $response_code = wp_remote_retrieve_response_code($response);
    $response_body = wp_remote_retrieve_body($response);
    $response_headers = wp_remote_retrieve_headers($response);

    $data = json_decode($response_body, true);
    return new WP_REST_Response($data, $response_code);
}
