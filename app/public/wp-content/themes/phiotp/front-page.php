<?php
/**
 * Homepage template for PhiOTP theme
 */
get_header();
?>

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="hero__parallax-layer" data-parallax="0.3">
        <div class="hero__bg">
            <?php
            $hero_image = PHIOTP_URI . '/assets/images/hero-section.png';
            ?>
            <img src="<?php echo esc_url($hero_image); ?>"
                 alt="<?php echo esc_attr(get_bloginfo('name') ?: 'PhiOTP'); ?>"
                 loading="eager"
                 fetchpriority="high" />
        </div>
    </div>

    <div class="hero__content">
        <h1 class="hero__title reveal"><?php echo esc_html(get_theme_mod('hero_title', esc_html__('Capturing Moments, Telling Stories', 'phiotp'))); ?></h1>
        <p class="hero__subtitle reveal"><?php echo esc_html(get_theme_mod('hero_subtitle', esc_html__('A visual journey through the lens, where every frame tells a story.', 'phiotp'))); ?></p>
        <a href="<?php echo esc_url(get_theme_mod('hero_cta_url', '#featured-work')); ?>" class="hero__cta reveal">
            <?php echo esc_html(get_theme_mod('hero_cta_text', esc_html__('View Work', 'phiotp'))); ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>

    <div class="hero__scroll-indicator" aria-hidden="true">
        <span><?php esc_html_e('Scroll', 'phiotp'); ?></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
</section>

<!-- Featured Work Section -->
<section class="featured-work" id="featured-work">
    <div class="section-header reveal">
        <h2><?php esc_html_e('Featured Work', 'phiotp'); ?></h2>
        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>" class="section-header__link">
            <?php esc_html_e('View All', 'phiotp'); ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>

    <div class="bento-grid stagger-children">
        <?php
        $featured_artifacts = get_posts(array(
            'numberposts'      => 6,
            'post_type'        => 'artifact',
            'post_status'      => 'publish',
            'meta_key'         => '_artifact_featured',
            'meta_value'       => '1',
            'suppress_filters' => false,
            'orderby'         => array('menu_order' => 'ASC', 'date' => 'DESC'),
        ));

        if (empty($featured_artifacts)) :
            $featured_artifacts = get_posts(array(
                'numberposts'      => 6,
                'post_type'        => 'artifact',
                'post_status'      => 'publish',
                'suppress_filters' => false,
                'orderby'         => array('menu_order' => 'ASC', 'date' => 'DESC'),
            ));
        endif;

        if (empty($featured_artifacts)) :
            $featured_artifacts = get_posts(array(
                'numberposts'      => 6,
                'post_type'        => 'post',
                'post_status'      => 'publish',
                'suppress_filters' => false,
            ));
        endif;

        if (!empty($featured_artifacts)) :
            $count = 0;
            foreach ($featured_artifacts as $post) :
                setup_postdata($post);
                $count++;
                $thumb_size = ($count === 1) ? 'phiotp-bento-large' : 'phiotp-bento-small';
                $terms = get_the_terms($post->ID, 'artifact_category');
                if (empty($terms) || is_wp_error($terms)) {
                    $cats = get_the_category($post->ID);
                    $cat_name = !empty($cats) ? $cats[0]->name : '';
                } else {
                    $cat_name = $terms[0]->name;
                }
                $subtitle = get_post_meta($post->ID, '_artifact_subtitle', true);
        ?>
                <article class="bento-item reveal--scale reveal" <?php post_class('', $post->ID); ?>>
                    <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                        <?php if (has_post_thumbnail($post->ID)) : ?>
                            <?php echo get_the_post_thumbnail($post->ID, $thumb_size, array('class' => 'bento-item__img')); ?>
                        <?php else : ?>
                            <div class="bento-item__img" style="background-color: var(--color-bg-alt);"></div>
                        <?php endif; ?>
                        <div class="bento-item__overlay">
                            <h3 class="bento-item__title"><?php echo esc_html(get_the_title($post->ID)); ?></h3>
                            <?php if ($cat_name) : ?>
                                <span class="bento-item__count"><?php echo esc_html($cat_name); ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                </article>
        <?php
            endforeach;
            wp_reset_postdata();
        else :
        ?>
            <div class="bento-item reveal--scale reveal" style="grid-column: span 2;">
                <div class="bento-item__img" style="background-color: var(--color-bg-alt); display: flex; align-items: center; justify-content: center;">
                    <p style="color: var(--color-text-muted); text-align: center; padding: 2rem;"><?php esc_html_e('Add artifacts or posts to see your featured work here.', 'phiotp'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- About Section -->
<section class="about-section" id="about">
    <div class="about-inner">
        <div class="about-image reveal--left reveal">
            <div class="about-image__main">
                <?php
                $about_page = get_page_by_path('about');
                if ($about_page && has_post_thumbnail($about_page->ID)) :
                    echo get_the_post_thumbnail($about_page->ID, 'phiotp-bento-large', array('class' => ''));
                else :
                ?>
                    <img src="<?php echo esc_url(PHIOTP_URI . '/assets/images/about-placeholder.jpg'); ?>"
                         alt="<?php esc_attr_e('About the photographer', 'phiotp'); ?>"
                         loading="lazy" />
                <?php endif; ?>
            </div>
        </div>

        <div class="about-content reveal--right reveal">
            <span class="about-content__label"><?php echo esc_html(get_theme_mod('about_label', esc_html__('About the Photographer', 'phiotp'))); ?></span>
            <h2 class="about-content__title"><?php echo esc_html(get_theme_mod('about_title', esc_html__('The Art of Seeing', 'phiotp'))); ?></h2>
            <p class="about-content__text"><?php echo esc_html(get_theme_mod('about_text', esc_html__("Photography is more than capturing images—it's about preserving emotions, freezing fleeting moments, and revealing the extraordinary within the ordinary. Every frame is a story waiting to be told.", 'phiotp'))); ?></p>
            <a href="<?php echo esc_url(home_url('/about')); ?>" class="about-content__cta">
                <?php esc_html_e('Learn More', 'phiotp'); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section" id="faq">
    <div class="faq-inner">
        <div class="section-header">
            <h2 class="reveal"><?php esc_html_e('Questions & Answers', 'phiotp'); ?></h2>
        </div>

        <div class="faq-list">
            <div class="faq-item reveal">
                <button class="faq-item__question" aria-expanded="false">
                    <span><?php esc_html_e('What type of photography do you specialize in?', 'phiotp'); ?></span>
                    <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__answer">
                    <p><?php esc_html_e('I specialize in editorial, lifestyle, and fine art photography. My work spans portraiture, landscapes, and documentary-style visual storytelling, always with an emphasis on natural light and authentic moments.', 'phiotp'); ?></p>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-item__question" aria-expanded="false">
                    <span><?php esc_html_e('How do I book a photography session?', 'phiotp'); ?></span>
                    <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__answer">
                    <p><?php esc_html_e('You can reach out through the contact form on this website or send a direct message via my social media channels. I typically respond within 24 hours to discuss your vision and schedule a session.', 'phiotp'); ?></p>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-item__question" aria-expanded="false">
                    <span><?php esc_html_e('What should I expect during a photoshoot?', 'phiotp'); ?></span>
                    <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__answer">
                    <p><?php esc_html_e('Every session is a collaborative experience. I aim to create a relaxed, creative atmosphere where you can be yourself. We will discuss the concept and mood beforehand, and during the shoot I will guide you while leaving space for organic, spontaneous moments.', 'phiotp'); ?></p>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-item__question" aria-expanded="false">
                    <span><?php esc_html_e('How long does it take to receive final images?', 'phiotp'); ?></span>
                    <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__answer">
                    <p><?php esc_html_e('Turnaround time is typically 2-3 weeks for portrait sessions and 4-6 weeks for larger projects or events. I take great care in the editing process to ensure each image meets the highest standard. Rush delivery is available upon request.', 'phiotp'); ?></p>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-item__question" aria-expanded="false">
                    <span><?php esc_html_e('Do you offer prints or only digital files?', 'phiotp'); ?></span>
                    <span class="faq-item__icon" aria-hidden="true"></span>
                </button>
                <div class="faq-item__answer">
                    <p><?php esc_html_e('Both. All packages include high-resolution digital files, and I also offer curated fine art prints through a professional lab. From small format to large gallery wraps, each print is produced with archival-quality materials for lasting beauty.', 'phiotp'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Posts Section -->
<section class="latest-posts" id="latest-posts">
    <div class="section-header reveal">
        <h2><?php esc_html_e('Latest Stories', 'phiotp'); ?></h2>
        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>" class="section-header__link">
            <?php esc_html_e('View All', 'phiotp'); ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>

    <div class="masonry-grid stagger-children">
        <?php
        $latest_posts = get_posts(array(
            'numberposts'      => 10,
            'post_type'        => 'post',
            'post_status'      => 'publish',
            'suppress_filters' => false,
        ));

        if (!empty($latest_posts)) :
            foreach ($latest_posts as $post) :
                setup_postdata($post);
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
            endforeach;
            wp_reset_postdata();
        else :
        ?>
            <div class="masonry-item reveal">
                <div class="masonry-item__content" style="text-align: center; padding: 3rem;">
                    <p style="color: var(--color-text-muted);"><?php esc_html_e('No posts yet. Start publishing to see your stories here.', 'phiotp'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
