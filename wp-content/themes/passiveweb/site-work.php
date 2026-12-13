<?php
if (!defined('ABSPATH')) {
    exit;
}
$pw_projects = pw_get_projects(24);
$pw_filters = pw_on('pg_work_filters') ? pw_work_filters($pw_projects) : array();
$pw_steps = pw_on('pg_work_process') ? pw_process_steps() : array();
$pw_visit = pw_text('work_visit_text');
$pw_data = array();
foreach ($pw_projects as $pw_project) {
    $pw_images = pw_project_images($pw_project);
    $pw_data[] = array(
        'title' => $pw_project['title'],
        'tag' => $pw_project['tag'],
        'text' => $pw_project['excerpt'],
        'services' => $pw_project['services'],
        'url' => $pw_project['url'],
        'host' => $pw_project['host'],
        'images' => $pw_images,
    );
}
get_header();

pw_pg_hero('work', empty($pw_filters) ? null : function () use ($pw_filters) {
    ?>
    <div class="pg-filters" role="group" aria-label="<?php echo esc_attr(pw_text('pg_work_filter_label')); ?>" data-work-filters>
        <button class="pg-filters__btn is-active" type="button" aria-pressed="true" data-work-filter=""><?php pw_e('pg_work_filter_all'); ?></button>
        <?php foreach ($pw_filters as $pw_filter) : ?>
            <button class="pg-filters__btn" type="button" aria-pressed="false" data-work-filter="<?php echo esc_attr($pw_filter['slug']); ?>"><?php echo esc_html($pw_filter['label']); ?></button>
        <?php endforeach; ?>
    </div>
    <?php
});
?>

<section class="pg-work" id="projects" aria-label="<?php echo esc_attr(pw_text('pg_work_hero_eyebrow')); ?>">
    <div class="pw-container">
        <?php if (empty($pw_projects)) : ?>
            <p class="pg-work__empty"><?php pw_e('pg_work_empty_text'); ?></p>
        <?php else : ?>
            <ul class="pg-work__grid" data-work-grid>
                <?php foreach ($pw_projects as $pw_i => $pw_project) : ?>
                    <?php
                    $pw_count = count($pw_data[$pw_i]['images']);
                    $pw_slugs = array_map('sanitize_title', $pw_project['services']);
                    ?>
                    <li class="pg-proj<?php echo 0 === $pw_i ? ' is-lead' : ''; ?>" data-reveal style="--i:<?php echo (int) min($pw_i, 6); ?>" data-work-card data-services="<?php echo esc_attr(implode(' ', $pw_slugs)); ?>">
                        <div class="pg-proj__media">
                            <?php if ($pw_project['shot']) : ?>
                                <?php echo wp_get_attachment_image($pw_project['shot'], 'large', false, array(
                                    'class' => 'pg-proj__img',
                                    'loading' => $pw_i < 2 ? 'eager' : 'lazy',
                                    'decoding' => 'async',
                                    'sizes' => '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 480px',
                                    'alt' => '',
                                )); ?>
                            <?php else : ?>
                                <span class="pg-proj__placeholder" aria-hidden="true"><?php echo esc_html('' !== $pw_project['host'] ? $pw_project['host'] : $pw_project['title']); ?></span>
                            <?php endif; ?>
                            <?php if ($pw_count > 1) : ?>
                                <span class="pg-proj__count"><?php echo pw_icon('image'); ?><?php echo esc_html($pw_count . ' ' . pw_text('pg_work_photos_text')); ?></span>
                            <?php endif; ?>
                            <span class="pg-proj__view" aria-hidden="true"><?php pw_e('pg_work_view_text'); ?></span>
                        </div>
                        <div class="pg-proj__body">
                            <?php if ('' !== $pw_project['tag']) : ?>
                                <p class="pg-proj__tag"><?php echo esc_html($pw_project['tag']); ?></p>
                            <?php endif; ?>
                            <h2 class="pg-proj__title">
                                <button class="pg-proj__open" type="button" aria-haspopup="dialog" data-work-open="<?php echo (int) $pw_i; ?>"><?php echo esc_html($pw_project['title']); ?><span class="screen-reader-text"> (<?php pw_e('pg_work_view_text'); ?>)</span></button>
                            </h2>
                            <?php if ('' !== $pw_project['excerpt']) : ?>
                                <p class="pg-proj__text"><?php echo esc_html($pw_project['excerpt']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($pw_project['services'])) : ?>
                                <ul class="pg-proj__tags">
                                    <?php foreach ($pw_project['services'] as $pw_service) : ?>
                                        <li><?php echo esc_html($pw_service); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <script type="application/json" id="pw-work-data"><?php echo wp_json_encode($pw_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>

            <dialog class="pg-modal" aria-labelledby="pg-modal-title" data-work-modal>
                <div class="pg-modal__box">
                    <div class="pg-modal__stage">
                        <div class="pg-modal__view">
                            <ul class="pg-modal__track" tabindex="0" aria-label="Project pictures" data-work-track></ul>
                            <button class="pg-modal__nav pg-modal__nav--prev" type="button" aria-label="Previous picture" data-work-prev><?php echo pw_icon('chevron-left'); ?></button>
                            <button class="pg-modal__nav pg-modal__nav--next" type="button" aria-label="Next picture" data-work-next><?php echo pw_icon('chevron-right'); ?></button>
                            <p class="pg-modal__count" aria-live="polite" data-work-count></p>
                        </div>
                        <ul class="pg-modal__thumbs" aria-label="Choose a picture" data-work-thumbs></ul>
                    </div>
                    <div class="pg-modal__info">
                        <p class="pg-modal__tag" data-work-tag></p>
                        <h2 class="pg-modal__title" id="pg-modal-title" data-work-title></h2>
                        <p class="pg-modal__text" data-work-text></p>
                        <ul class="pg-modal__services" data-work-services></ul>
                        <?php if ('' !== $pw_visit) : ?>
                            <a class="pw-btn pw-btn--primary pg-modal__visit" href="#" target="_blank" rel="noopener noreferrer" data-work-visit hidden><span class="pw-btn__label"><?php echo esc_html($pw_visit); ?><span class="screen-reader-text"> (opens in a new tab)</span></span><span class="pw-btn__icon" aria-hidden="true"><?php echo pw_icon('external'); ?></span></a>
                        <?php endif; ?>
                    </div>
                    <button class="pg-modal__close" type="button" aria-label="Close" data-work-close><?php echo pw_icon('close'); ?></button>
                </div>
            </dialog>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($pw_steps)) : ?>
<section class="pw-section pw-section--light pg-process" id="process">
    <div class="pw-container">
        <div class="pg-process__head">
            <div>
                <?php pw_eyebrow('process_eyebrow'); ?>
                <?php pw_heading(pw_text('process_title')); ?>
            </div>
            <?php if ('' !== pw_text('pg_work_process_btn_text')) : ?>
                <div data-reveal><?php pw_button('pg_work_process_btn_text', 'pg_work_process_btn_link', 'dark'); ?></div>
            <?php endif; ?>
        </div>
        <ol class="pg-process__list" data-stagger>
            <?php foreach ($pw_steps as $pw_i => $pw_step) : ?>
                <li class="pg-process__step" data-reveal style="--i:<?php echo (int) $pw_i; ?>">
                    <h3 class="pg-process__title"><?php echo esc_html($pw_step['title']); ?></h3>
                    <p class="pg-process__text"><?php echo esc_html($pw_step['text']); ?></p>
                    <span class="pg-process__num" aria-hidden="true"><?php echo (int) ($pw_i + 1); ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<?php
pw_pg_contact('work');
get_footer();
