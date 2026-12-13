<?php
if (!defined('ABSPATH')) {
    exit;
}

function pw_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets'));
    add_theme_support('custom-logo', array(
        'height' => 80,
        'width' => 260,
        'flex-height' => true,
        'flex-width' => true,
    ));
}
add_action('after_setup_theme', 'pw_setup');

function pw_fonts_url()
{
    $weights = array(
        'Syne' => 'wght@500;600;700;800',
        'Unbounded' => 'wght@500;600;700;800',
        'Bricolage Grotesque' => 'opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800',
        'Space Grotesk' => 'wght@500;600;700',
        'Familjen Grotesk' => 'wght@500;600;700',
        'Fraunces' => 'opsz,wght@9..144,500;9..144,600;9..144,700;9..144,800',
        'Playfair Display' => 'wght@500;600;700;800',
        'Outfit' => 'wght@400;500;600;700;800',
        'Sora' => 'wght@400;500;600;700;800',
        'Inter' => 'wght@400;500;600;700',
        'DM Sans' => 'opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700',
        'Manrope' => 'wght@400;500;600;700',
        'Plus Jakarta Sans' => 'wght@400;500;600;700',
        'Figtree' => 'wght@400;500;600;700',
    );
    $families = array_unique(array(pw_mod('font_heading'), pw_mod('font_body')));
    $parts = array();
    foreach ($families as $family) {
        if (!isset($weights[$family])) {
            continue;
        }
        $parts[] = 'family=' . str_replace(' ', '+', $family) . ':' . $weights[$family];
    }
    if (empty($parts)) {
        return '';
    }
    return 'https://fonts.googleapis.com/css2?' . implode('&', $parts) . '&display=swap';
}

function pw_asset_version($relative)
{
    $path = PW_DIR . $relative;
    return file_exists($path) ? PW_VERSION . '.' . filemtime($path) : PW_VERSION;
}

function pw_enqueue()
{
    $fonts = pw_fonts_url();
    if ('' !== $fonts) {
        wp_enqueue_style('pw-fonts', $fonts, array(), null);
    }
    wp_enqueue_style('pw-main', PW_URI . '/assets/css/main.css', array(), pw_asset_version('/assets/css/main.css'));
    wp_add_inline_style('pw-main', pw_css_variables());
    if (function_exists('pw_current_service') && '' !== pw_current_service()) {
        wp_enqueue_style('pw-service-layouts', PW_URI . '/assets/css/service-layouts.css', array('pw-main'), pw_asset_version('/assets/css/service-layouts.css'));
    }
    $site = function_exists('pw_current_site_page') ? pw_current_site_page() : '';
    $site_template = '' !== $site && pw_site_page_has_template($site);
    if ($site_template) {
        wp_enqueue_style('pw-pages', PW_URI . '/assets/css/pages.css', array('pw-main'), pw_asset_version('/assets/css/pages.css'));
    }

    wp_enqueue_script('pw-main', PW_URI . '/assets/js/main.js', array(), pw_asset_version('/assets/js/main.js'), array(
        'in_footer' => true,
        'strategy' => 'defer',
    ));
    if ($site_template && in_array($site, array('work', 'faq'), true)) {
        wp_enqueue_script('pw-pages', PW_URI . '/assets/js/pages.js', array('pw-main'), pw_asset_version('/assets/js/pages.js'), array(
            'in_footer' => true,
            'strategy' => 'defer',
        ));
    }

    if (!is_admin() && !is_customize_preview()) {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('classic-theme-styles');
        if (is_front_page() || '' !== pw_current_service() || $site_template) {
            wp_dequeue_style('global-styles');
        }
    }
}
add_action('wp_enqueue_scripts', 'pw_enqueue', 20);

function pw_resource_hints($urls, $relation)
{
    if ('preconnect' === $relation && '' !== pw_fonts_url()) {
        $urls[] = array('href' => 'https://fonts.googleapis.com');
        $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin');
    }
    return $urls;
}
add_filter('wp_resource_hints', 'pw_resource_hints', 10, 2);

function pw_head_early()
{
    echo '<meta name="theme-color" content="' . esc_attr(pw_color('color_bg')) . '">' . "\n";
    echo '<script>document.documentElement.classList.add("js");setTimeout(function(){document.documentElement.classList.add("pw-fallback")},3500);</script>' . "\n";
}
add_action('wp_head', 'pw_head_early', 0);

function pw_body_classes($classes)
{
    $map = array('fx_aurora' => 'aurora', 'fx_web' => 'web', 'fx_cursor' => 'cursor', 'fx_tilt' => 'tilt', 'fx_magnetic' => 'magnetic', 'fx_grain' => 'grain');
    foreach ($map as $key => $class) {
        if (pw_on($key)) {
            $classes[] = 'pw-fx-' . $class;
        }
    }
    $site = function_exists('pw_current_site_page') ? pw_current_site_page() : '';
    if ('' !== pw_current_service()) {
        $classes[] = 'pw-service';
        if (6 === pw_sv_variant(pw_current_service())) {
            $classes[] = 'pw-light-top';
        }
    } elseif ('' !== $site && pw_site_page_has_template($site)) {
        $classes[] = 'pw-sitepage';
        $classes[] = 'pw-sitepage--' . $site;
    } elseif (!is_front_page()) {
        $classes[] = 'pw-inner';
    }
    return $classes;
}
add_filter('body_class', 'pw_body_classes');

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_filter('the_generator', '__return_empty_string');

function pw_fallback_icons()
{
    if (has_site_icon()) {
        return;
    }
    echo '<link rel="icon" href="' . esc_url(PW_URI . '/assets/img/favicon.ico') . '" sizes="any">' . "\n";
    echo '<link rel="icon" href="' . esc_url(PW_URI . '/assets/img/favicon.svg') . '" type="image/svg+xml">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url(PW_URI . '/assets/img/apple-touch-icon.png') . '">' . "\n";
}
add_action('wp_head', 'pw_fallback_icons', 2);

function pw_strip_quote_offer($text)
{
    $sentences = preg_split('/(?<=[.!?])\s+/', trim($text));
    $keep = array();
    foreach ($sentences as $sentence) {
        if (preg_match('/\bbeat/i', $sentence) && preg_match('/\bquote/i', $sentence)) {
            continue;
        }
        $keep[] = $sentence;
    }
    return trim(implode(' ', $keep));
}

function pw_migrate_content()
{
    if (version_compare((string) get_option('pw_content_version', '0'), '2', '>=')) {
        return;
    }
    $mods = get_theme_mods();
    if (is_array($mods)) {
        foreach ($mods as $key => $value) {
            if (!is_string($key)) {
                continue;
            }
            if ('sp_show_quote' === $key || 0 === strpos($key, 'quote_') || 0 === strpos($key, 'guar_')) {
                remove_theme_mod($key);
                continue;
            }
            if ('section_order' === $key && is_string($value)) {
                $ids = array_filter(array_map('trim', explode(',', $value)), function ($id) {
                    return '' !== $id && 'quote' !== strtolower($id);
                });
                set_theme_mod($key, implode(',', $ids));
                continue;
            }
            if (!is_string($value) || !preg_match('/\bbeat/i', $value) || !preg_match('/\bquote/i', $value)) {
                continue;
            }
            $clean = pw_strip_quote_offer($value);
            if ('' === $clean) {
                remove_theme_mod($key);
            } else {
                set_theme_mod($key, $clean);
            }
        }
    }
    update_option('pw_content_version', '2', true);
}
add_action('init', 'pw_migrate_content', 1);

function pw_saved_mod_exists($key)
{
    $mods = get_theme_mods();
    return is_array($mods) && array_key_exists($key, $mods);
}

function pw_insert_lines($key, $lines, $after)
{
    if (!pw_saved_mod_exists($key)) {
        return;
    }
    $current = preg_split('/\r\n|\r|\n/', trim((string) get_theme_mod($key, '')));
    $current = array_values(array_filter(array_map('trim', $current), 'strlen'));
    $lower = array_map('strtolower', $current);
    $missing = array();
    foreach ($lines as $line) {
        if (!in_array(strtolower($line), $lower, true)) {
            $missing[] = $line;
        }
    }
    if (empty($missing)) {
        return;
    }
    $position = count($current);
    foreach ($lower as $index => $line) {
        if (strtolower($after) === $line) {
            $position = $index + 1;
            break;
        }
    }
    array_splice($current, $position, 0, $missing);
    set_theme_mod($key, implode("\n", $current));
}

function pw_migrate_ai_automation()
{
    if (version_compare((string) get_option('pw_content_version', '0'), '3', '>=')) {
        return;
    }

    pw_insert_lines('marquee_items', array('AI Integration', 'Automation', 'AI Agent Development'), 'AI Training');

    if (pw_saved_mod_exists('hero_rotating')) {
        $words = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) get_theme_mod('hero_rotating', ''))), 'strlen'));
        $has = false;
        foreach ($words as $word) {
            if (false !== stripos($word, 'AI agent')) {
                $has = true;
                break;
            }
        }
        if (!$has) {
            $position = count($words);
            foreach ($words as $index => $word) {
                if (0 === stripos($word, 'anything')) {
                    $position = $index;
                    break;
                }
            }
            array_splice($words, $position, 0, array('AI agents'));
            set_theme_mod('hero_rotating', implode("\n", $words));
        }
    }

    if (pw_saved_mod_exists('svc_9_title') && !pw_saved_mod_exists('svc_9_page')) {
        $previous = array('enable' => false, 'icon' => 'spark', 'text' => '', 'tags' => '', 'page' => '', 'more' => 'Learn more');
        foreach ($previous as $field => $value) {
            if (!pw_saved_mod_exists("svc_9_{$field}")) {
                set_theme_mod("svc_9_{$field}", $value);
            }
        }
    }

    $slot = 0;
    for ($n = 1; $n <= 9; $n++) {
        if ('automation' === pw_mod("svc_{$n}_page") && '' !== pw_text("svc_{$n}_title")) {
            $slot = $n;
            if (!pw_saved_mod_exists("svc_{$n}_title") && !pw_on("svc_{$n}_enable")) {
                set_theme_mod("svc_{$n}_enable", true);
            }
            break;
        }
    }
    if (!$slot) {
        for ($n = 1; $n <= 9; $n++) {
            if ('' === pw_text("svc_{$n}_title")) {
                set_theme_mod("svc_{$n}_enable", true);
                set_theme_mod("svc_{$n}_icon", 'zap');
                set_theme_mod("svc_{$n}_title", 'AI Integration and Automation');
                set_theme_mod("svc_{$n}_text", 'AI integrations, business automation and custom AI agents that answer customers, process documents and take repetitive work off your team.');
                set_theme_mod("svc_{$n}_tags", 'AI integration, Automation, AI agents');
                set_theme_mod("svc_{$n}_page", 'automation');
                set_theme_mod("svc_{$n}_more", 'AI integration and automation in Pretoria');
                break;
            }
        }
    }

    if (pw_saved_mod_exists('faq_7_q') && !pw_saved_mod_exists('faq_7_a')) {
        set_theme_mod('faq_7_a', '');
    }

    $has_faq = false;
    for ($n = 1; $n <= 8; $n++) {
        if (false !== stripos(pw_text("faq_{$n}_q"), 'AI agent')) {
            $has_faq = true;
            break;
        }
    }
    if (!$has_faq) {
        for ($n = 1; $n <= 8; $n++) {
            if ('' === pw_text("faq_{$n}_q")) {
                set_theme_mod("faq_{$n}_q", 'Do you build AI agents and automations?');
                set_theme_mod("faq_{$n}_a", 'Yes. We integrate AI into the systems you already use, automate repetitive work and develop custom AI agents that answer customers, process documents and complete tasks for your team.');
                break;
            }
        }
    }

    $old_footer = 'Web design, web development, software, mobile apps, digital marketing, hosting and cyber security by AI engineers in Pretoria, South Africa.';
    if (pw_saved_mod_exists('footer_text') && $old_footer === trim((string) get_theme_mod('footer_text', ''))) {
        remove_theme_mod('footer_text');
    }

    update_option('pw_content_version', '3', true);
}
add_action('init', 'pw_migrate_ai_automation', 2);

function pw_link_home_card($page, $card)
{
    for ($n = 1; $n <= 9; $n++) {
        if ($page === pw_mod("svc_{$n}_page") && '' !== pw_text("svc_{$n}_title")) {
            if (!pw_saved_mod_exists("svc_{$n}_title") && !pw_on("svc_{$n}_enable")) {
                set_theme_mod("svc_{$n}_enable", true);
            }
            return;
        }
    }
    if (!empty($card['match'])) {
        for ($n = 1; $n <= 9; $n++) {
            if ('' === pw_mod("svc_{$n}_page") && false !== stripos(pw_text("svc_{$n}_title"), $card['match'])) {
                set_theme_mod("svc_{$n}_page", $page);
                $more = pw_text("svc_{$n}_more");
                if ('' === $more || 'Learn more' === $more) {
                    set_theme_mod("svc_{$n}_more", $card['more']);
                }
                return;
            }
        }
    }
    for ($n = 1; $n <= 9; $n++) {
        if ('' === pw_text("svc_{$n}_title")) {
            set_theme_mod("svc_{$n}_enable", true);
            set_theme_mod("svc_{$n}_icon", $card['icon']);
            set_theme_mod("svc_{$n}_title", $card['title']);
            set_theme_mod("svc_{$n}_text", $card['text']);
            set_theme_mod("svc_{$n}_tags", $card['tags']);
            set_theme_mod("svc_{$n}_page", $page);
            set_theme_mod("svc_{$n}_more", $card['more']);
            return;
        }
    }
}

function pw_migrate_ai_development()
{
    if (version_compare((string) get_option('pw_content_version', '0'), '4', '>=')) {
        return;
    }

    pw_insert_lines('marquee_items', array('AI Development', 'API Development', 'Rust Applications'), 'AI Agent Development');

    $old_title = 'AI Integration and Automation Pretoria | AI Agent Development';
    if (pw_saved_mod_exists('sp_automation_seo_title') && $old_title === trim((string) get_theme_mod('sp_automation_seo_title', ''))) {
        remove_theme_mod('sp_automation_seo_title');
    }

    if (pw_saved_mod_exists('svc_8_title') && !pw_saved_mod_exists('svc_8_page')) {
        $previous = array('enable' => false, 'icon' => 'cpu', 'text' => '', 'tags' => '', 'page' => '', 'more' => 'Learn more');
        foreach ($previous as $field => $value) {
            if (!pw_saved_mod_exists("svc_8_{$field}")) {
                set_theme_mod("svc_8_{$field}", $value);
            }
        }
    }

    if (!pw_saved_mod_exists('svc_7_page') && false === stripos(pw_text('svc_7_title'), 'cyber')) {
        set_theme_mod('svc_7_page', '');
        if (!pw_saved_mod_exists('svc_7_more')) {
            set_theme_mod('svc_7_more', 'Learn more');
        }
    }

    pw_link_home_card('security', array(
        'match' => 'cyber',
        'icon' => 'shield',
        'title' => 'Cyber Security',
        'text' => 'Security audits, hardening, SSL, firewalls and malware protection. We think like attackers so you do not have to.',
        'tags' => 'Audits, Hardening, Protection',
        'more' => 'AI cyber security in Pretoria',
    ));

    pw_link_home_card('development', array(
        'match' => '',
        'icon' => 'cpu',
        'title' => 'AI Development',
        'text' => 'AI agents, custom AI applications, API development, web applications and advanced Rust applications built by AI engineers.',
        'tags' => 'AI agents, APIs, Rust',
        'more' => 'AI development in Pretoria',
    ));

    update_option('pw_content_version', '4', true);
}
add_action('init', 'pw_migrate_ai_development', 3);

function pw_migrate_web_design_page()
{
    if (version_compare((string) get_option('pw_content_version', '0'), '5', '>=')) {
        return;
    }

    if (pw_saved_mod_exists('footer_home_service') && 'Web design Pretoria' === trim((string) get_theme_mod('footer_home_service', ''))) {
        remove_theme_mod('footer_home_service');
    }

    if (pw_saved_mod_exists('sp_home_title') && 'Web design in Pretoria' === trim((string) get_theme_mod('sp_home_title', ''))) {
        remove_theme_mod('sp_home_title');
    }

    if (!pw_saved_mod_exists('svc_1_page') && false === stripos(pw_text('svc_1_title'), 'web design')) {
        set_theme_mod('svc_1_page', '');
        if (!pw_saved_mod_exists('svc_1_more')) {
            set_theme_mod('svc_1_more', 'Learn more');
        }
    }

    pw_link_home_card('webdesign', array(
        'match' => 'web design',
        'icon' => 'design',
        'title' => 'Web Design',
        'text' => 'Pretoria web design that turns visitors into customers. Custom layouts, strong branding and pages that look and feel amazing on every screen.',
        'tags' => 'UI and UX, Branding, Responsive',
        'more' => 'Web design in Pretoria',
    ));

    update_option('pw_content_version', '5', true);
}
add_action('init', 'pw_migrate_web_design_page', 4);
