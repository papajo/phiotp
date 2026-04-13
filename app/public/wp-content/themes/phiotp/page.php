<?php
/**
 * Page template for PhiOTP theme
 */
get_header();
?>

<?php while (have_posts()) : the_post(); ?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="page-hero__bg">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('phiotp-hero', array('loading' => 'eager')); ?>
        <?php else : ?>
            <div style="width:100%;height:100%;background:var(--color-bg-dark);"></div>
        <?php endif; ?>
    </div>

    <div class="page-hero__content">
        <h1 class="page-hero__title reveal"><?php the_title(); ?></h1>
    </div>
</section>

<!-- Page Content -->
<div class="page-content-area">
    <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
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

<!-- Geometric Separator -->
<div class="geometric-separator" aria-hidden="true">
    <div class="geometric-separator__line"></div>
    <div class="geometric-separator__diamond"></div>
    <div class="geometric-separator__line"></div>
</div>

<!-- Editorial Sections from child pages or ACF -->
<?php
$children = get_posts(array(
    'post_type'    => 'page',
    'post_parent'  => get_the_ID(),
    'numberposts'  => -1,
    'orderby'      => 'menu_order',
    'order'        => 'ASC',
));

if (!empty($children)) :
    $section_index = 0;
    foreach ($children as $child) :
        $reverse_class = ($section_index % 2 === 1) ? ' reverse' : '';
        $image_side = ($section_index % 2 === 0) ? 'left' : 'right';
?>
        <section class="editorial-section">
            <div class="editorial-row<?php echo esc_attr($reverse_class); ?>">
                <div class="editorial-row__text reveal--<?php echo ($section_index % 2 === 0) ? 'left' : 'right'; ?> reveal">
                    <h3><?php echo esc_html(get_the_title($child->ID)); ?></h3>
                    <?php
                    $content = apply_filters('the_content', $child->post_content);
                    echo wp_kses_post($content);
                    ?>
                </div>
                <?php if (has_post_thumbnail($child->ID)) : ?>
                    <div class="editorial-row__image reveal--scale reveal">
                        <?php echo get_the_post_thumbnail($child->ID, 'phiotp-bento-large', array('loading' => 'lazy')); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($section_index < count($children) - 1) : ?>
            <div class="geometric-separator" aria-hidden="true">
                <div class="geometric-separator__line"></div>
                <div class="geometric-separator__diamond"></div>
                <div class="geometric-separator__line"></div>
            </div>
        <?php endif; ?>
<?php
        $section_index++;
    endforeach;
    wp_reset_postdata();
endif;
?>

<?php endwhile; ?>

<?php get_footer(); ?>
