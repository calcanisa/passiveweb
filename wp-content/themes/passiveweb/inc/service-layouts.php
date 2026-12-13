<?php
if (!defined('ABSPATH')) {
    exit;
}

function pw_sv_variant($key)
{
    $order = array('webdesign', 'apps', 'ai', 'development', 'automation', 'security', 'hosting');
    $index = array_search($key, $order, true);
    return false === $index ? 0 : (int) $index;
}

function pw_sv_paras($text)
{
    $parts = preg_split('/\n\s*\n/', str_replace("\r", '', (string) $text));
    return array_values(array_filter(array_map('trim', $parts), 'strlen'));
}

function pw_sv_context($key)
{
    $badges = array();
    for ($n = 1; $n <= 3; $n++) {
        if ('' !== pw_sp_text($key, "badge_{$n}")) {
            $badges[] = pw_sp_text($key, "badge_{$n}");
        }
    }
    $label = pw_sp_text($key, 'menu_label');
    if ('' === $label) {
        $label = pw_sp_text($key, 'page_title');
    }
    $related = pw_on('sp_related_enable') ? pw_service_links($key) : array();
    if ('' !== pw_text('sp_home_title')) {
        array_unshift($related, array(
            'key' => '',
            'url' => home_url('/'),
            'label' => pw_text('sp_home_title'),
            'icon' => pw_mod('sp_home_icon'),
            'text' => pw_text('sp_home_text'),
        ));
    }
    $steps = array();
    if (pw_on('sp_show_process') && pw_section_enabled('process')) {
        for ($n = 1; $n <= 4; $n++) {
            if ('' !== pw_text("step_{$n}_title")) {
                $steps[] = array('title' => pw_text("step_{$n}_title"), 'text' => pw_text("step_{$n}_text"));
            }
        }
    }
    return array(
        'key' => $key,
        'p' => 'sp_' . $key . '_',
        'v' => pw_sv_variant($key),
        'label' => $label,
        'icon' => pw_mod(pw_sp_key($key, 'icon')),
        'badges' => $badges,
        'features' => pw_service_features($key),
        'reasons' => pw_service_reasons($key),
        'faqs' => pw_service_faqs($key),
        'related' => $related,
        'extra' => pw_service_extra($key),
        'steps' => $steps,
        'services_label' => pw_section_enabled('services') ? pw_text('nav_services') : '',
        'title_count' => pw_count_words(pw_sp_text($key, 'hero_title')),
    );
}

function pw_sv_head($c, $eyebrow_key, $title, $text_key, $class = '')
{
    if ('' === trim((string) $title) && '' === pw_text($eyebrow_key)) {
        return;
    }
    echo '<div class="pw-head ' . esc_attr($class) . '">';
    pw_eyebrow($eyebrow_key);
    pw_heading($title);
    if ('' !== $text_key && '' !== pw_text($text_key)) {
        echo '<div class="pw-head__text" data-reveal>' . pw_paragraphs($text_key) . '</div>';
    }
    echo '</div>';
}

function pw_sv_crumbs($c)
{
    ?>
    <div class="pw-crumbs-row pw-hero__fade" style="--d:.05s">
        <span class="pw-emblem pw-emblem--mini" aria-hidden="true"><span class="pw-emblem__core"><?php echo pw_icon($c['icon']); ?></span></span>
        <nav class="pw-crumbs" aria-label="Breadcrumb">
            <ol class="pw-crumbs__list">
                <li class="pw-crumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                <?php if ('' !== $c['services_label']) : ?>
                    <li class="pw-crumbs__item"><a href="<?php echo esc_url(pw_link('#services')); ?>"><?php echo esc_html($c['services_label']); ?></a></li>
                <?php endif; ?>
                <li class="pw-crumbs__item" aria-current="page"><?php echo esc_html($c['label']); ?></li>
            </ol>
        </nav>
    </div>
    <?php
}

function pw_sv_hero_copy($c, $class = '')
{
    $key = $c['key'];
    $p = $c['p'];
    ?>
    <div class="pw-hero__copy <?php echo esc_attr($class); ?>">
        <?php pw_sv_crumbs($c); ?>
        <?php if (5 === $c['v']) : ?>
            <p class="sv-cmd pw-hero__fade" style="--d:.1s"><span aria-hidden="true">&gt; </span><?php echo esc_html(str_replace('-', '_', sanitize_title($c['label']))); ?> --city=pretoria</p>
        <?php elseif ('' !== pw_sp_text($key, 'hero_eyebrow')) : ?>
            <p class="pw-pill pw-hero__pill"><span class="pw-pill__dot" aria-hidden="true"></span><?php pw_e($p . 'hero_eyebrow'); ?></p>
        <?php endif; ?>
        <h1 class="pw-hero__title" id="pw-hero-title">
            <?php if ('' !== pw_sp_text($key, 'hero_kicker')) : ?>
                <span class="pw-hero__kicker"><?php pw_e($p . 'hero_kicker'); ?></span>
            <?php endif; ?>
            <?php if ('' !== pw_sp_text($key, 'hero_title')) : ?>
                <span class="pw-hero__line"><?php echo pw_split_words(pw_sp_text($key, 'hero_title'), 0); ?></span>
            <?php endif; ?>
            <?php if ('' !== pw_sp_text($key, 'hero_highlight')) : ?>
                <span class="pw-hero__line pw-gradient-words"><?php echo pw_split_words(pw_sp_text($key, 'hero_highlight'), $c['title_count']); ?></span>
            <?php endif; ?>
        </h1>
        <?php if (3 !== $c['v']) : ?>
            <?php pw_sv_hero_body($c); ?>
        <?php endif; ?>
    </div>
    <?php
}

function pw_sv_hero_body($c, $with_badges = true)
{
    $key = $c['key'];
    $p = $c['p'];
    if ('' !== pw_sp_text($key, 'hero_text')) {
        echo '<p class="pw-hero__text pw-hero__fade" style="--d:.6s">' . esc_html(pw_sp_text($key, 'hero_text')) . '</p>';
    }
    echo '<div class="pw-hero__actions pw-hero__fade" style="--d:.75s">';
    pw_button($p . 'hero_btn1_text', $p . 'hero_btn1_link', 'primary');
    pw_button($p . 'hero_btn2_text', $p . 'hero_btn2_link', 6 === $c['v'] ? 'dark' : 'ghost');
    echo '</div>';
    if ($with_badges) {
        pw_sv_badges($c);
    }
}

function pw_sv_badges($c, $class = '')
{
    if (empty($c['badges'])) {
        return;
    }
    echo '<ul class="pw-hero__badges pw-hero__fade ' . esc_attr($class) . '" style="--d:.9s">';
    foreach ($c['badges'] as $badge) {
        echo '<li><span class="pw-hero__badge-icon" aria-hidden="true">' . pw_icon('check') . '</span>' . esc_html($badge) . '</li>';
    }
    echo '</ul>';
}

function pw_sv_art($c, $class = '')
{
    $art = pw_service_art($c['key']);
    if ('' === $art) {
        ?>
        <div class="pw-emblem pw-hero__fade <?php echo esc_attr($class); ?>" style="--d:.3s" aria-hidden="true">
            <span class="pw-emblem__glow"></span>
            <span class="pw-emblem__ring"></span>
            <span class="pw-emblem__core"><?php echo pw_icon($c['icon']); ?></span>
            <span class="pw-emblem__label"><?php echo esc_html($c['label']); ?></span>
        </div>
        <?php
        return;
    }
    echo '<div class="pw-svc-art pw-hero__fade ' . esc_attr($class) . '" style="--d:.3s" aria-hidden="true"><span class="pw-svc-art__glow"></span>' . $art . '</div>';
}

function pw_sv_hero($c)
{
    $v = $c['v'];
    ?>
    <section class="pw-hero pw-hero--page sv-hero sv-hero--<?php echo (int) $v; ?>" id="home" aria-labelledby="pw-hero-title">
        <?php if (6 !== $v) : ?>
            <div class="pw-hero__bg" aria-hidden="true">
                <?php if (pw_on('fx_aurora')) : ?>
                    <div class="pw-aurora"><span></span><span></span><span></span><span></span></div>
                <?php endif; ?>
                <div class="pw-gridlines"></div>
            </div>
        <?php endif; ?>
        <div class="pw-container">
            <?php if (1 === $v) : ?>
                <div class="sv-hero__center">
                    <?php pw_sv_hero_copy($c); ?>
                    <?php pw_sv_art($c, 'sv-hero__art'); ?>
                </div>
            <?php elseif (3 === $v) : ?>
                <?php pw_sv_hero_copy($c, 'sv-hero__wide'); ?>
                <div class="sv-hero__split">
                    <div class="sv-hero__body"><?php pw_sv_hero_body($c, false); ?></div>
                    <div class="sv-hero__side">
                        <?php pw_sv_art($c, 'sv-hero__art'); ?>
                        <?php pw_sv_badges($c, 'sv-hero__stack'); ?>
                    </div>
                </div>
            <?php elseif (4 === $v) : ?>
                <div class="sv-hero__frame">
                    <div class="sv-hero__frame-in pw-hero__inner">
                        <?php pw_sv_hero_copy($c); ?>
                        <?php pw_sv_art($c, 'sv-hero__art'); ?>
                    </div>
                </div>
            <?php elseif (5 === $v) : ?>
                <div class="pw-hero__inner">
                    <?php pw_sv_hero_copy($c); ?>
                    <div class="sv-term sv-hero__term" aria-hidden="true">
                        <div class="sv-term__bar"><span></span><span></span><span></span><em>scan.passiveweb</em></div>
                        <?php pw_sv_art($c, 'sv-hero__art'); ?>
                    </div>
                </div>
            <?php elseif (6 === $v) : ?>
                <div class="pw-hero__inner">
                    <?php pw_sv_hero_copy($c); ?>
                    <div class="sv-hero__disc"><?php pw_sv_art($c, 'sv-hero__art'); ?></div>
                </div>
            <?php else : ?>
                <div class="pw-hero__inner<?php echo 2 === $v ? ' sv-hero__flip' : ''; ?>">
                    <?php pw_sv_hero_copy($c); ?>
                    <?php pw_sv_art($c, 'sv-hero__art'); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_sv_extra($c)
{
    $e = $c['extra'];
    if (empty($e)) {
        return;
    }
    if ('work' === $e['type']) {
        pw_sv_work();
        return;
    }
    $v = $c['v'];
    $type = $e['type'];
    $style = $type;
    if ('steps' === $type) {
        $style = 1 === $v ? 'phones' : (5 === $v ? 'timeline' : 'agenda');
    }
    $tone = in_array($style, array('chips', 'timeline'), true) ? 'pw-section--dark' : ('agenda' === $style || 'checklist' === $style ? 'pw-section--light' : 'pw-section--light-alt');
    ?>
    <section class="pw-section <?php echo esc_attr($tone); ?> sv-extra sv-extra--<?php echo esc_attr($style); ?>" id="how">
        <div class="pw-container">
            <?php if ('agenda' === $style || 'timeline' === $style) : ?>
                <div class="sv-split">
                    <?php pw_sv_head($c, $e['eyebrow_key'], $e['title'], ''); ?>
                    <?php pw_sv_extra_body($e, $style); ?>
                </div>
            <?php elseif ('checklist' === $style) : ?>
                <div class="sv-panel sv-split">
                    <?php pw_sv_head($c, $e['eyebrow_key'], $e['title'], ''); ?>
                    <?php pw_sv_extra_body($e, $style); ?>
                </div>
            <?php else : ?>
                <?php pw_sv_head($c, $e['eyebrow_key'], $e['title'], '', in_array($style, array('phones', 'chips'), true) ? 'pw-head--center' : ''); ?>
                <?php pw_sv_extra_body($e, $style); ?>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_sv_extra_body($e, $style)
{
    if ('phones' === $style) {
        echo '<ol class="sv-phones" data-stagger>';
        foreach ($e['items'] as $i => $item) {
            echo '<li class="sv-phones__item" data-reveal style="--i:' . (int) $i . '"><div class="sv-phones__screen"><span class="sv-phones__num" aria-hidden="true">' . (int) ($i + 1) . '</span><h3>' . esc_html($item['title']) . '</h3>' . ('' !== $item['text'] ? '<p>' . esc_html($item['text']) . '</p>' : '') . '</div></li>';
        }
        echo '</ol>';
        return;
    }
    if ('agenda' === $style) {
        echo '<ol class="sv-agenda" data-stagger>';
        foreach ($e['items'] as $i => $item) {
            echo '<li class="sv-agenda__row" data-reveal style="--i:' . (int) $i . '"><h3 class="sv-agenda__when">' . esc_html($item['title']) . '</h3>' . ('' !== $item['text'] ? '<p>' . esc_html($item['text']) . '</p>' : '') . '</li>';
        }
        echo '</ol>';
        return;
    }
    if ('timeline' === $style) {
        echo '<ol class="sv-timeline" data-stagger>';
        foreach ($e['items'] as $i => $item) {
            echo '<li class="sv-timeline__item" data-reveal style="--i:' . (int) $i . '"><span class="sv-timeline__num" aria-hidden="true">' . esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)) . '</span><h3>' . esc_html($item['title']) . '</h3>' . ('' !== $item['text'] ? '<p>' . esc_html($item['text']) . '</p>' : '') . '</li>';
        }
        echo '</ol>';
        return;
    }
    if ('chips' === $style) {
        echo '<ul class="sv-cloud" data-stagger>';
        foreach ($e['items'] as $i => $item) {
            echo '<li class="sv-cloud__chip sv-cloud__chip--' . (int) ($i % 5) . '" data-reveal style="--i:' . (int) $i . '">' . esc_html($item) . '</li>';
        }
        echo '</ul>';
        return;
    }
    if ('compare' === $style) {
        echo '<div class="sv-compare" data-reveal>';
        echo '<div class="sv-compare__side sv-compare__side--before"><h3>' . esc_html($e['before_title']) . '</h3><ul>';
        foreach ($e['before'] as $line) {
            echo '<li><span class="sv-compare__dash" aria-hidden="true"></span>' . esc_html($line) . '</li>';
        }
        echo '</ul></div><span class="sv-compare__arrow" aria-hidden="true">' . pw_icon('arrow') . '</span>';
        echo '<div class="sv-compare__side sv-compare__side--after"><h3>' . esc_html($e['after_title']) . '</h3><ul>';
        foreach ($e['after'] as $line) {
            echo '<li><span class="sv-compare__check" aria-hidden="true">' . pw_icon('check') . '</span>' . esc_html($line) . '</li>';
        }
        echo '</ul></div></div>';
        return;
    }
    echo '<ul class="sv-checks" data-stagger>';
    foreach ($e['items'] as $i => $item) {
        echo '<li data-reveal style="--i:' . (int) $i . '"><span class="sv-checks__icon" aria-hidden="true">' . pw_icon('check') . '</span>' . esc_html($item) . '</li>';
    }
    echo '</ul>';
}

function pw_sv_work()
{
    $pw_projects = pw_get_projects(4);
    if (empty($pw_projects)) {
        return;
    }
    $pw_visit = pw_text('work_visit_text');
    ?>
    <section class="pw-section pw-section--light sv-work" id="work">
        <div class="pw-container">
            <div class="pw-head">
                <?php pw_eyebrow('work_eyebrow'); ?>
                <?php pw_heading(pw_text('work_title')); ?>
            </div>
            <ul class="sv-work__grid" data-stagger>
            <?php foreach ($pw_projects as $pw_i => $pw_project) : ?>
                <li class="pw-card pw-card--light pw-project" data-reveal style="--i:<?php echo (int) $pw_i; ?>"<?php echo pw_tilt_attr(); ?>>
                    <span class="pw-card__glow" aria-hidden="true"></span>
                    <div class="pw-project__frame">
                        <span class="pw-project__bar" aria-hidden="true"><span></span><span></span><span></span><?php if ('' !== $pw_project['host']) : ?><em><?php echo esc_html($pw_project['host']); ?></em><?php endif; ?></span>
                        <?php if ($pw_project['shot']) : ?>
                            <?php echo wp_get_attachment_image($pw_project['shot'], 'pw-shot', false, array(
                                'class' => 'pw-project__shot',
                                'loading' => 'lazy',
                                'decoding' => 'async',
                                'sizes' => '(max-width: 640px) 100vw, (max-width: 960px) 50vw, 320px',
                                'alt' => sprintf('%s website screenshot', $pw_project['title']),
                            )); ?>
                        <?php else : ?>
                            <span class="pw-project__placeholder" aria-hidden="true"><?php echo esc_html('' !== $pw_project['host'] ? $pw_project['host'] : $pw_project['title']); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ('' !== $pw_project['tag']) : ?>
                        <p class="pw-project__tag"><?php echo esc_html($pw_project['tag']); ?></p>
                    <?php endif; ?>
                    <h3 class="pw-card__title"><?php echo esc_html($pw_project['title']); ?></h3>
                    <?php if ('' !== $pw_project['excerpt']) : ?>
                        <p class="pw-card__text"><?php echo esc_html($pw_project['excerpt']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($pw_project['services'])) : ?>
                        <ul class="pw-tags">
                            <?php foreach ($pw_project['services'] as $pw_service) : ?>
                                <li><?php echo esc_html($pw_service); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <?php if ('' !== $pw_project['url'] && '' !== $pw_visit) : ?>
                        <a class="pw-card__more pw-project__link" href="<?php echo esc_url($pw_project['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($pw_visit); ?><span class="screen-reader-text"> <?php echo esc_html($pw_project['title']); ?> (opens in a new tab)</span><span aria-hidden="true"><?php echo pw_icon('arrow'); ?></span></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
            </ul>
        </div>
    </section>
    <?php
}

function pw_sv_intro($c)
{
    $key = $c['key'];
    $p = $c['p'];
    $title = pw_sp_text($key, 'intro_title');
    $paras = pw_sv_paras(pw_sp_text($key, 'intro_text'));
    if ('' === $title && empty($paras)) {
        return;
    }
    $v = $c['v'];
    $tones = array('pw-section--light-alt', 'pw-section--dark', 'pw-section--light', 'pw-section--dark', 'pw-section--light', 'pw-section--dark-alt', 'pw-section--light-alt');
    ?>
    <section class="pw-section <?php echo esc_attr($tones[$v]); ?> sv-intro sv-intro--<?php echo (int) $v; ?>" id="intro">
        <div class="pw-container">
            <?php if (0 === $v) : ?>
                <div class="sv-split">
                    <?php pw_sv_head($c, $p . 'intro_eyebrow', $title, ''); ?>
                    <div class="sv-prose" data-reveal><?php foreach ($paras as $para) { echo '<p>' . esc_html($para) . '</p>'; } ?></div>
                </div>
            <?php elseif (1 === $v) : ?>
                <?php pw_sv_head($c, $p . 'intro_eyebrow', $title, '', 'pw-head--center sv-intro__statement'); ?>
                <div class="sv-cols" data-stagger><?php foreach ($paras as $i => $para) { echo '<p data-reveal style="--i:' . (int) $i . '">' . esc_html($para) . '</p>'; } ?></div>
            <?php elseif (2 === $v) : ?>
                <div class="sv-article">
                    <?php pw_sv_head($c, $p . 'intro_eyebrow', $title, ''); ?>
                    <div class="sv-prose" data-reveal><?php foreach ($paras as $i => $para) { echo '<p' . (0 === $i ? ' class="sv-lede"' : '') . '>' . esc_html($para) . '</p>'; } ?></div>
                </div>
            <?php elseif (3 === $v) : ?>
                <div class="sv-split">
                    <?php pw_sv_head($c, $p . 'intro_eyebrow', $title, ''); ?>
                    <div class="sv-editor" data-reveal>
                        <p class="sv-editor__bar" aria-hidden="true">about.md</p>
                        <ol class="sv-editor__lines">
                            <?php foreach ($paras as $i => $para) : ?>
                                <?php if ($i > 0) : ?><li class="sv-editor__gap" aria-hidden="true"></li><?php endif; ?>
                                <li><?php echo esc_html($para); ?></li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
            <?php elseif (4 === $v) : ?>
                <?php pw_sv_head($c, $p . 'intro_eyebrow', $title, ''); ?>
                <ol class="sv-zigzag" data-stagger>
                    <?php foreach ($paras as $i => $para) : ?>
                        <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-zigzag__num" aria-hidden="true"><?php echo (int) ($i + 1); ?></span><p><?php echo esc_html($para); ?></p></li>
                    <?php endforeach; ?>
                </ol>
            <?php elseif (5 === $v) : ?>
                <?php pw_sv_head($c, $p . 'intro_eyebrow', $title, ''); ?>
                <div class="sv-brief" data-reveal>
                    <p class="sv-brief__bar" aria-hidden="true"><span>Briefing</span><span>Classification: public</span></p>
                    <div class="sv-brief__body"><?php foreach ($paras as $para) { echo '<p>' . esc_html($para) . '</p>'; } ?></div>
                </div>
            <?php else : ?>
                <?php pw_sv_head($c, $p . 'intro_eyebrow', $title, '', 'pw-head--center'); ?>
                <?php if (!empty($paras)) : ?>
                    <blockquote class="sv-quote" data-reveal><p><?php echo esc_html($paras[0]); ?></p></blockquote>
                    <?php if (count($paras) > 1) : ?>
                        <div class="sv-cols sv-cols--2"><?php foreach (array_slice($paras, 1) as $para) { echo '<p data-reveal>' . esc_html($para) . '</p>'; } ?></div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_sv_tags($tags, $class = 'pw-tags')
{
    if (empty($tags)) {
        return '';
    }
    $html = '<ul class="' . esc_attr($class) . '">';
    foreach ($tags as $tag) {
        $html .= '<li>' . esc_html($tag) . '</li>';
    }
    return $html . '</ul>';
}

function pw_sv_features($c)
{
    $items = $c['features'];
    if (empty($items)) {
        return;
    }
    $key = $c['key'];
    $p = $c['p'];
    $v = $c['v'];
    $title = pw_sp_text($key, 'feat_title');
    $tones = array('pw-section--light', 'pw-section--dark', 'pw-section--light-alt', 'pw-section--dark', 'pw-section--light', 'pw-section--dark-alt', 'pw-section--light-alt');
    ?>
    <section class="pw-section <?php echo esc_attr($tones[$v]); ?> sv-feat sv-feat--<?php echo (int) $v; ?>" id="features">
        <div class="pw-container">
            <?php if (3 === $v) : ?>
                <div class="sv-split sv-split--wide">
                    <?php pw_sv_head($c, $p . 'feat_eyebrow', $title, $p . 'feat_text'); ?>
                    <ul class="sv-list2" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-list2__icon" aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><div><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?><?php if (!empty($item['tags'])) : ?><p class="sv-list2__tags"><?php echo esc_html(implode(' · ', $item['tags'])); ?></p><?php endif; ?></div></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else : ?>
                <?php pw_sv_head($c, $p . 'feat_eyebrow', $title, $p . 'feat_text', 1 === $v ? 'pw-head--center' : ''); ?>
                <?php if (0 === $v) : ?>
                    <ul class="sv-tiles" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li class="sv-tiles__item" data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-tiles__icon" aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?><?php echo pw_sv_tags($item['tags'], 'sv-chips'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif (1 === $v) : ?>
                    <?php $half = (int) ceil(count($items) / 2); ?>
                    <div class="sv-orbit">
                        <ul class="sv-orbit__side sv-orbit__side--left" data-stagger>
                            <?php foreach (array_slice($items, 0, $half) as $i => $item) : ?>
                                <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-orbit__icon" aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><div><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></div></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="sv-orbit__center" aria-hidden="true"><?php echo pw_service_art('apps', 'feat'); ?></div>
                        <ul class="sv-orbit__side" data-stagger>
                            <?php foreach (array_slice($items, $half) as $i => $item) : ?>
                                <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-orbit__icon" aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><div><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></div></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php elseif (2 === $v) : ?>
                    <ol class="sv-modules" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-modules__num">Module <?php echo esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span><h3><?php echo esc_html($item['title']); ?></h3><p><?php echo esc_html($item['text']); ?></p><?php echo pw_sv_tags($item['tags'], 'sv-chips'); ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php elseif (4 === $v) : ?>
                    <ul class="sv-rows" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-rows__icon" aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><div><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></div><?php echo pw_sv_tags($item['tags'], 'sv-chips'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif (5 === $v) : ?>
                    <div class="sv-term" data-reveal>
                        <div class="sv-term__bar" aria-hidden="true"><span></span><span></span><span></span><em>passiveweb@pretoria:~$ services --list</em></div>
                        <ul class="sv-term__list">
                            <?php foreach ($items as $item) : ?>
                                <li><h3><span aria-hidden="true">$ </span><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?><?php if (!empty($item['tags'])) : ?><p class="sv-term__note"># <?php echo esc_html(implode(', ', $item['tags'])); ?></p><?php endif; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else : ?>
                    <div class="sv-table" data-reveal>
                        <table>
                            <thead><tr><th scope="col">Service</th><th scope="col">What you get</th><th scope="col">Includes</th></tr></thead>
                            <tbody>
                                <?php foreach ($items as $item) : ?>
                                    <tr><th scope="row"><span class="sv-table__name"><span aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><?php echo esc_html($item['title']); ?></span></th><td><?php echo esc_html($item['text']); ?></td><td><?php echo esc_html(implode(', ', $item['tags'])); ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_sv_why($c)
{
    $items = $c['reasons'];
    if (empty($items)) {
        return;
    }
    $key = $c['key'];
    $p = $c['p'];
    $v = $c['v'];
    $title = pw_sp_text($key, 'why_title');
    $tones = array('pw-section--dark', 'pw-section--light', 'pw-section--dark', 'pw-section--light-alt', 'pw-section--dark', 'pw-section--light', 'pw-section--light-alt');
    ?>
    <section class="pw-section <?php echo esc_attr($tones[$v]); ?> sv-why sv-why--<?php echo (int) $v; ?>" id="why">
        <div class="pw-container">
            <?php if (1 === $v) : ?>
                <div class="sv-split sv-split--wide">
                    <?php pw_sv_head($c, $p . 'why_eyebrow', $title, $p . 'why_text'); ?>
                    <ul class="sv-ticks" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-ticks__icon" aria-hidden="true"><?php echo pw_icon('check'); ?></span><div><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></div></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif (4 === $v) : ?>
                <div class="sv-bigpanel">
                    <?php pw_sv_head($c, $p . 'why_eyebrow', $title, $p . 'why_text'); ?>
                    <ol class="sv-numbered" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-numbered__num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span><div><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></div></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            <?php elseif (6 === $v) : ?>
                <div class="sv-headrow">
                    <?php pw_sv_head($c, $p . 'why_eyebrow', $title, ''); ?>
                    <?php if ('' !== pw_sp_text($key, 'why_text')) : ?><div class="pw-head__text" data-reveal><?php echo pw_paragraphs($p . 'why_text'); ?></div><?php endif; ?>
                </div>
                <ul class="sv-cells" data-reveal>
                    <?php foreach ($items as $item) : ?>
                        <li><h3><span aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <?php pw_sv_head($c, $p . 'why_eyebrow', $title, $p . 'why_text', in_array($v, array(0, 2, 5), true) ? 'pw-head--center' : ''); ?>
                <?php if (0 === $v) : ?>
                    <ul class="sv-halos" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-halos__icon" aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif (2 === $v) : ?>
                    <ul class="sv-strip" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif (3 === $v) : ?>
                    <ul class="sv-outlined" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><div><span aria-hidden="true"><?php echo pw_icon($item['icon']); ?></span><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></div></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <ul class="sv-promise" data-stagger>
                        <?php foreach ($items as $i => $item) : ?>
                            <li data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-promise__mark" aria-hidden="true">[✓]</span><h3><?php echo esc_html($item['title']); ?></h3><?php if ('' !== $item['text']) : ?><p><?php echo esc_html($item['text']); ?></p><?php endif; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_step_icon($i)
{
    $icons = array('spark', 'design', 'code', 'rocket');
    return isset($icons[$i]) ? $icons[$i] : 'check';
}

function pw_faq_icon($question)
{
    $map = array(
        'card' => 'cost|price|pay|how much|afford|quote',
        'heart' => 'free|happy|satisf',
        'layers' => 'move|migrat|transfer|existing',
        'shield' => 'secur|hack|down|backup|safe|protect|penetration',
        'code' => 'wordpress|update|redesign|api|rust',
        'pin' => 'pretoria|where|located',
        'clock' => 'how long|time|when',
        'cpu' => 'ai|agents?|automat|chatbot',
        'mobile' => 'apps?\b|mobile|phone|android|ios\b',
        'search' => 'google|seo|rank',
        'mail' => 'email|domain',
    );
    foreach ($map as $icon => $pattern) {
        if (preg_match('/\b(?:' . $pattern . ')/i', $question)) {
            return $icon;
        }
    }
    return 'chat';
}

function pw_sv_process($c)
{
    $steps = $c['steps'];
    if (empty($steps)) {
        return;
    }
    $v = $c['v'];
    $title = pw_text('process_title');
    $tones = array('pw-section--light-alt', 'pw-section--dark', 'pw-section--light', 'pw-section--dark', 'pw-section--light', 'pw-section--dark-alt', 'pw-section--light-alt');
    ?>
    <section class="pw-section <?php echo esc_attr($tones[$v]); ?> sv-proc sv-proc--<?php echo (int) $v; ?>" id="process">
        <div class="pw-container">
            <?php pw_sv_head($c, 'process_eyebrow', $title, '', in_array($v, array(1, 4), true) ? 'pw-head--center' : ''); ?>
            <?php if (4 === $v) : ?>
                <div class="sv-cycle">
                    <span class="sv-cycle__ring" aria-hidden="true"></span>
                    <p class="sv-cycle__center" aria-hidden="true">Your project</p>
                    <ol class="sv-cycle__list" data-stagger>
                        <?php foreach ($steps as $i => $step) : ?>
                            <li class="sv-cycle__node sv-cycle__node--<?php echo (int) $i; ?>" data-reveal style="--i:<?php echo (int) $i; ?>"><span class="sv-cycle__num" aria-hidden="true"><?php echo (int) ($i + 1); ?></span><h3><?php echo esc_html($step['title']); ?></h3><p><?php echo esc_html($step['text']); ?></p></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            <?php else : ?>
                <?php $lists = array('sv-outline-nums', 'sv-zig', 'sv-quads', 'sv-chevrons', '', 'sv-progress', 'sv-steprows'); ?>
                <ol class="<?php echo esc_attr($lists[$v]); ?>" data-stagger>
                    <?php foreach ($steps as $i => $step) : ?>
                        <li data-reveal style="--i:<?php echo (int) $i; ?>">
                            <?php if (5 === $v) : ?>
                                <span class="sv-progress__bar" aria-hidden="true"></span>
                                <span class="sv-progress__pct" aria-hidden="true"><?php echo (int) round(($i + 1) * 100 / count($steps)); ?>%</span>
                            <?php elseif (2 === $v) : ?>
                                <span class="sv-quads__num" aria-hidden="true">Step <?php echo (int) ($i + 1); ?></span>
                            <?php elseif (3 !== $v) : ?>
                                <span class="sv-num" aria-hidden="true"><?php echo esc_html(0 === $v ? str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) : (string) ($i + 1)); ?></span>
                            <?php endif; ?>
                            <div>
                                <?php if (6 === $v) : ?>
                                    <span class="sv-steprows__icon" aria-hidden="true"><?php echo pw_icon(pw_step_icon($i)); ?></span>
                                <?php endif; ?>
                                <h3><?php echo esc_html(3 === $v ? ($i + 1) . '. ' . $step['title'] : $step['title']); ?></h3>
                                <p><?php echo esc_html($step['text']); ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_sv_faq($c)
{
    $items = $c['faqs'];
    if (empty($items)) {
        return;
    }
    $v = $c['v'];
    $title = pw_sp_text($c['key'], 'faq_title');
    $tones = array('pw-section--light', 'pw-section--dark', 'pw-section--light-alt', 'pw-section--dark', 'pw-section--light', 'pw-section--dark-alt', 'pw-section--light-alt');
    ?>
    <section class="pw-section <?php echo esc_attr($tones[$v]); ?> sv-faq sv-faq--<?php echo (int) $v; ?>" id="faq">
        <div class="pw-container">
            <?php if (2 === $v) : ?>
                <div class="sv-split sv-split--wide">
                    <div>
                        <?php pw_sv_head($c, 'sp_faq_eyebrow', $title, 'sp_faq_text'); ?>
                        <div data-reveal><?php pw_button('header_cta_text', 'header_cta_link', 'dark'); ?></div>
                    </div>
                    <div class="sv-acc">
                        <?php foreach ($items as $i => $faq) : ?>
                            <details class="sv-acc__item" data-faq<?php echo 0 === $i ? ' open' : ''; ?>>
                                <summary><h3><?php echo esc_html($faq['q']); ?></h3><span class="sv-acc__sign" aria-hidden="true"></span></summary>
                                <div data-faq-body><p><?php echo esc_html($faq['a']); ?></p></div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php elseif (6 === $v) : ?>
                <?php pw_sv_head($c, 'sp_faq_eyebrow', $title, 'sp_faq_text'); ?>
                <dl class="sv-qa-table" data-reveal>
                    <?php foreach ($items as $faq) : ?>
                        <div><dt><span class="sv-qa-table__icon" aria-hidden="true"><?php echo pw_icon(pw_faq_icon($faq['q'])); ?></span><?php echo esc_html($faq['q']); ?></dt><dd><?php echo esc_html($faq['a']); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            <?php else : ?>
                <?php pw_sv_head($c, 'sp_faq_eyebrow', $title, 'sp_faq_text', 1 === $v ? 'pw-head--center' : ''); ?>
                <?php $lists = array('sv-qa-cols', 'sv-chat', '', 'sv-qa-cards', 'sv-qa-num', 'sv-qa-term'); ?>
                <ol class="<?php echo esc_attr($lists[$v]); ?>" data-stagger>
                    <?php foreach ($items as $i => $faq) : ?>
                        <li data-reveal style="--i:<?php echo (int) $i; ?>">
                            <?php if (4 === $v) : ?><span class="sv-qa-num__q" aria-hidden="true">Q<?php echo (int) ($i + 1); ?></span><?php endif; ?>
                            <?php if (1 === $v) : ?>
                                <h3 class="sv-chat__q"><?php echo esc_html($faq['q']); ?></h3>
                                <div class="sv-chat__a"><span class="sv-chat__avatar" aria-hidden="true">PW</span><p><?php echo esc_html($faq['a']); ?></p></div>
                            <?php elseif (5 === $v) : ?>
                                <h3><span aria-hidden="true">Q: </span><?php echo esc_html($faq['q']); ?></h3>
                                <p><span aria-hidden="true">A: </span><?php echo esc_html($faq['a']); ?></p>
                            <?php else : ?>
                                <div><h3><?php echo esc_html($faq['q']); ?></h3><p><?php echo esc_html($faq['a']); ?></p></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_sv_related($c)
{
    $links = $c['related'];
    if (empty($links)) {
        return;
    }
    $v = $c['v'];
    $tones = array('pw-section--dark', 'pw-section--light', 'pw-section--dark', 'pw-section--light-alt', 'pw-section--dark', 'pw-section--dark-alt', 'pw-section--light');
    $lists = array('sv-rel-tiles', 'sv-rel-links', 'sv-rel-pills', 'sv-rel-cards', 'sv-rel-circles', 'sv-rel-ls', 'sv-rel-desc');
    ?>
    <section class="pw-section <?php echo esc_attr($tones[$v]); ?> sv-rel sv-rel--<?php echo (int) $v; ?>" id="related">
        <div class="pw-container">
            <?php pw_sv_head($c, 'sp_related_eyebrow', in_array($v, array(1, 5), true) ? '' : pw_text('sp_related_title'), '', in_array($v, array(2, 4), true) ? 'pw-head--center' : ''); ?>
            <?php if (5 === $v) : ?>
                <div class="sv-term" data-reveal>
                    <div class="sv-term__bar" aria-hidden="true"><span></span><span></span><span></span><em>passiveweb@pretoria:~$ ls services/</em></div>
                    <ul class="sv-rel-ls">
                        <?php foreach ($links as $link) : ?>
                            <li><a href="<?php echo esc_url($link['url']); ?>"><span aria-hidden="true">drwxr-xr-x </span><?php echo esc_html($link['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else : ?>
                <ul class="<?php echo esc_attr($lists[$v]); ?>" data-stagger>
                    <?php foreach ($links as $i => $link) : ?>
                        <li data-reveal style="--i:<?php echo (int) $i; ?>">
                            <a href="<?php echo esc_url($link['url']); ?>">
                                <?php if (3 === $v) : ?>
                                    <span class="sv-rel-cards__num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                                    <span class="sv-rel-cards__icon" aria-hidden="true"><?php echo pw_icon($link['icon']); ?></span>
                                <?php elseif (1 !== $v) : ?>
                                    <span class="sv-rel__icon" aria-hidden="true"><?php echo pw_icon($link['icon']); ?></span>
                                <?php endif; ?>
                                <span class="sv-rel__label"><?php echo esc_html($link['label']); ?></span>
                                <?php if (in_array($v, array(3, 6), true) && '' !== $link['text']) : ?>
                                    <span class="sv-rel__text"><?php echo esc_html($link['text']); ?></span>
                                <?php endif; ?>
                                <?php if (1 === $v || 3 === $v) : ?>
                                    <span class="sv-rel__arrow" aria-hidden="true"><?php echo pw_icon('arrow'); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>
    <?php
}
