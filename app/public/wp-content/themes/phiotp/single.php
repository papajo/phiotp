<?php
/**
 * Single post template for PhiOTP theme
 */
get_header();
?>

<?php while (have_posts()) : the_post(); ?>

<!-- Full-screen Hero -->
<section class="single-hero">
    <div class="single-hero__bg">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('phiotp-hero', array('loading' => 'eager', 'fetchpriority' => 'high')); ?>
        <?php else : ?>
            <div style="width:100%;height:100%;background:var(--color-bg-dark);"></div>
        <?php endif; ?>
    </div>

    <div class="single-hero__content">
        <div class="single-hero__categories">
            <?php
            $categories = get_the_category();
            if (!empty($categories)) :
                foreach (array_slice($categories, 0, 3) as $cat) :
            ?>
                    <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"><?php echo esc_html($cat->name); ?></a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <h1 class="single-hero__title reveal"><?php the_title(); ?></h1>
        <time class="single-hero__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
            <?php echo esc_html(get_the_date()); ?>
        </time>
    </div>
</section>

<!-- Post Content -->
<div class="post-content-area">
    <article id="post-<?php the_ID(); ?>" <?php post_class('post-content'); ?>>
        <div class="entry-content">
            <?php the_content(); ?>
        </div>

        <?php
        wp_link_pages(array(
            'before' => '<div class="page-links"><span>' . esc_html__('Pages:', 'phiotp') . '</span>',
            'after'  => '</div>',
        ));
        ?>
    </article>
</div>

<!-- Sidebar - Latest Posts -->
<aside class="post-sidebar">
    <h3 class="post-sidebar__title reveal"><?php esc_html_e('More Stories', 'phiotp'); ?></h3>
    <div class="sidebar-posts-grid stagger-children">
        <?php
        $sidebar_posts = get_posts(array(
            'numberposts'      => 20,
            'post_type'        => 'post',
            'post_status'      => 'publish',
            'post__not_in'     => array(get_the_ID()),
            'suppress_filters' => false,
        ));

        if (!empty($sidebar_posts)) :
            foreach ($sidebar_posts as $sp) :
        ?>
                <article class="sidebar-post-card reveal">
                    <a href="<?php echo esc_url(get_permalink($sp->ID)); ?>">
                        <?php if (has_post_thumbnail($sp->ID)) : ?>
                            <?php echo get_the_post_thumbnail($sp->ID, 'phiotp-card-portrait', array('loading' => 'lazy')); ?>
                        <?php else : ?>
                            <div style="width:100%;height:100%;background:var(--color-bg-alt);"></div>
                        <?php endif; ?>
                        <div class="sidebar-post-card__overlay">
                            <h4 class="sidebar-post-card__title"><?php echo esc_html(get_the_title($sp->ID)); ?></h4>
                            <span class="sidebar-post-card__date"><?php echo esc_html(get_the_date('', $sp->ID)); ?></span>
                        </div>
                    </a>
                </article>
        <?php
            endforeach;
            wp_reset_postdata();
        endif;
        ?>
    </div>
</aside>

<!-- Post Navigation -->
<nav class="post-navigation" aria-label="<?php esc_attr_e('Post Navigation', 'phiotp'); ?>">
    <div class="post-nav-grid">
        <?php
        $prev_post = get_previous_post();
        $next_post = get_next_post();
        ?>

        <?php if (!empty($prev_post)) : ?>
            <div class="post-nav-card reveal--left reveal">
                <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>">
                    <?php if (has_post_thumbnail($prev_post->ID)) : ?>
                        <?php echo get_the_post_thumbnail($prev_post->ID, 'phiotp-card', array('loading' => 'lazy')); ?>
                    <?php else : ?>
                        <div style="width:100%;height:100%;background:var(--color-bg-dark);"></div>
                    <?php endif; ?>
                    <div class="post-nav-card__overlay">
                        <span class="post-nav-card__label"><?php esc_html_e('Previous', 'phiotp'); ?></span>
                        <h3 class="post-nav-card__title"><?php echo esc_html(get_the_title($prev_post->ID)); ?></h3>
                    </div>
                </a>
            </div>
        <?php else : ?>
            <div></div>
        <?php endif; ?>

        <?php if (!empty($next_post)) : ?>
            <div class="post-nav-card reveal--right reveal">
                <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>">
                    <?php if (has_post_thumbnail($next_post->ID)) : ?>
                        <?php echo get_the_post_thumbnail($next_post->ID, 'phiotp-card', array('loading' => 'lazy')); ?>
                    <?php else : ?>
                        <div style="width:100%;height:100%;background:var(--color-bg-dark);"></div>
                    <?php endif; ?>
                    <div class="post-nav-card__overlay">
                        <span class="post-nav-card__label"><?php esc_html_e('Next', 'phiotp'); ?></span>
                        <h3 class="post-nav-card__title"><?php echo esc_html(get_the_title($next_post->ID)); ?></h3>
                    </div>
                </a>
            </div>
        <?php else : ?>
            <div></div>
        <?php endif; ?>
    </div>
</nav>

<?php endwhile; ?>

<?php get_footer(); ?>
