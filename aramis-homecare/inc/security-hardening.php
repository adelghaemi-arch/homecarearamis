<?php
/**
 * Security hardening for Aramis Homecare theme.
 * - Block public REST user enumeration
 * - Redirect unauthenticated ?author= probes
 */
if (!defined('ABSPATH')) {
    exit;
}

add_filter('rest_endpoints', function ($endpoints) {
    if (!is_user_logged_in() || !current_user_can('list_users')) {
        unset($endpoints['/wp/v2/users']);
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

add_action('init', function () {
    if (isset($_GET['author']) && !is_admin() && !is_user_logged_in()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 0);
