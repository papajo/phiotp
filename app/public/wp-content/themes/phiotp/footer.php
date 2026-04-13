<?php
/**
 * Footer template for PhiOTP theme
 */
?>
</main>

<footer class="site-footer" role="contentinfo">
    <div class="footer-bento">
        <div class="footer-brand">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-brand__logo" rel="home">
                <?php echo esc_html(get_bloginfo('name') ?: 'PhiOTP'); ?>
            </a>
            <p class="footer-brand__desc">
                <?php echo esc_html(get_theme_mod('footer_description', esc_html__("Visual storytelling through the art of photography. Capturing life's most beautiful and fleeting moments.", 'phiotp'))); ?>
            </p>
            <div class="footer-social">
                <?php
                $social_networks = array('instagram', 'twitter', 'facebook', 'youtube', 'pinterest', 'linkedin');
                $social_icons = array(
                    'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
                    'twitter'   => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>',
                    'facebook'  => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
                    'youtube'   => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19.13C5.12 19.56 12 19.56 12 19.56s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>',
                    'pinterest' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.08 2.46 7.58 5.97 9.12-.08-.72-.16-1.83.03-2.62.17-.71 1.12-4.74 1.12-4.74s-.29-.57-.29-1.42c0-1.33.77-2.33 1.74-2.33.82 0 1.21.61 1.21 1.35 0 .82-.52 2.05-.79 3.19-.22.95.48 1.72 1.42 1.72 1.71 0 3.02-1.8 3.02-4.39 0-2.3-1.65-3.91-4.01-3.91-2.73 0-4.34 2.05-4.34 4.17 0 .83.32 1.71.72 2.19.08.1.09.18.07.28-.07.31-.24.99-.28 1.13-.04.19-.15.23-.34.14C6.79 14.67 6.01 12.85 6.01 11.5c0-3.06 2.22-5.87 6.41-5.87 3.37 0 5.98 2.4 5.98 5.61 0 3.35-2.11 6.05-5.04 6.05-.98 0-1.91-.51-2.22-1.12l-.61 2.31c-.22.85-.81 1.92-1.21 2.57.91.28 1.88.43 2.88.43 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>',
                    'linkedin'  => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
                );
                foreach ($social_networks as $network) :
                    $url = get_theme_mod('social_' . $network, '');
                    if ($url) :
                ?>
                        <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr(ucfirst($network)); ?>">
                            <?php echo $social_icons[$network]; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="footer-nav">
            <h3 class="footer-nav__title"><?php esc_html_e('Navigation', 'phiotp'); ?></h3>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => '',
                'fallback_cb'    => false,
                'depth'          => 1,
            ));
            ?>
        </div>

        <div class="footer-nav">
            <h3 class="footer-nav__title"><?php esc_html_e('Gallery', 'phiotp'); ?></h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Featured Work', 'phiotp'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Collections', 'phiotp'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Latest', 'phiotp'); ?></a></li>
            </ul>
        </div>

        <div class="footer-nav">
            <h3 class="footer-nav__title"><?php esc_html_e('Connect', 'phiotp'); ?></h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/about')); ?>"><?php esc_html_e('About', 'phiotp'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/contact')); ?>"><?php esc_html_e('Contact', 'phiotp'); ?></a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Book a Session', 'phiotp'); ?></a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html(get_bloginfo('name') ?: 'PhiOTP'); ?>. <?php esc_html_e('All rights reserved.', 'phiotp'); ?></p>
        <p><?php esc_html_e('Crafted with passion for visual storytelling', 'phiotp'); ?></p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
