<?php
if (!defined('ABSPATH')) exit;

/** A deliberately fixed destination, not a configurable redirect or patient intake endpoint. */
function aramis_recruitment_portal_url(): string {
    return 'https://dr.homecarearamis.ir/';
}

function aramis_recruitment_cta_url(int $page_id): string {
    $page = get_post($page_id);
    if (!$page instanceof WP_Post || $page->post_type !== 'page'
        || $page->post_status !== 'publish' || $page->post_password !== ''
        || get_page_template_slug($page_id) !== 'templates/join-care-team.php'
        || is_preview() || (int) aramis_get_option('recruitment_portal_enabled') !== 1) {
        return '';
    }
    return aramis_recruitment_portal_url();
}

/** Public recruitment starts with the switchboard's existing cooperation option. */
function aramis_recruitment_switchboard(): array {
    $digits = preg_replace('/[^+0-9]/', '', (string) aramis_get_option('phone_1_tel'));
    $label = trim((string) aramis_get_option('phone_1'));
    if (!is_string($digits) || !preg_match('/^\+?[0-9]{7,16}$/D', $digits)) {
        return ['tel:+982191009331', '۰۲۱-۹۱۰۰۹۳۳۱'];
    }
    return ['tel:' . $digits, $label !== '' ? $label : $digits];
}
