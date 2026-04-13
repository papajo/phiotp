<?php
/**
 * Archive artifact template for PhiOTP theme
 */
get_header();
?>

<section class="page-hero" style="height: 40vh; min-height: 300px;">
    <div class="page-hero__bg" style="background-color: var(--color-bg-dark);"></div>
    <div class="page-hero__content">
        <h1 class="page-hero__title reveal"><?php post_type_archive_title(); ?></h1>
    </div>
</section>

<section class="latest-posts" style="padding-top: var(--space-xl);">
    <div class="masonry-grid stagger-children">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                $terms = get_the_terms(get_the_ID(), 'artifact_category');
                $cat_name = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : '';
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
                            <?php if (has_excerpt()) : ?>
                                <p class="masonry-item__excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </article>
        <?php
            endwhile;

            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => '&larr;',
                'next_text' => '&rarr;',
            ));
        else :
        ?>
            <div class="masonry-item" style="grid-column: 1 / -1;">
                <div class="masonry-item__content" style="text-align: center; padding: 4rem;">
                    <h3><?php esc_html_e('No artifacts found', 'phiotp'); ?></h3>
                    <p style="color: var(--color-text-muted);"><?php esc_html_e('Add some photography artifacts to see them here.', 'phiotp'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
