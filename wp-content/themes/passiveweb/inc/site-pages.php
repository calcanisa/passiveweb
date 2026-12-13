<?php
if (!defined('ABSPATH')) {
    exit;
}

define('PW_SITE_PAGES_VERSION', '1');

function pw_site_page_config()
{
    return array(
        'about' => array('slug' => 'about-us', 'page_title' => 'About Us', 'template' => 'site-about.php', 'section' => 'pw_pg_about'),
        'work' => array('slug' => 'our-work', 'page_title' => 'Our Work', 'template' => 'site-work.php', 'section' => 'pw_pg_work'),
        'faq' => array('slug' => 'faq', 'page_title' => 'FAQ', 'template' => 'site-faq.php', 'section' => 'pw_pg_faq'),
        'terms' => array('slug' => 'terms-and-conditions', 'page_title' => 'Terms and Conditions', 'template' => '', 'section' => 'pw_pg_legal'),
        'privacy' => array('slug' => 'privacy-policy', 'page_title' => 'Privacy Policy', 'template' => '', 'section' => 'pw_pg_legal'),
    );
}

function pw_site_page_keys()
{
    return array_keys(pw_site_page_config());
}

function pw_pg_key($key, $field)
{
    return 'pg_' . $key . '_' . $field;
}

function pw_pg_text($key, $field)
{
    return pw_text(pw_pg_key($key, $field));
}

function pw_pg_e($key, $field)
{
    echo esc_html(pw_pg_text($key, $field));
}

function pw_site_page_id($key)
{
    if (!in_array($key, pw_site_page_keys(), true)) {
        return 0;
    }
    $id = absint(pw_mod(pw_pg_key($key, 'page')));
    if (!$id || 'page' !== get_post_type($id) || 'publish' !== get_post_status($id)) {
        return 0;
    }
    return $id;
}

function pw_site_page_url($key)
{
    $id = pw_site_page_id($key);
    return $id ? (string) get_permalink($id) : '';
}

function pw_current_site_page()
{
    if (!is_page()) {
        return '';
    }
    $current = (int) get_queried_object_id();
    if (!$current) {
        return '';
    }
    foreach (pw_site_page_keys() as $key) {
        if (pw_site_page_id($key) === $current) {
            return $key;
        }
    }
    return '';
}

function pw_site_page_has_template($key)
{
    $config = pw_site_page_config();
    return isset($config[$key]) && '' !== $config[$key]['template'];
}

function pw_site_page_template($template)
{
    $key = pw_current_site_page();
    if ('' === $key || !pw_site_page_has_template($key)) {
        return $template;
    }
    $config = pw_site_page_config();
    $located = locate_template($config[$key]['template']);
    return '' !== $located ? $located : $template;
}
add_filter('template_include', 'pw_site_page_template', 21);

function pw_about_defaults()
{
    return array(
        'seo_title' => 'About Passive Web | AI Engineers in Pretoria',
        'seo_desc' => 'Meet Passive Web, a new team of AI engineers and web developers in Pretoria bringing more than 25 years of experience to websites, apps and AI.',
        'hero_eyebrow' => 'About Passive Web',
        'hero_title' => 'More than 25 years of experience,',
        'hero_highlight' => 'now catching dreams',
        'hero_text' => 'Passive Web is a new team of web developers and AI engineers in Pretoria. We may be new, but we bring more than 25 years of experience designing, building, hosting and marketing websites, apps and software for businesses in South Africa and around the world. You stay passive. We handle everything.',
        'stats' => array(
            array('25+', 'years of experience we bring to your project'),
            array('7', 'services under one roof'),
            array('100%', 'satisfaction or the charge is R0'),
            array('1', 'team from first idea to launch day'),
        ),
        'story_eyebrow' => 'Our story',
        'story_title' => 'From a few static pages to AI engineering',
        'story' => array(
            array('Where it started', 'We built our first websites when the web was still young, back when a business site was a few static pages and a phone number. We fell in love with turning an idea into something real that people can use, and we have been doing it ever since.'),
            array('How we grew', 'Over the years the work grew from websites to online stores, web applications, mobile apps, hosting and security. We have worked for local businesses in Pretoria and for clients overseas, and every project taught us something new about what makes a business succeed online.'),
            array('Where we are now', 'Today we are AI engineers as much as web developers. We use AI every day to design, build and test faster, and we help businesses put AI to work through training, automation and custom AI agents. The tools changed. The promise did not: we build it right, and we only hand it over once it works.'),
            array('', ''),
        ),
        'caps_eyebrow' => 'What we can do',
        'caps_title' => 'Everything your business needs online',
        'caps_extra_title' => 'Plus everything in between',
        'caps_extra_text' => 'Business, domain and payment gateway registration, branding and marketing.',
        'clients_eyebrow' => 'Who we work with',
        'clients_title' => 'Clients who trust us',
        'clients_kinds' => 'Startups, Small businesses, Online stores, Corporates, Non-profits, Personal brands',
        'values_eyebrow' => 'Our values',
        'values_title' => 'What we stand for',
        'values' => array(
            array('shield', 'Integrity', 'We do what we say, even when nobody is watching.'),
            array('heart', 'Honesty', 'Clear advice and clear quotes, never jargon or hidden costs.'),
            array('card', 'Value for money', 'Top quality work at a price that makes sense for your business.'),
            array('check', 'Client satisfaction', 'Not happy with the work? The charge is R0. Simple as that.'),
            array('target', 'Security first', 'We think like attackers so your business and your customers stay safe.'),
            array('spark', 'Always learning', 'New tools every year, so you always get the best of today, not yesterday.'),
        ),
        'contact_title' => 'Let us catch your dream',
        'contact_text' => 'Tell us what you need. We reply quickly with a clear plan and a clear written quote.',
    );
}

function pw_faq_page_defaults()
{
    return array(
        'seo_title' => 'Web Design FAQ Pretoria | Passive Web Help Centre',
        'seo_desc' => 'Answers about web design, apps, hosting, AI and security in Pretoria. Find out how Passive Web works and why expensive web design is a thing of the past.',
        'hero_eyebrow' => 'FAQ and help',
        'hero_title' => 'Questions,',
        'hero_highlight' => 'answered',
        'hero_text' => 'Everything you want to know about working with us, how our services work and how to get help with your website, app or hosting.',
        'search_label' => 'Search the questions',
        'search_placeholder' => 'Search questions, for example hosting or price',
        'search_empty' => 'No questions match your search. Ask us directly and a real person will reply.',
        'why_eyebrow' => 'Why Passive Web',
        'why_title' => 'Expensive web design is',
        'why_highlight' => 'a thing of the past',
        'old_title' => 'The old way',
        'old_points' => "Big agency fees and long, confusing quotes\nMonths of waiting before anything goes live\nExtra costs for hosting, updates and fixes\nYou chase them every time you need a change",
        'new_title' => 'The Passive Web way',
        'new_points' => "A clear written quote, with no hidden costs\nAI speeds up the build without cutting corners\nHosting and maintenance free for a limited period\n100% satisfaction or the charge is R0",
        'topics_label' => 'Help topics',
        'stuck_title' => 'Still stuck?',
        'stuck_text' => 'Ask us anything. A real person replies, usually the same day.',
        'stuck_btn' => 'Ask a question',
        'stuck_wa' => 'WhatsApp us',
        'contact_title' => 'Ask us anything',
        'contact_text' => 'Did not find your answer? Tell us what you need and we will reply with clear advice and a clear written quote.',
        'topics' => array(
            array('briefcase', 'Getting started', array(
                array('What do you need from me to get started?', 'Just tell us what you want to achieve. We ask the right questions, then send a plan and a clear written quote. If you have a logo, pictures or content, great. If not, we can help with those too.'),
                array('How do I get a quote?', 'Fill in the form at the bottom of any page or email us. Tell us what you need and we reply with a plan and a clear written quote.'),
                array('What happens after I accept the quote?', 'We follow four steps: Dream, Design, Build, and Launch and grow. You approve every screen before we build, and we only hand over once everything works perfectly.'),
                array('Can you register my business, domain and payment gateway?', 'Yes. We handle business registration, domain registration and payment gateway account registration for you, so you can start trading online without the admin headache.'),
                array('Do you only work with clients in Pretoria?', 'We are based in Pretoria and work with clients in Centurion, Midrand, Johannesburg, across Gauteng, all over South Africa and beyond.'),
                array('', ''),
            )),
            array('card', 'Pricing and payments', array(
                array('How much does web design in Pretoria cost?', 'Every project is different, so we quote on exactly what you need. Send us your brief and we will give you a clear written quote.'),
                array('Are there any hidden costs?', 'No. Everything is in your written quote. If something changes along the way, we tell you and quote it before we do the work.'),
                array('What if I am not happy with the work?', 'We offer 100% satisfaction or the charge is R0. If you are not happy with the work, you do not pay for it.'),
                array('Why is Passive Web more affordable than big agencies?', 'We use AI to speed up design, development and testing, so the work takes fewer hours without cutting corners. You pay for results, not for slow, manual work.'),
                array('', ''),
                array('', ''),
            )),
            array('server', 'Hosting and email', array(
                array('Is the hosting and maintenance really free?', 'Yes, hosting and maintenance are free for a limited period after your website launches. We explain the exact period in your quote, with no hidden costs.'),
                array('Do you register domains and set up email?', 'Yes. We register your domain, set up business email and connect everything, so you do not have to deal with any of the technical setup.'),
                array('Can you move my existing website to your hosting?', 'Yes. We move your website and its data for you, check that everything works and let you know about any problems we find along the way.'),
                array('Do you host WordPress websites?', 'Yes. We host and maintain WordPress websites as well as custom websites and web applications.'),
                array('What happens if my website goes down?', 'We keep backups and look after your website, so if something goes wrong we restore it and get you back online as quickly as possible.'),
                array('', ''),
            )),
            array('wrench', 'After launch', array(
                array('Can I update the website myself?', 'Yes. We can build on WordPress so you can change text, pictures and pages yourself, and we show you how. Or we can handle every update for you.'),
                array('Who looks after my website after it launches?', 'We do. We host, maintain and market your website, and we stay with you to help it grow.'),
                array('Will my website show up on Google?', 'Every site we build follows technical SEO best practice, with fast loading, clean structure, schema markup and content written around what your customers search for. No one can promise the number one spot, but we build every site to compete for it.'),
                array('Do you redesign existing websites?', 'Yes. We can redesign your current site, move your content across and improve its speed, security and SEO without losing what already works.'),
                array('', ''),
                array('', ''),
            )),
            array('cpu', 'AI services', array(
                array('Do you offer AI training for businesses?', 'Yes. We train business owners, teams and individuals to use AI tools to save time, create content and grow their business, safely and practically.'),
                array('Do you build AI agents and automations?', 'Yes. We integrate AI into the systems you already use, automate repetitive work and develop custom AI agents that answer customers, process documents and complete tasks for your team.'),
                array('What is the difference between an AI agent and a chatbot?', 'A chatbot answers questions. An AI agent understands a goal and completes the steps to reach it, using your tools and data. It can look things up, update records, send messages and hand over to a person when needed.'),
                array('Can AI work with the software we already use?', 'Usually, yes. We integrate AI with websites, email, CRMs, accounting packages, spreadsheets and custom systems through their APIs. If a system has no API, we find the safest way to connect it.'),
                array('', ''),
                array('', ''),
            )),
            array('shield', 'Security', array(
                array('How do you keep my website secure?', 'SSL, hardening and backups come standard with every site we build, and the developers who look after your site handle updates and security for you.'),
                array('What is penetration testing?', 'A penetration test is a controlled attack on your systems, done with your written permission, to find weaknesses before real attackers do. You get a clear report ranked by risk, with steps to fix each problem.'),
                array('Our website was hacked. Can you help?', 'Yes. We clean up the damage, find out how the attacker got in, close the gap and harden your site so it does not happen again.'),
                array('Can you secure our AI chatbots and agents?', 'Yes. We test AI chatbots, agents and integrations for prompt injection, data leaks and misuse, then limit each one to the data and actions its job needs.'),
                array('', ''),
                array('', ''),
            )),
        ),
    );
}

function pw_work_page_defaults()
{
    return array(
        'seo_title' => 'Our Work | Websites and Apps Built in Pretoria | Passive Web',
        'seo_desc' => 'See websites, apps and platforms built by Passive Web in Pretoria. Click any project for more pictures, what we built and a link to the live site.',
        'hero_eyebrow' => 'Our work',
        'hero_title' => 'Websites, apps and',
        'hero_highlight' => 'platforms we built',
        'hero_text' => 'Real projects for real businesses. Click any project to see more pictures, what we built and the results.',
        'filter_label' => 'Filter projects',
        'filter_all' => 'All projects',
        'view_text' => 'View project',
        'photos_text' => 'photos',
        'empty_text' => 'Our latest projects are on their way. Check back soon, or tell us about yours.',
        'process_btn_text' => 'Start my project',
        'process_btn_link' => '#contact',
        'contact_title' => 'Let us build yours next',
        'contact_text' => 'Tell us what you need. We reply quickly with a clear plan and a clear written quote.',
    );
}

function pw_site_page_sections()
{
    $icons = pw_icon_choices();
    $page_field = function ($label) {
        return pw_f('page', $label, 0, array('description' => 'Created for you automatically. Choose another page here to move it.'));
    };
    $sections = array();

    $a = pw_about_defaults();
    $f = array(
        'pg_about_page' => $page_field('Page that shows About Us'),
        'pg_about_seo_title' => pw_f('text', 'Google search title', $a['seo_title'], array('description' => 'Keep it under 60 characters.')),
        'pg_about_seo_desc' => pw_f('textarea', 'Google search description', $a['seo_desc'], array('description' => 'Keep it under 160 characters.')),
        'pg_about_hero_eyebrow' => pw_f('text', 'Hero: small label', $a['hero_eyebrow']),
        'pg_about_hero_title' => pw_f('text', 'Hero: heading line 1', $a['hero_title']),
        'pg_about_hero_highlight' => pw_f('text', 'Hero: heading line 2 (gradient)', $a['hero_highlight']),
        'pg_about_hero_text' => pw_f('textarea', 'Hero: intro paragraph', $a['hero_text']),
    );
    foreach ($a['stats'] as $i => $s) {
        $n = $i + 1;
        $f["pg_about_stat_{$n}_value"] = pw_f('text', "Number {$n} (empty hides it)", $s[0]);
        $f["pg_about_stat_{$n}_label"] = pw_f('text', "Number {$n}: label", $s[1]);
    }
    $f['pg_about_story_eyebrow'] = pw_f('text', 'Our story: small label', $a['story_eyebrow']);
    $f['pg_about_story_title'] = pw_f('text', 'Our story: heading', $a['story_title']);
    foreach ($a['story'] as $i => $s) {
        $n = $i + 1;
        $f["pg_about_story_{$n}_title"] = pw_f('text', "Story part {$n}: title (empty hides it)", $s[0]);
        $f["pg_about_story_{$n}_text"] = pw_f('textarea', "Story part {$n}: text", $s[1]);
    }
    $f['pg_about_caps_enable'] = pw_f('checkbox', 'Show the What we can do section', true);
    $f['pg_about_caps_eyebrow'] = pw_f('text', 'What we can do: small label', $a['caps_eyebrow']);
    $f['pg_about_caps_title'] = pw_f('text', 'What we can do: heading', $a['caps_title']);
    $f['pg_about_caps_extra_title'] = pw_f('text', 'What we can do: last card title (empty hides it)', $a['caps_extra_title']);
    $f['pg_about_caps_extra_text'] = pw_f('textarea', 'What we can do: last card text', $a['caps_extra_text']);
    $f['pg_about_clients_enable'] = pw_f('checkbox', 'Show the Clients section', true, array('description' => 'Clients come from your published projects. Add a client logo to a project to show the logo instead of the name.'));
    $f['pg_about_clients_eyebrow'] = pw_f('text', 'Clients: small label', $a['clients_eyebrow']);
    $f['pg_about_clients_title'] = pw_f('text', 'Clients: heading', $a['clients_title']);
    $f['pg_about_clients_kinds'] = pw_f('text', 'Clients: kinds of clients (comma separated)', $a['clients_kinds']);
    $f['pg_about_values_eyebrow'] = pw_f('text', 'Values: small label', $a['values_eyebrow']);
    $f['pg_about_values_title'] = pw_f('text', 'Values: heading', $a['values_title']);
    foreach ($a['values'] as $i => $v) {
        $n = $i + 1;
        $f["pg_about_value_{$n}_icon"] = pw_f('select', "Value {$n}: icon", $v[0], array('choices' => $icons));
        $f["pg_about_value_{$n}_title"] = pw_f('text', "Value {$n}: title (empty hides it)", $v[1]);
        $f["pg_about_value_{$n}_text"] = pw_f('textarea', "Value {$n}: text", $v[2]);
    }
    $f['pg_about_contact_title'] = pw_f('text', 'Contact: heading', $a['contact_title']);
    $f['pg_about_contact_text'] = pw_f('textarea', 'Contact: paragraph', $a['contact_text']);
    $sections['pw_pg_about'] = array('title' => 'About Us page', 'panel' => 'pw_pg_panel', 'fields' => $f);

    $w = pw_work_page_defaults();
    $sections['pw_pg_work'] = array(
        'title' => 'Our work page',
        'panel' => 'pw_pg_panel',
        'description' => 'Projects are added under Projects in the admin menu. Upload a gallery of pictures to each project to show them in the pop-up.',
        'fields' => array(
            'pg_work_page' => $page_field('Page that shows Our work'),
            'pg_work_seo_title' => pw_f('text', 'Google search title', $w['seo_title'], array('description' => 'Keep it under 60 characters.')),
            'pg_work_seo_desc' => pw_f('textarea', 'Google search description', $w['seo_desc'], array('description' => 'Keep it under 160 characters.')),
            'pg_work_hero_eyebrow' => pw_f('text', 'Hero: small label', $w['hero_eyebrow']),
            'pg_work_hero_title' => pw_f('text', 'Hero: heading line 1', $w['hero_title']),
            'pg_work_hero_highlight' => pw_f('text', 'Hero: heading line 2 (gradient)', $w['hero_highlight']),
            'pg_work_hero_text' => pw_f('textarea', 'Hero: intro paragraph', $w['hero_text']),
            'pg_work_filters' => pw_f('checkbox', 'Show filter buttons (made from the What we did list of each project)', true),
            'pg_work_filter_label' => pw_f('text', 'Filter buttons: label for screen readers', $w['filter_label']),
            'pg_work_filter_all' => pw_f('text', 'Filter buttons: show all text', $w['filter_all']),
            'pg_work_view_text' => pw_f('text', 'View project button text', $w['view_text']),
            'pg_work_photos_text' => pw_f('text', 'Word after the number of photos', $w['photos_text']),
            'pg_work_empty_text' => pw_f('textarea', 'Text when there are no projects yet', $w['empty_text']),
            'pg_work_process' => pw_f('checkbox', 'Show the Process section on this page', true),
            'pg_work_process_btn_text' => pw_f('text', 'Process: button text (empty hides it)', $w['process_btn_text']),
            'pg_work_process_btn_link' => pw_f('text', 'Process: button link', $w['process_btn_link']),
            'pg_work_contact_title' => pw_f('text', 'Contact: heading', $w['contact_title']),
            'pg_work_contact_text' => pw_f('textarea', 'Contact: paragraph', $w['contact_text']),
        ),
    );

    $q = pw_faq_page_defaults();
    $f = array('pg_faq_page' => $page_field('Page that shows the FAQ'));
    foreach (array('seo_title' => 'Google search title', 'seo_desc' => 'Google search description', 'hero_eyebrow' => 'Hero: small label', 'hero_title' => 'Hero: heading line 1', 'hero_highlight' => 'Hero: heading line 2 (gradient)', 'hero_text' => 'Hero: intro paragraph', 'search_label' => 'Search box: label for screen readers', 'search_placeholder' => 'Search box: placeholder', 'search_empty' => 'Search: text when nothing matches', 'why_eyebrow' => 'Why us: small label', 'why_title' => 'Why us: heading', 'why_highlight' => 'Why us: heading end (gradient)', 'old_title' => 'Old way: title', 'old_points' => 'Old way: points (one per line)', 'new_title' => 'Our way: title', 'new_points' => 'Our way: points (one per line)', 'topics_label' => 'Help topics: small label', 'stuck_title' => 'Still stuck: heading (empty hides the strip)', 'stuck_text' => 'Still stuck: text', 'stuck_btn' => 'Still stuck: button text', 'stuck_wa' => 'Still stuck: WhatsApp button text (needs a WhatsApp number under Contact)', 'contact_title' => 'Contact: heading', 'contact_text' => 'Contact: paragraph') as $field => $label) {
        $type = in_array($field, array('seo_desc', 'hero_text', 'search_empty', 'old_points', 'new_points', 'stuck_text', 'contact_text'), true) ? 'textarea' : 'text';
        $f['pg_faq_' . $field] = pw_f($type, $label, $q[$field]);
    }
    $f['pg_faq_why_enable'] = pw_f('checkbox', 'Show the Why us section', true);
    $sections['pw_pg_faq'] = array('title' => 'FAQ page', 'panel' => 'pw_pg_panel', 'description' => 'The questions are under FAQ page: topic 1 to 6.', 'fields' => $f);

    foreach ($q['topics'] as $i => $topic) {
        $t = $i + 1;
        $f = array(
            "pg_faq_t{$t}_icon" => pw_f('select', 'Topic icon', $topic[0], array('choices' => $icons)),
            "pg_faq_t{$t}_title" => pw_f('text', 'Topic name (empty hides the topic)', $topic[1]),
        );
        foreach ($topic[2] as $j => $qa) {
            $n = $j + 1;
            $f["pg_faq_t{$t}_q{$n}"] = pw_f('text', "Question {$n} (empty hides it)", $qa[0]);
            $f["pg_faq_t{$t}_a{$n}"] = pw_f('textarea', "Answer {$n}", $qa[1]);
        }
        $sections["pw_pg_faq_t{$t}"] = array('title' => "FAQ page: topic {$t}", 'panel' => 'pw_pg_panel', 'fields' => $f);
    }

    $sections['pw_pg_legal'] = array(
        'title' => 'Terms and Privacy pages',
        'panel' => 'pw_pg_panel',
        'description' => 'Edit the wording of these pages in Pages, like any normal page. They are linked at the bottom of the footer.',
        'fields' => array(
            'pg_terms_page' => $page_field('Terms and Conditions page'),
            'pg_terms_label' => pw_f('text', 'Footer link text for terms', 'Terms and Conditions'),
            'pg_privacy_page' => $page_field('Privacy Policy page'),
            'pg_privacy_label' => pw_f('text', 'Footer link text for privacy', 'Privacy Policy'),
        ),
    );

    return $sections;
}

function pw_about_stats()
{
    $out = array();
    for ($n = 1; $n <= 4; $n++) {
        $value = pw_text("pg_about_stat_{$n}_value");
        if ('' !== $value) {
            $out[] = array('value' => $value, 'label' => pw_text("pg_about_stat_{$n}_label"));
        }
    }
    return $out;
}

function pw_about_story()
{
    $out = array();
    for ($n = 1; $n <= 4; $n++) {
        $title = pw_text("pg_about_story_{$n}_title");
        if ('' !== $title) {
            $out[] = array('title' => $title, 'text' => pw_text("pg_about_story_{$n}_text"));
        }
    }
    return $out;
}

function pw_about_values()
{
    $out = array();
    for ($n = 1; $n <= 6; $n++) {
        $title = pw_text("pg_about_value_{$n}_title");
        if ('' !== $title) {
            $out[] = array('icon' => pw_mod("pg_about_value_{$n}_icon"), 'title' => $title, 'text' => pw_text("pg_about_value_{$n}_text"));
        }
    }
    return $out;
}

function pw_faq_topics()
{
    $out = array();
    for ($t = 1; $t <= 6; $t++) {
        $title = pw_text("pg_faq_t{$t}_title");
        if ('' === $title) {
            continue;
        }
        $items = array();
        for ($n = 1; $n <= 6; $n++) {
            $q = pw_text("pg_faq_t{$t}_q{$n}");
            $a = pw_text("pg_faq_t{$t}_a{$n}");
            if ('' !== $q && '' !== $a) {
                $items[] = array('q' => $q, 'a' => $a);
            }
        }
        if (!empty($items)) {
            $out[] = array('id' => 'topic-' . $t, 'icon' => pw_mod("pg_faq_t{$t}_icon"), 'title' => $title, 'items' => $items);
        }
    }
    return $out;
}

function pw_work_filters($projects)
{
    $counts = array();
    $labels = array();
    foreach ($projects as $project) {
        foreach ($project['services'] as $service) {
            $slug = sanitize_title($service);
            if ('' === $slug) {
                continue;
            }
            if (!isset($counts[$slug])) {
                $counts[$slug] = 0;
                $labels[$slug] = $service;
            }
            $counts[$slug]++;
        }
    }
    arsort($counts);
    $out = array();
    foreach (array_slice($counts, 0, 8, true) as $slug => $count) {
        $out[] = array('slug' => $slug, 'label' => $labels[$slug]);
    }
    return count($out) > 1 ? $out : array();
}

function pw_project_images($project)
{
    $ids = array();
    if ($project['shot']) {
        $ids[] = (int) $project['shot'];
    }
    foreach ($project['gallery'] as $id) {
        if (!in_array((int) $id, $ids, true)) {
            $ids[] = (int) $id;
        }
    }
    $out = array();
    foreach ($ids as $i => $id) {
        $large = wp_get_attachment_image_src($id, 'large');
        $thumb = wp_get_attachment_image_src($id, 'medium');
        if (!$large) {
            continue;
        }
        $alt = trim((string) get_post_meta($id, '_wp_attachment_image_alt', true));
        $out[] = array(
            'src' => $large[0],
            'w' => (int) $large[1],
            'h' => (int) $large[2],
            'srcset' => (string) wp_get_attachment_image_srcset($id, 'large'),
            'thumb' => $thumb ? $thumb[0] : $large[0],
            'alt' => '' !== $alt ? $alt : sprintf('%s picture %d', $project['title'], $i + 1),
        );
    }
    return $out;
}

function pw_site_page_seo($seo)
{
    if (is_array($seo) && !empty($seo['url'])) {
        return $seo;
    }
    $key = pw_current_site_page();
    if (!in_array($key, array('about', 'work', 'faq'), true)) {
        return $seo;
    }
    $url = pw_site_page_url($key);
    $faqs = array();
    if ('faq' === $key) {
        foreach (pw_faq_topics() as $topic) {
            foreach ($topic['items'] as $item) {
                $faqs[] = array('question' => $item['q'], 'answer' => $item['a']);
            }
        }
    }
    $name = trim(pw_pg_text($key, 'hero_title') . ' ' . pw_pg_text($key, 'hero_highlight'));
    return array(
        'url' => $url,
        'title' => pw_pg_text($key, 'seo_title'),
        'description' => pw_pg_text($key, 'seo_desc'),
        'heading' => $name,
        'service' => array(),
        'faqs' => $faqs,
        'breadcrumbs' => array(
            array('name' => pw_text('logo_text'), 'url' => home_url('/')),
            array('name' => (string) get_post_field('post_title', pw_site_page_id($key), 'raw'), 'url' => $url),
        ),
    );
}
add_filter('pwc_page_seo', 'pw_site_page_seo', 30);

function pw_site_page_indexable($ids)
{
    foreach (array('about', 'work', 'faq') as $key) {
        $id = pw_site_page_id($key);
        if ($id) {
            $ids[] = $id;
        }
    }
    return $ids;
}
add_filter('pwc_indexable_empty_pages', 'pw_site_page_indexable');

function pw_legal_links()
{
    $out = array();
    foreach (array('terms', 'privacy') as $key) {
        $url = pw_site_page_url($key);
        $label = pw_pg_text($key, 'label');
        if ('' !== $url && '' !== $label) {
            $out[] = array('url' => $url, 'label' => $label, 'current' => pw_current_site_page() === $key);
        }
    }
    return $out;
}

function pw_legal_content($key)
{
    $email = sanitize_email(pw_mod('contact_email'));
    $email = '' !== $email ? $email : 'hello@passiveweb.co.za';
    $mail = '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
    $privacy = pw_site_page_url('privacy');
    $privacy_link = '' !== $privacy ? '<a href="' . esc_url($privacy) . '">Privacy Policy</a>' : 'Privacy Policy';

    if ('terms' === $key) {
        return '<p>These terms apply to every service Passive Web (Pty) Ltd ("Passive Web", "we", "us") provides, including web design and development, mobile apps, software, AI training, AI integration and automation, AI development, digital marketing, hosting, maintenance and cyber security. By accepting a quote from us or using our services, you agree to these terms.</p>'
            . '<p>Your written quote may include extra terms for your project. If your quote and these terms disagree, your quote applies.</p>'
            . '<h2>1. Quotes and scope</h2>'
            . '<p>Your quote describes the work we will do, the price and the expected timeline. A quote is valid for the period stated on it. Work that is not in your quote is extra, and we will tell you the price and get your approval before we do it.</p>'
            . '<h2>2. Payment</h2>'
            . '<p>Prices are in South African rand. Deposits, payment amounts and due dates are set out in your quote and invoices. We start work once the deposit, if your quote has one, is paid. If an invoice stays unpaid after we remind you, we may pause work or services until it is settled.</p>'
            . '<h2>3. Your part of the project</h2>'
            . '<ul><li>Give us the content, information, access and approvals we need, on time.</li><li>Make sure you own or have permission to use the text, pictures, logos and other material you give us.</li><li>Check your website or app when we ask you to and tell us about anything that needs to change.</li></ul>'
            . '<p>If information or approvals arrive late, the timeline may move.</p>'
            . '<h2>4. Design approval and changes</h2>'
            . '<p>We show you the design before we build it, and you approve it. The number of revision rounds is set out in your quote. Big changes after approval may be quoted as extra work.</p>'
            . '<h2>5. Timelines</h2>'
            . '<p>Timelines are our best estimate. We keep you updated and tell you as soon as we know about anything that could cause a delay.</p>'
            . '<h2>6. Ownership</h2>'
            . '<p>Once your project is paid in full, you own the final design and the content we created specifically for you. We keep ownership of our own tools, code libraries and methods that we use across projects, and you receive a licence to use them as part of your website or app. Third party items such as themes, plugins, fonts, stock pictures and software are covered by their own licences.</p>'
            . '<p>We may show your project in our portfolio unless you ask us in writing not to.</p>'
            . '<h2>7. Satisfaction promise</h2>'
            . '<p>We stand behind our work with our 100% satisfaction or R0 promise. How the promise applies to your project is set out in your quote.</p>'
            . '<h2>8. Hosting and maintenance</h2>'
            . '<p>Free hosting and maintenance periods and the fees that apply afterwards are set out in your quote. We keep backups of the websites we host, but we recommend that you keep your own copy of important content too. Hosted websites may not be used for illegal content, spam, malware or anything that harms other people or our servers, and we may suspend a website that breaks this rule.</p>'
            . '<h2>9. Domains and third party services</h2>'
            . '<p>Where possible, domains and accounts we register for you are registered in your name. Domain, payment gateway, app store and other third party services are covered by the terms of those providers, and their renewal fees are your responsibility unless your quote says otherwise.</p>'
            . '<h2>10. AI services</h2>'
            . '<p>AI tools can make mistakes. We test and review what we build, but you should check important AI output, such as figures, legal text or advice to customers, before you rely on it.</p>'
            . '<h2>11. Security testing</h2>'
            . '<p>We only test the security of systems with written permission from the owner. Security testing lowers risk but cannot guarantee that a system will never be attacked.</p>'
            . '<h2>12. Liability</h2>'
            . '<p>We do our work with reasonable skill and care. As far as the law allows, we are not liable for indirect losses such as lost profits, lost data or loss of business, and our total liability for any claim is limited to the amount you paid for the service the claim relates to. Nothing in these terms limits any rights you have under the Consumer Protection Act where it applies.</p>'
            . '<h2>13. Ending the agreement</h2>'
            . '<p>Either of us may end a project by giving written notice. You pay for the work done up to that date, and we hand over the completed work once it is paid.</p>'
            . '<h2>14. Confidentiality and privacy</h2>'
            . '<p>We keep your business information confidential and only use it to deliver our services. Our ' . $privacy_link . ' explains how we handle personal information.</p>'
            . '<h2>15. Governing law</h2>'
            . '<p>These terms are governed by the laws of the Republic of South Africa.</p>'
            . '<h2>16. Changes to these terms</h2>'
            . '<p>We may update these terms from time to time. The latest version is always on this page. Changes do not affect a project you already accepted unless we both agree in writing.</p>'
            . '<h2>17. Contact us</h2>'
            . '<p>Questions about these terms? Email ' . $mail . '.</p>';
    }

    return '<p>Passive Web (Pty) Ltd ("Passive Web", "we", "us") respects your privacy. This policy explains what personal information we collect, why we collect it and how we protect it, in line with the Protection of Personal Information Act (POPIA).</p>'
        . '<h2>1. Who we are</h2>'
        . '<p>Passive Web (Pty) Ltd is based in Pretoria, Gauteng, South Africa, and is the responsible party for the personal information described in this policy. You can contact us, including our information officer, at ' . $mail . '.</p>'
        . '<h2>2. Information we collect</h2>'
        . '<ul><li><strong>When you ask for a quote:</strong> your name, email address, phone number, company, the service you need and your message.</li><li><strong>When you contact us:</strong> the details you share by email, phone or WhatsApp.</li><li><strong>When you become a client:</strong> billing details, project information and the access details you give us to your systems.</li><li><strong>When you visit the website:</strong> our server records technical information such as your IP address, browser and the pages you visit, for security and to keep the website running. Our quote form uses a scrambled, one way version of your IP address for a short time to block spam.</li></ul>'
        . '<h2>3. Why we use it</h2>'
        . '<ul><li>To reply to your request and send you a quote.</li><li>To deliver, support and invoice our services.</li><li>To keep our website, systems and your data secure.</li><li>To meet our legal and tax obligations.</li><li>To send you news or offers, but only if you agreed to receive them. You can opt out at any time.</li></ul>'
        . '<p>We only process personal information with your consent, to carry out a contract with you, to meet a legal obligation or where we have a legitimate interest, as POPIA allows.</p>'
        . '<h2>4. Cookies and third parties</h2>'
        . '<p>This website does not use advertising cookies. WordPress sets cookies only for people who log in to manage the website. The fonts on this website are loaded from Google Fonts, which means your browser shares your IP address with Google when a page loads.</p>'
        . '<h2>5. Who we share it with</h2>'
        . '<p>We never sell your personal information. We share it only with service providers that help us run our business, such as hosting, email, domain and payment providers, and only as much as they need. We may also share information when the law requires it.</p>'
        . '<p>Some of these providers store information outside South Africa. When that happens, we use providers that protect personal information to the standard POPIA requires.</p>'
        . '<h2>6. How we protect it</h2>'
        . '<p>We use reasonable technical and organisational measures to keep personal information safe, including encrypted connections, access controls, updates, monitoring and backups. If a security breach affects your personal information, we will tell you and the Information Regulator as POPIA requires.</p>'
        . '<h2>7. How long we keep it</h2>'
        . '<p>We keep personal information only for as long as we need it for the reasons above, or for as long as the law requires, for example for tax records. After that we delete it or remove the details that identify you.</p>'
        . '<h2>8. Your rights</h2>'
        . '<ul><li>Ask whether we hold personal information about you and get a copy of it.</li><li>Ask us to correct or delete it.</li><li>Object to us using it, or withdraw your consent.</li><li>Opt out of marketing messages.</li><li>Complain to the Information Regulator.</li></ul>'
        . '<p>To use any of these rights, email ' . $mail . '. You can reach the Information Regulator at <a href="https://inforegulator.org.za" rel="noopener noreferrer">inforegulator.org.za</a> or <a href="mailto:enquiries@inforegulator.org.za">enquiries@inforegulator.org.za</a>.</p>'
        . '<h2>9. Children</h2>'
        . '<p>Our services are not aimed at children under 18, and we do not knowingly collect their personal information.</p>'
        . '<h2>10. Changes to this policy</h2>'
        . '<p>We may update this policy from time to time. The latest version is always on this page.</p>';
}

function pw_is_wp_privacy_template($post)
{
    $content = (string) $post->post_content;
    return '' === trim($content) || false !== strpos($content, 'privacy-policy-tutorial') || false !== strpos($content, 'Suggested text:');
}

function pw_site_pages_author()
{
    if (current_user_can('publish_pages')) {
        return get_current_user_id();
    }
    $admins = get_users(array('role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ID'));
    return !empty($admins) ? (int) $admins[0] : 0;
}

function pw_create_site_page($key, $cfg)
{
    $content = in_array($key, array('terms', 'privacy'), true) ? pw_legal_content($key) : '';
    return wp_insert_post(array(
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => $cfg['page_title'],
        'post_name' => $cfg['slug'],
        'post_content' => $content,
        'post_author' => pw_site_pages_author(),
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ), true);
}

function pw_ensure_site_pages()
{
    if (PW_SITE_PAGES_VERSION === get_option('pw_site_pages_version')) {
        return;
    }
    if (wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST) || get_transient('pw_site_pages_lock')) {
        return;
    }
    set_transient('pw_site_pages_lock', 1, MINUTE_IN_SECONDS);
    $complete = true;
    foreach (pw_site_page_config() as $key => $cfg) {
        if (pw_site_page_id($key)) {
            continue;
        }
        if ('privacy' === $key) {
            $wp_privacy = (int) get_option('wp_page_for_privacy_policy');
            $post = $wp_privacy ? get_post($wp_privacy) : null;
            if ($post instanceof WP_Post && 'page' === $post->post_type && 'trash' !== $post->post_status) {
                if ('publish' === $post->post_status) {
                    set_theme_mod(pw_pg_key($key, 'page'), (int) $post->ID);
                    continue;
                }
                if (pw_is_wp_privacy_template($post)) {
                    $updated = wp_update_post(array(
                        'ID' => (int) $post->ID,
                        'post_status' => 'publish',
                        'post_title' => $cfg['page_title'],
                        'post_name' => $cfg['slug'],
                        'post_content' => pw_legal_content($key),
                    ), true);
                    if (!is_wp_error($updated) && $updated) {
                        set_theme_mod(pw_pg_key($key, 'page'), (int) $post->ID);
                    } else {
                        $complete = false;
                    }
                }
                continue;
            }
        }
        $existing = get_page_by_path($cfg['slug'], OBJECT, 'page');
        if ($existing instanceof WP_Post && 'publish' === $existing->post_status) {
            set_theme_mod(pw_pg_key($key, 'page'), (int) $existing->ID);
            continue;
        }
        $id = pw_create_site_page($key, $cfg);
        if (!is_wp_error($id) && $id) {
            set_theme_mod(pw_pg_key($key, 'page'), (int) $id);
            if ('privacy' === $key) {
                update_option('wp_page_for_privacy_policy', (int) $id);
            }
        } else {
            $complete = false;
        }
    }
    if ($complete) {
        update_option('pw_site_pages_version', PW_SITE_PAGES_VERSION, false);
        delete_transient('pw_site_pages_lock');
    }
}
add_action('init', 'pw_ensure_site_pages', 20);
add_action('after_switch_theme', 'pw_ensure_site_pages');

function pw_site_page_state($states, $post)
{
    foreach (array('about', 'work', 'faq') as $key) {
        if (pw_site_page_id($key) === (int) $post->ID) {
            $states['pw_site_page'] = 'Theme page, edit in Customizer';
        }
    }
    return $states;
}
add_filter('display_post_states', 'pw_site_page_state', 10, 2);
