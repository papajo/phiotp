<?php
/**
 * Main index / fallback template for PhiOTP theme
 */
get_header();
?>

<?php if (is_home() && !is_front_page()) : ?>
    <section class="page-hero" style="height: 40vh; min-height: 300px;">
        <div class="page-hero__bg" style="background-color: var(--color-bg-dark);"></div>
        <div class="page-hero__content">
            <h1 class="page-hero__title reveal"><?php single_post_title(); ?></h1>
        </div>
    </section>
<?php endif; ?>

<section class="latest-posts" style="padding-top: var(--space-xl);">
    <?php if (is_home() && is_front_page()) : ?>
        <div class="section-header reveal">
            <h2><?php esc_html_e('Stories', 'phiotp'); ?></h2>
        </div>
    <?php endif; ?>

    <div class="masonry-grid stagger-children">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                $categories = get_the_category();
                $cat_name = !empty($categories) ? $categories[0]->name : '';
        ?>
                <article class="masonry-item reveal" <?php post_class(); ?>>
                    <a href="<?php the_permalink(); ?>">
                        <div class="masonry-item__img">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('phiotp-card', array('loading' => 'lazy')); ?>
                            <?php else : ?>
                                <div style="background-color: var(--color-bg-alt); aspect-ratio: 4/3;"></div>
                            <?php endif; ?>
                        </div>
                        <div class="masonry-item__content">
                            <div class="masonry-item__meta">
                                <?php if ($cat_name) : ?>
                                    <span><?php echo esc_html($cat_name); ?></span>
                                    <span>&middot;</span>
                                <?php endif; ?>
                                <span><?php echo esc_html(get_the_date()); ?></span>
                            </div>
                            <h3 class="masonry-item__title"><?php the_title(); ?></h3>
                            <p class="masonry-item__excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
                        </div>
                    </a>
                </article>
        <?php
            endwhile;

            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => sprintf(
                    '<span class="screen-reader-text">%s</span> &larr;',
                    esc_html__('Previous page', 'phiotp')
                ),
                'next_text' => sprintf(
                    '<span class="screen-reader-text">%s</span> &rarr;',
                    esc_html__('Next page', 'phiotp')
                ),
            ));
        else :
        ?>
            <div class="masonry-item" style="grid-column: 1 / -1;">
                <div class="masonry-item__content" style="text-align: center; padding: 4rem;">
                    <h3 style="margin-bottom: 1rem;"><?php esc_html_e('No posts found', 'phiotp'); ?></h3>
                    <p style="color: var(--color-text-muted);"><?php esc_html_e('It looks like nothing has been published yet. Check back soon for new stories.', 'phiotp'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
