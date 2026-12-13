<?php
if (!defined('ABSPATH')) {
    exit;
}
$pw_topics = pw_faq_topics();
$pw_old = pw_lines('pg_faq_old_points');
$pw_new = pw_lines('pg_faq_new_points');
$pw_wa = preg_replace('/[^0-9]/', '', (string) pw_mod('contact_whatsapp'));
get_header();

pw_pg_hero('faq', empty($pw_topics) ? null : function () {
    ?>
    <div class="pg-search" role="search">
        <label class="screen-reader-text" for="pg-faq-search"><?php pw_e('pg_faq_search_label'); ?></label>
        <span class="pg-search__icon" aria-hidden="true"><?php echo pw_icon('search'); ?></span>
        <input class="pg-search__input" type="search" id="pg-faq-search" placeholder="<?php echo esc_attr(pw_text('pg_faq_search_placeholder')); ?>" autocomplete="off" aria-controls="help" data-faq-search>
    </div>
    <?php
}, true);
?>

<?php if (pw_on('pg_faq_why_enable') && (!empty($pw_old) || !empty($pw_new))) : ?>
<section class="pw-section pw-section--light pg-why" id="why">
    <div class="pw-container">
        <div class="pw-head pw-head--center">
            <?php pw_eyebrow('pg_faq_why_eyebrow'); ?>
            <h2 class="pw-title pg-why__title" data-reveal><?php pw_e('pg_faq_why_title'); ?> <span class="pw-gradient-text"><?php pw_e('pg_faq_why_highlight'); ?></span></h2>
        </div>
        <div class="pg-why__grid">
            <?php if (!empty($pw_old)) : ?>
                <div class="pg-why__col pg-why__col--old" data-reveal style="--i:0">
                    <h3 class="pg-why__label"><?php pw_e('pg_faq_old_title'); ?></h3>
                    <ul class="pg-why__list">
                        <?php foreach ($pw_old as $pw_point) : ?>
                            <li><span class="pg-why__mark" aria-hidden="true"><?php echo pw_icon('close'); ?></span><?php echo esc_html($pw_point); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if (!empty($pw_new)) : ?>
                <div class="pg-why__col pg-why__col--new" data-reveal style="--i:1">
                    <h3 class="pg-why__label"><span class="pw-gradient-text"><?php pw_e('pg_faq_new_title'); ?></span></h3>
                    <ul class="pg-why__list">
                        <?php foreach ($pw_new as $pw_point) : ?>
                            <li><span class="pg-why__mark" aria-hidden="true"><?php echo pw_icon('check'); ?></span><?php echo esc_html($pw_point); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($pw_topics)) : ?>
<section class="pw-section pw-section--dark pg-help" id="help">
    <div class="pw-container pg-help__grid" data-faq-help>
        <div class="pg-help__side">
            <?php if ('' !== pw_text('pg_faq_topics_label')) : ?>
                <p class="pg-help__label" id="pg-help-label"><?php pw_e('pg_faq_topics_label'); ?></p>
            <?php endif; ?>
            <ul class="pg-help__topics" aria-labelledby="pg-help-label">
                <?php foreach ($pw_topics as $pw_i => $pw_topic) : ?>
                    <li>
                        <a class="pg-help__topic<?php echo 0 === $pw_i ? ' is-active' : ''; ?>" href="#<?php echo esc_attr($pw_topic['id']); ?>" data-faq-tab="<?php echo esc_attr($pw_topic['id']); ?>"<?php echo 0 === $pw_i ? ' aria-current="true"' : ''; ?>>
                            <span class="pg-help__topic-icon" aria-hidden="true"><?php echo pw_icon($pw_topic['icon']); ?></span>
                            <span class="pg-help__topic-name"><?php echo esc_html($pw_topic['title']); ?></span>
                            <span class="pg-help__topic-count"><?php echo (int) count($pw_topic['items']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="pg-help__main">
            <?php foreach ($pw_topics as $pw_i => $pw_topic) : ?>
                <div class="pg-help__group" id="<?php echo esc_attr($pw_topic['id']); ?>" data-faq-group>
                    <h2 class="pg-help__title"><?php echo esc_html($pw_topic['title']); ?></h2>
                    <div class="pg-help__list">
                        <?php foreach ($pw_topic['items'] as $pw_j => $pw_item) : ?>
                            <details class="pg-qa" data-faq data-faq-item<?php echo 0 === $pw_i && 0 === $pw_j ? ' open' : ''; ?>>
                                <summary class="pg-qa__q">
                                    <h3><?php echo esc_html($pw_item['q']); ?></h3>
                                    <span class="pg-qa__plus" aria-hidden="true"></span>
                                </summary>
                                <div class="pg-qa__a" data-faq-body><p><?php echo esc_html($pw_item['a']); ?></p></div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <p class="pg-help__empty" data-faq-empty hidden><?php pw_e('pg_faq_search_empty'); ?> <a href="#contact"><?php pw_e('pg_faq_stuck_btn'); ?></a></p>
            <p class="screen-reader-text" aria-live="polite" data-faq-status></p>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ('' !== pw_text('pg_faq_stuck_title')) : ?>
<section class="pg-stuck" aria-labelledby="pg-stuck-title">
    <div class="pw-container">
        <div class="pg-stuck__box" data-reveal>
            <div>
                <h2 class="pg-stuck__title" id="pg-stuck-title"><?php pw_e('pg_faq_stuck_title'); ?></h2>
                <?php if ('' !== pw_text('pg_faq_stuck_text')) : ?>
                    <p class="pg-stuck__text"><?php pw_e('pg_faq_stuck_text'); ?></p>
                <?php endif; ?>
            </div>
            <div class="pg-stuck__actions">
                <?php if ('' !== pw_text('pg_faq_stuck_btn')) : ?>
                    <a class="pw-btn pw-btn--dark" href="#contact"><span class="pw-btn__label"><?php pw_e('pg_faq_stuck_btn'); ?></span><span class="pw-btn__icon" aria-hidden="true"><?php echo pw_icon('arrow'); ?></span></a>
                <?php endif; ?>
                <?php if ('' !== $pw_wa && '' !== pw_text('pg_faq_stuck_wa')) : ?>
                    <a class="pg-stuck__wa" href="<?php echo esc_url('https://wa.me/' . $pw_wa); ?>" target="_blank" rel="noopener noreferrer"><?php echo pw_icon('whatsapp'); ?><?php pw_e('pg_faq_stuck_wa'); ?><span class="screen-reader-text"> (opens in a new tab)</span></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
pw_pg_contact('faq');
get_footer();
