<?php
if (!defined('ABSPATH')) {
    exit;
}

function pw_pg_hero($key, $extra = null, $center = false)
{
    $title = pw_pg_text($key, 'hero_title');
    $highlight = pw_pg_text($key, 'hero_highlight');
    $crumb = (string) get_post_field('post_title', pw_site_page_id($key), 'raw');
    ?>
    <section class="pg-hero pg-hero--<?php echo esc_attr($key); ?><?php echo $center ? ' pg-hero--center' : ''; ?>" aria-labelledby="pg-hero-title">
        <div class="pw-hero__bg" aria-hidden="true">
            <?php if (pw_on('fx_aurora')) : ?>
                <div class="pw-aurora"><span></span><span></span><span></span><span></span></div>
            <?php endif; ?>
            <div class="pw-gridlines"></div>
        </div>
        <div class="pw-container pg-hero__inner">
            <nav class="pw-crumbs pg-hero__crumbs" aria-label="Breadcrumb">
                <ol class="pw-crumbs__list">
                    <li class="pw-crumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                    <li class="pw-crumbs__item" aria-current="page"><?php echo esc_html($crumb); ?></li>
                </ol>
            </nav>
            <h1 class="pg-hero__title" id="pg-hero-title">
                <?php if ('' !== pw_pg_text($key, 'hero_eyebrow')) : ?>
                    <span class="pg-hero__kicker"><?php pw_pg_e($key, 'hero_eyebrow'); ?></span>
                <?php endif; ?>
                <?php if ('' !== $title) : ?>
                    <span class="pg-hero__line"><?php echo esc_html($title); ?></span>
                <?php endif; ?>
                <?php if ('' !== $highlight) : ?>
                    <span class="pg-hero__line pw-gradient-text"><?php echo esc_html($highlight); ?></span>
                <?php endif; ?>
            </h1>
            <?php if ('' !== pw_pg_text($key, 'hero_text')) : ?>
                <p class="pg-hero__text"><?php pw_pg_e($key, 'hero_text'); ?></p>
            <?php endif; ?>
            <?php if (is_callable($extra)) : ?>
                <div class="pg-hero__extra"><?php call_user_func($extra); ?></div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function pw_pg_contact($key)
{
    get_template_part('template-parts/section', 'contact', array(
        'title_key' => pw_pg_key($key, 'contact_title'),
        'text_key' => pw_pg_key($key, 'contact_text'),
    ));
}

function pw_process_steps()
{
    $out = array();
    for ($n = 1; $n <= 4; $n++) {
        $title = pw_text("step_{$n}_title");
        if ('' !== $title) {
            $out[] = array('title' => $title, 'text' => pw_text("step_{$n}_text"));
        }
    }
    return $out;
}
