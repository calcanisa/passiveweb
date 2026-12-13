<?php
if (!defined('ABSPATH')) {
    exit;
}
$pw_key = pw_current_service();
if ('' === $pw_key) {
    require get_template_directory() . '/page.php';
    return;
}
$pw_ctx = pw_sv_context($pw_key);
get_header();
pw_sv_hero($pw_ctx);
pw_sv_extra($pw_ctx);
pw_sv_intro($pw_ctx);
pw_sv_features($pw_ctx);
pw_sv_why($pw_ctx);
pw_sv_process($pw_ctx);
pw_sv_faq($pw_ctx);
pw_sv_related($pw_ctx);
get_template_part('template-parts/section', 'contact', array(
    'title_key' => $pw_ctx['p'] . 'contact_title',
    'text_key' => $pw_ctx['p'] . 'contact_text',
));
get_footer();
