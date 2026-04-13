<?php
/**
 * Single artifact template for PhiOTP theme
 */
get_header();
?>

<?php while (have_posts()) : the_post();
    $subtitle = get_post_meta(get_the_ID(), '_artifact_subtitle', true);
    $client = get_post_meta(get_the_ID(), '_artifact_client', true);
    $location = get_post_meta(get_the_ID(), '_artifact_location', true);
    $camera = get_post_meta(get_the_ID(), '_artifact_camera', true);
    $artifact_date = get_post_meta(get_the_ID(), '_artifact_date', true);
    $gallery_ids = get_post_meta(get_the_ID(), '_artifact_gallery_ids', true);
    $terms = get_the_terms(get_the_ID(), 'artifact_category');
?>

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
            <?php if (!empty($terms) && !is_wp_error($terms)) : foreach ($terms as $term) : ?>
                <a href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a>
            <?php endforeach; endif; ?>
        </div>

        <h1 class="single-hero__title reveal"><?php the_title(); ?></h1>
        <?php if ($subtitle) : ?>
            <p class="single-hero__date" style="font-size: var(--fs-h4); margin-bottom: 0.5rem;"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
        <time class="single-hero__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
            <?php echo esc_html($artifact_date ?: get_the_date()); ?>
        </time>
    </div>
</section>

<!-- Artifact Details -->
<div class="post-content-area" style="padding-bottom: 0;">
    <div class="post-content">
        <?php if ($client || $location || $camera) : ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-lg); padding: var(--space-md); background: var(--color-bg-alt); border-radius: var(--radius-md);">
                <?php if ($client) : ?><div><strong style="font-size: var(--fs-caption); text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px;"><?php esc_html_e('Client', 'phiotp'); ?></strong><?php echo esc_html($client); ?></div><?php endif; ?>
                <?php if ($location) : ?><div><strong style="font-size: var(--fs-caption); text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px;"><?php esc_html_e('Location', 'phiotp'); ?></strong><?php echo esc_html($location); ?></div><?php endif; ?>
                <?php if ($camera) : ?><div><strong style="font-size: var(--fs-caption); text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px;"><?php esc_html_e('Equipment', 'phiotp'); ?></strong><?php echo esc_html($camera); ?></div><?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </div>
</div>

<!-- Gallery -->
<?php if (!empty($gallery_ids)) :
    $ids = array_filter(explode(',', $gallery_ids));
    if (!empty($ids)) :
?>
    <div style="padding: var(--space-lg) 0;">
        <div style="max-width: var(--container-wide); margin: 0 auto; padding: 0 var(--space-md);">
            <div class="inline-gallery" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-sm);">
                <?php foreach ($ids as $id) :
                    $img = wp_get_attachment_image($id, 'phiotp-card', false, array('loading' => 'lazy'));
                    if ($img) echo $img;
                endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; endif; ?>

<!-- Related Artifacts -->
<?php
$related = get_posts(array(
    'numberposts'      => 4,
    'post_type'        => 'artifact',
    'post_status'      => 'publish',
    'post__not_in'     => array(get_the_ID()),
    'suppress_filters' => false,
    'orderby'         => 'rand',
));

if (!empty($related)) :
?>
<aside class="post-sidebar" style="padding-top: var(--space-xl);">
    <h3 class="post-sidebar__title reveal"><?php esc_html_e('More Work', 'phiotp'); ?></h3>
    <div class="sidebar-posts-grid stagger-children">
        <?php foreach ($related as $rp) : ?>
            <article class="sidebar-post-card reveal">
                <a href="<?php echo esc_url(get_permalink($rp->ID)); ?>">
                    <?php if (has_post_thumbnail($rp->ID)) : ?>
                        <?php echo get_the_post_thumbnail($rp->ID, 'phiotp-card-portrait', array('loading' => 'lazy')); ?>
                    <?php else : ?>
                        <div style="width:100%;height:100%;background:var(--color-bg-alt);"></div>
                    <?php endif; ?>
                    <div class="sidebar-post-card__overlay">
                        <h4 class="sidebar-post-card__title"><?php echo esc_html(get_the_title($rp->ID)); ?></h4>
                    </div>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</aside>
<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
