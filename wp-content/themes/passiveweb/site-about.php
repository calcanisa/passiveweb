<?php
if (!defined('ABSPATH')) {
    exit;
}
$pw_stats = pw_about_stats();
$pw_story = pw_about_story();
$pw_values = pw_about_values();
$pw_caps = pw_on('pg_about_caps_enable') ? pw_service_links() : array();
$pw_clients = array();
if (pw_on('pg_about_clients_enable')) {
    $pw_seen = array();
    foreach (pw_get_projects(24) as $pw_project) {
        $pw_name = strtolower($pw_project['title']);
        if (isset($pw_seen[$pw_name])) {
            continue;
        }
        $pw_seen[$pw_name] = true;
        $pw_clients[] = $pw_project;
    }
}
$pw_kinds = pw_tags('pg_about_clients_kinds');
get_header();

pw_pg_hero('about', empty($pw_stats) ? null : function () use ($pw_stats) {
    ?>
    <dl class="pg-stats" data-reveal>
        <?php foreach ($pw_stats as $pw_stat) : ?>
            <div class="pg-stats__item">
                <dt class="pg-stats__value pw-gradient-text"><?php echo esc_html($pw_stat['value']); ?></dt>
                <dd class="pg-stats__label"><?php echo esc_html($pw_stat['label']); ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
    <?php
});
?>

<?php if (!empty($pw_story)) : ?>
<section class="pw-section pw-section--light pg-story" id="story">
    <div class="pw-container pg-story__grid">
        <div class="pg-story__head">
            <?php pw_eyebrow('pg_about_story_eyebrow'); ?>
            <?php pw_heading(pw_text('pg_about_story_title')); ?>
        </div>
        <ol class="pg-story__list" data-stagger>
            <?php foreach ($pw_story as $pw_i => $pw_part) : ?>
                <li class="pg-story__item" data-reveal style="--i:<?php echo (int) $pw_i; ?>">
                    <h3 class="pg-story__title"><span class="pg-story__num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($pw_i + 1), 2, '0', STR_PAD_LEFT)); ?></span><?php echo esc_html($pw_part['title']); ?></h3>
                    <p class="pg-story__text"><?php echo esc_html($pw_part['text']); ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($pw_caps)) : ?>
<section class="pw-section pw-section--dark pg-caps" id="capabilities">
    <div class="pw-container">
        <div class="pw-head">
            <?php pw_eyebrow('pg_about_caps_eyebrow'); ?>
            <?php pw_heading(pw_text('pg_about_caps_title')); ?>
        </div>
        <ul class="pg-caps__grid" data-stagger>
            <?php foreach ($pw_caps as $pw_i => $pw_cap) : ?>
                <li data-reveal style="--i:<?php echo (int) $pw_i; ?>">
                    <a class="pg-caps__card" href="<?php echo esc_url($pw_cap['url']); ?>"<?php echo pw_tilt_attr(); ?>>
                        <span class="pg-caps__icon" aria-hidden="true"><?php echo pw_icon($pw_cap['icon']); ?></span>
                        <span class="pg-caps__label"><?php echo esc_html($pw_cap['label']); ?></span>
                        <?php if ('' !== $pw_cap['text']) : ?>
                            <span class="pg-caps__text"><?php echo esc_html($pw_cap['text']); ?></span>
                        <?php endif; ?>
                        <span class="pg-caps__arrow" aria-hidden="true"><?php echo pw_icon('arrow'); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
            <?php if ('' !== pw_text('pg_about_caps_extra_title')) : ?>
                <li class="pg-caps__extra" data-reveal style="--i:<?php echo count($pw_caps); ?>">
                    <p class="pg-caps__extra-title"><?php pw_e('pg_about_caps_extra_title'); ?></p>
                    <?php if ('' !== pw_text('pg_about_caps_extra_text')) : ?>
                        <p class="pg-caps__extra-text"><?php pw_e('pg_about_caps_extra_text'); ?></p>
                    <?php endif; ?>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($pw_clients)) : ?>
<section class="pw-section pw-section--light-alt pg-clients" id="clients">
    <div class="pw-container">
        <div class="pg-clients__head">
            <div>
                <?php pw_eyebrow('pg_about_clients_eyebrow'); ?>
                <?php pw_heading(pw_text('pg_about_clients_title')); ?>
            </div>
            <?php if (!empty($pw_kinds)) : ?>
                <ul class="pg-clients__kinds" data-reveal>
                    <?php foreach ($pw_kinds as $pw_kind) : ?>
                        <li><?php echo esc_html($pw_kind); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <ul class="pg-clients__grid" data-stagger>
            <?php foreach ($pw_clients as $pw_i => $pw_client) : ?>
                <?php $pw_logo = $pw_client['logo'] ? wp_get_attachment_image($pw_client['logo'], 'medium', false, array('class' => 'pg-clients__logo', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $pw_client['title'])) : ''; ?>
                <li class="pg-clients__item" data-reveal style="--i:<?php echo (int) $pw_i; ?>">
                    <?php if ('' !== $pw_client['url']) : ?>
                        <a class="pg-clients__tile" href="<?php echo esc_url($pw_client['url']); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo '' !== $pw_logo ? $pw_logo : '<span class="pg-clients__name">' . esc_html($pw_client['title']) . '</span>'; ?>
                            <span class="screen-reader-text"><?php echo esc_html('' !== $pw_logo ? $pw_client['title'] . ' (opens in a new tab)' : '(opens in a new tab)'); ?></span>
                        </a>
                    <?php else : ?>
                        <span class="pg-clients__tile">
                            <?php echo '' !== $pw_logo ? $pw_logo : '<span class="pg-clients__name">' . esc_html($pw_client['title']) . '</span>'; ?>
                        </span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($pw_values)) : ?>
<section class="pw-section pw-section--dark pg-values" id="values">
    <div class="pw-container">
        <div class="pw-head pw-head--center">
            <?php pw_eyebrow('pg_about_values_eyebrow'); ?>
            <?php pw_heading(pw_text('pg_about_values_title')); ?>
        </div>
        <ul class="pg-values__grid" data-stagger>
            <?php foreach ($pw_values as $pw_i => $pw_value) : ?>
                <li class="pg-values__card" data-reveal style="--i:<?php echo (int) $pw_i; ?>"<?php echo pw_tilt_attr(); ?>>
                    <span class="pg-values__num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($pw_i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                    <span class="pg-values__icon" aria-hidden="true"><?php echo pw_icon($pw_value['icon']); ?></span>
                    <h3 class="pg-values__title"><?php echo esc_html($pw_value['title']); ?></h3>
                    <?php if ('' !== $pw_value['text']) : ?>
                        <p class="pg-values__text"><?php echo esc_html($pw_value['text']); ?></p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<?php
pw_pg_contact('about');
get_footer();
