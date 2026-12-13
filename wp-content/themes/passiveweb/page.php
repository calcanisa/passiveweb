<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<section class="pw-page pw-section--light">
    <div class="pw-container pw-container--narrow">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('pw-article'); ?>>
                <h1 class="pw-page__title"><?php the_title(); ?></h1>
                <?php if (function_exists('pw_current_site_page') && in_array(pw_current_site_page(), array('terms', 'privacy'), true)) : ?>
                    <p class="pw-page__lead">Last updated <time datetime="<?php echo esc_attr(get_the_modified_date('Y-m-d')); ?>"><?php echo esc_html(get_the_modified_date('j F Y')); ?></time></p>
                <?php endif; ?>
                <div class="pw-prose">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
<?php
get_footer();
