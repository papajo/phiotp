<?php
if (!defined('ABSPATH')) {
    exit;
}

class PhiOTP_Admin_Page {

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_menu_pages'));
        add_action('admin_init', array(__CLASS__, 'register_init'));
    }

    public static function add_menu_pages() {
        add_menu_page(
            esc_html__('PhiOTP Manager', 'phiotp-manager'),
            esc_html__('PhiOTP', 'phiotp-manager'),
            'manage_options',
            'phiotp-manager',
            array(__CLASS__, 'render_dashboard'),
            'dashicons-camera',
            3
        );

        add_submenu_page(
            'phiotp-manager',
            esc_html__('Dashboard', 'phiotp-manager'),
            esc_html__('Dashboard', 'phiotp-manager'),
            'manage_options',
            'phiotp-manager',
            array(__CLASS__, 'render_dashboard')
        );

        add_submenu_page(
            'phiotp-manager',
            esc_html__('Artifacts', 'phiotp-manager'),
            esc_html__('Artifacts', 'phiotp-manager'),
            'edit_posts',
            'edit.php?post_type=artifact'
        );

        add_submenu_page(
            'phiotp-manager',
            esc_html__('Add Artifact', 'phiotp-manager'),
            esc_html__('Add Artifact', 'phiotp-manager'),
            'edit_posts',
            'post-new.php?post_type=artifact'
        );

        add_submenu_page(
            'phiotp-manager',
            esc_html__('Categories', 'phiotp-manager'),
            esc_html__('Categories', 'phiotp-manager'),
            'manage_categories',
            'edit-tags.php?taxonomy=artifact_category&post_type=artifact'
        );

        add_submenu_page(
            'phiotp-manager',
            esc_html__('Pages', 'phiotp-manager'),
            esc_html__('Pages', 'phiotp-manager'),
            'edit_pages',
            'phiotp-manager-pages',
            array(__CLASS__, 'render_pages')
        );
    }

    public static function register_init() {
        if (isset($_GET['duplicated'])) {
            add_action('admin_notices', function () {
                echo '<div class="notice notice-success is-dismissible"><p>' . sprintf(
                    esc_html__('%d artifact(s) duplicated.', 'phiotp-manager'),
                    absint($_GET['duplicated'])
                ) . '</p></div>';
            });
        }
    }

    public static function render_dashboard() {
        $artifacts_count = wp_count_posts('artifact');
        $pages_count = wp_count_posts('page');
        $categories = get_terms(array('taxonomy' => 'artifact_category', 'hide_empty' => false));
        $recent_artifacts = get_posts(array(
            'post_type'      => 'artifact',
            'posts_per_page' => 5,
            'post_status'    => 'any',
        ));
        $recent_pages = get_posts(array(
            'post_type'      => 'page',
            'posts_per_page' => 5,
            'post_status'    => 'any',
        ));
        ?>
        <div class="wrap phiotp-dashboard" id="phiotp-dashboard">
            <div class="phiotp-dashboard-header">
                <div class="phiotp-dashboard-title">
                    <h1><?php esc_html_e('PhiOTP Manager', 'phiotp-manager'); ?></h1>
                    <p class="phiotp-dashboard-subtitle"><?php esc_html_e('Manage your photography portfolio, artifacts, and pages.', 'phiotp-manager'); ?></p>
                </div>
                <div class="phiotp-dashboard-actions">
                    <a href="<?php echo esc_url(admin_url('post-new.php?post_type=artifact')); ?>" class="button button-primary button-hero">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        <?php esc_html_e('Add Artifact', 'phiotp-manager'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('post-new.php?post_type=page')); ?>" class="button button-secondary button-hero">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        <?php esc_html_e('Add Page', 'phiotp-manager'); ?>
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="phiotp-stats-grid">
                <div class="phiotp-stat-card phiotp-stat-card--artifacts">
                    <div class="phiotp-stat-card__icon"><span class="dashicons dashicons-camera"></span></div>
                    <div class="phiotp-stat-card__content">
                        <span class="phiotp-stat-card__number"><?php echo esc_html((int)$artifacts_count->publish); ?></span>
                        <span class="phiotp-stat-card__label"><?php esc_html_e('Published Artifacts', 'phiotp-manager'); ?></span>
                    </div>
                    <div class="phiotp-stat-card__sub"><?php echo esc_html((int)$artifacts_count->draft); ?> <?php esc_html_e('drafts', 'phiotp-manager'); ?></div>
                </div>

                <div class="phiotp-stat-card phiotp-stat-card--pages">
                    <div class="phiotp-stat-card__icon"><span class="dashicons dashicons-media-default"></span></div>
                    <div class="phiotp-stat-card__content">
                        <span class="phiotp-stat-card__number"><?php echo esc_html((int)$pages_count->publish); ?></span>
                        <span class="phiotp-stat-card__label"><?php esc_html_e('Published Pages', 'phiotp-manager'); ?></span>
                    </div>
                    <div class="phiotp-stat-card__sub"><?php echo esc_html((int)$pages_count->draft); ?> <?php esc_html_e('drafts', 'phiotp-manager'); ?></div>
                </div>

                <div class="phiotp-stat-card phiotp-stat-card--categories">
                    <div class="phiotp-stat-card__icon"><span class="dashicons dashicons-category"></span></div>
                    <div class="phiotp-stat-card__content">
                        <span class="phiotp-stat-card__number"><?php echo esc_html(is_array($categories) ? count($categories) : 0); ?></span>
                        <span class="phiotp-stat-card__label"><?php esc_html_e('Categories', 'phiotp-manager'); ?></span>
                    </div>
                </div>

                <div class="phiotp-stat-card phiotp-stat-card--views">
                    <div class="phiotp-stat-card__icon"><span class="dashicons dashicons-visibility"></span></div>
                    <div class="phiotp-stat-card__content">
                        <span class="phiotp-stat-card__number"><a href="<?php echo esc_url(home_url('/')); ?>" target="_blank"><?php esc_html_e('View Site', 'phiotp-manager'); ?></a></span>
                        <span class="phiotp-stat-card__label"><?php esc_html_e('Live Preview', 'phiotp-manager'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="phiotp-quick-actions">
                <h2><?php esc_html_e('Quick Actions', 'phiotp-manager'); ?></h2>
                <div class="phiotp-quick-actions-grid">
                    <a href="<?php echo esc_url(admin_url('post-new.php?post_type=artifact')); ?>" class="phiotp-quick-action">
                        <span class="dashicons dashicons-plus"></span>
                        <?php esc_html_e('New Artifact', 'phiotp-manager'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('post-new.php?post_type=page')); ?>" class="phiotp-quick-action">
                        <span class="dashicons dashicons-plus"></span>
                        <?php esc_html_e('New Page', 'phiotp-manager'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=artifact_category&post_type=artifact')); ?>" class="phiotp-quick-action">
                        <span class="dashicons dashicons-category"></span>
                        <?php esc_html_e('Manage Categories', 'phiotp-manager'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('customize.php')); ?>" class="phiotp-quick-action">
                        <span class="dashicons dashicons-admin-customizer"></span>
                        <?php esc_html_e('Customize Theme', 'phiotp-manager'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('upload.php')); ?>" class="phiotp-quick-action">
                        <span class="dashicons dashicons-upload"></span>
                        <?php esc_html_e('Upload Images', 'phiotp-manager'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>" class="phiotp-quick-action">
                        <span class="dashicons dashicons-menu"></span>
                        <?php esc_html_e('Edit Menus', 'phiotp-manager'); ?>
                    </a>
                </div>
            </div>

            <!-- Two Column: Recent Artifacts + Recent Pages -->
            <div class="phiotp-recent-grid">
                <!-- Recent Artifacts -->
                <div class="phiotp-recent-panel">
                    <div class="phiotp-recent-panel__header">
                        <h2><?php esc_html_e('Recent Artifacts', 'phiotp-manager'); ?></h2>
                        <a href="<?php echo esc_url(admin_url('edit.php?post_type=artifact')); ?>"><?php esc_html_e('View All', 'phiotp-manager'); ?></a>
                    </div>
                    <div class="phiotp-recent-list">
                        <?php if (!empty($recent_artifacts)) : foreach ($recent_artifacts as $post) : ?>
                            <div class="phiotp-recent-item">
                                <div class="phiotp-recent-item__thumb">
                                    <?php echo get_the_post_thumbnail($post->ID, array(50, 50)) ?: '<span class="dashicons dashicons-format-image"></span>'; ?>
                                </div>
                                <div class="phiotp-recent-item__info">
                                    <strong><a href="<?php echo esc_url(get_edit_post_link($post->ID)); ?>"><?php echo esc_html(get_the_title($post->ID)); ?></a></strong>
                                    <span class="phiotp-recent-item__meta">
                                        <span class="phiotp-status phiotp-status--<?php echo esc_attr($post->post_status); ?>"><?php echo esc_html(ucfirst($post->post_status)); ?></span>
                                        &middot; <?php echo esc_html(get_the_date('', $post->ID)); ?>
                                    </span>
                                </div>
                                <div class="phiotp-recent-item__actions">
                                    <a href="<?php echo esc_url(get_edit_post_link($post->ID)); ?>" class="button button-small" title="<?php esc_attr_e('Edit', 'phiotp-manager'); ?>"><span class="dashicons dashicons-edit"></span></a>
                                    <a href="<?php echo esc_url(get_permalink($post->ID)); ?>" class="button button-small" target="_blank" title="<?php esc_attr_e('View', 'phiotp-manager'); ?>"><span class="dashicons dashicons-external"></span></a>
                                    <button type="button" class="button button-small phiotp-quick-delete" data-id="<?php echo esc_attr($post->ID); ?>" data-type="artifact" title="<?php esc_attr_e('Delete', 'phiotp-manager'); ?>"><span class="dashicons dashicons-trash"></span></button>
                                </div>
                            </div>
                        <?php endforeach; else : ?>
                            <p class="phiotp-empty"><?php esc_html_e('No artifacts yet. Add your first one!', 'phiotp-manager'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Pages -->
                <div class="phiotp-recent-panel">
                    <div class="phiotp-recent-panel__header">
                        <h2><?php esc_html_e('Recent Pages', 'phiotp-manager'); ?></h2>
                        <a href="<?php echo esc_url(admin_url('edit.php?post_type=page')); ?>"><?php esc_html_e('View All', 'phiotp-manager'); ?></a>
                    </div>
                    <div class="phiotp-recent-list">
                        <?php if (!empty($recent_pages)) : foreach ($recent_pages as $post) : ?>
                            <div class="phiotp-recent-item">
                                <div class="phiotp-recent-item__thumb">
                                    <?php echo get_the_post_thumbnail($post->ID, array(50, 50)) ?: '<span class="dashicons dashicons-media-default"></span>'; ?>
                                </div>
                                <div class="phiotp-recent-item__info">
                                    <strong><a href="<?php echo esc_url(get_edit_post_link($post->ID)); ?>"><?php echo esc_html(get_the_title($post->ID)); ?></a></strong>
                                    <span class="phiotp-recent-item__meta">
                                        <span class="phiotp-status phiotp-status--<?php echo esc_attr($post->post_status); ?>"><?php echo esc_html(ucfirst($post->post_status)); ?></span>
                                        &middot; <?php echo esc_html(get_the_date('', $post->ID)); ?>
                                    </span>
                                </div>
                                <div class="phiotp-recent-item__actions">
                                    <a href="<?php echo esc_url(get_edit_post_link($post->ID)); ?>" class="button button-small" title="<?php esc_attr_e('Edit', 'phiotp-manager'); ?>"><span class="dashicons dashicons-edit"></span></a>
                                    <a href="<?php echo esc_url(get_permalink($post->ID)); ?>" class="button button-small" target="_blank" title="<?php esc_attr_e('View', 'phiotp-manager'); ?>"><span class="dashicons dashicons-external"></span></a>
                                    <button type="button" class="button button-small phiotp-quick-delete" data-id="<?php echo esc_attr($post->ID); ?>" data-type="page" title="<?php esc_attr_e('Delete', 'phiotp-manager'); ?>"><span class="dashicons dashicons-trash"></span></button>
                                </div>
                            </div>
                        <?php endforeach; else : ?>
                            <p class="phiotp-empty"><?php esc_html_e('No pages yet. Create your first one!', 'phiotp-manager'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Inline Quick-Create Artifact Modal -->
            <div id="phiotp-quick-create-overlay" class="phiotp-modal-overlay" style="display:none;">
                <div class="phiotp-modal">
                    <div class="phiotp-modal__header">
                        <h2><?php esc_html_e('Quick Create Artifact', 'phiotp-manager'); ?></h2>
                        <button type="button" class="phiotp-modal__close">&times;</button>
                    </div>
                    <div class="phiotp-modal__body">
                        <div class="phiotp-form-group">
                            <label for="phiotp-quick-title"><?php esc_html_e('Title', 'phiotp-manager'); ?> *</label>
                            <input type="text" id="phiotp-quick-title" name="title" required class="regular-text" placeholder="<?php esc_attr_e('Enter artifact title...', 'phiotp-manager'); ?>" />
                        </div>
                        <div class="phiotp-form-row">
                            <div class="phiotp-form-group">
                                <label for="phiotp-quick-subtitle"><?php esc_html_e('Subtitle', 'phiotp-manager'); ?></label>
                                <input type="text" id="phiotp-quick-subtitle" name="subtitle" class="regular-text" />
                            </div>
                            <div class="phiotp-form-group">
                                <label for="phiotp-quick-category"><?php esc_html_e('Category', 'phiotp-manager'); ?></label>
                                <?php wp_dropdown_categories(array(
                                    'taxonomy'         => 'artifact_category',
                                    'name'             => 'phiotp-quick-category',
                                    'id'              => 'phiotp-quick-category',
                                    'show_option_none' => esc_html__('— Select —', 'phiotp-manager'),
                                    'option_none_value' => '',
                                    'hierarchical'    => true,
                                    'hide_empty'      => false,
                                    'class'           => 'regular-text',
                                )); ?>
                            </div>
                        </div>
                        <div class="phiotp-form-row">
                            <div class="phiotp-form-group">
                                <label for="phiotp-quick-location"><?php esc_html_e('Location', 'phiotp-manager'); ?></label>
                                <input type="text" id="phiotp-quick-location" name="location" class="regular-text" />
                            </div>
                            <div class="phiotp-form-group">
                                <label for="phiotp-quick-date"><?php esc_html_e('Date', 'phiotp-manager'); ?></label>
                                <input type="date" id="phiotp-quick-date" name="date" class="regular-text" />
                            </div>
                        </div>
                        <div class="phiotp-form-group">
                            <label for="phiotp-quick-excerpt"><?php esc_html_e('Excerpt', 'phiotp-manager'); ?></label>
                            <textarea id="phiotp-quick-excerpt" name="excerpt" rows="3" class="large-text"></textarea>
                        </div>
                        <div class="phiotp-form-group">
                            <label><?php esc_html_e('Featured Image', 'phiotp-manager'); ?></label>
                            <div class="phiotp-image-upload" id="phiotp-quick-image">
                                <div class="phiotp-image-preview" id="phiotp-quick-image-preview"></div>
                                <input type="hidden" name="thumbnail_id" id="phiotp-quick-thumbnail-id" value="" />
                                <button type="button" class="button" id="phiotp-quick-image-btn"><?php esc_html_e('Select Image', 'phiotp-manager'); ?></button>
                            </div>
                        </div>
                        <div class="phiotp-form-row">
                            <div class="phiotp-form-group">
                                <label for="phiotp-quick-status"><?php esc_html_e('Status', 'phiotp-manager'); ?></label>
                                <select id="phiotp-quick-status" name="status">
                                    <option value="draft"><?php esc_html_e('Draft', 'phiotp-manager'); ?></option>
                                    <option value="publish"><?php esc_html_e('Published', 'phiotp-manager'); ?></option>
                                </select>
                            </div>
                            <div class="phiotp-form-group">
                                <label>
                                    <input type="checkbox" name="featured" value="1" />
                                    <?php esc_html_e('Featured on Homepage', 'phiotp-manager'); ?>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="phiotp-modal__footer">
                        <button type="button" class="button" id="phiotp-quick-cancel"><?php esc_html_e('Cancel', 'phiotp-manager'); ?></button>
                        <button type="button" class="button button-primary" id="phiotp-quick-submit"><?php esc_html_e('Create Artifact', 'phiotp-manager'); ?></button>
                    </div>
                </div>
            </div>

            <!-- Inline Quick-Create Page Modal -->
            <div id="phiotp-quick-page-overlay" class="phiotp-modal-overlay" style="display:none;">
                <div class="phiotp-modal">
                    <div class="phiotp-modal__header">
                        <h2><?php esc_html_e('Quick Create Page', 'phiotp-manager'); ?></h2>
                        <button type="button" class="phiotp-modal__close">&times;</button>
                    </div>
                    <div class="phiotp-modal__body">
                        <div class="phiotp-form-group">
                            <label for="phiotp-page-title"><?php esc_html_e('Title', 'phiotp-manager'); ?> *</label>
                            <input type="text" id="phiotp-page-title" name="title" required class="regular-text" placeholder="<?php esc_attr_e('Enter page title...', 'phiotp-manager'); ?>" />
                        </div>
                        <div class="phiotp-form-row">
                            <div class="phiotp-form-group">
                                <label for="phiotp-page-status"><?php esc_html_e('Status', 'phiotp-manager'); ?></label>
                                <select id="phiotp-page-status" name="status">
                                    <option value="draft"><?php esc_html_e('Draft', 'phiotp-manager'); ?></option>
                                    <option value="publish"><?php esc_html_e('Published', 'phiotp-manager'); ?></option>
                                </select>
                            </div>
                            <div class="phiotp-form-group">
                                <label for="phiotp-page-template"><?php esc_html_e('Template', 'phiotp-manager'); ?></label>
                                <?php
                                $templates = get_page_templates();
                                echo '<select id="phiotp-page-template" name="template" class="regular-text">';
                                echo '<option value="">' . esc_html__('Default Template', 'phiotp-manager') . '</option>';
                                foreach ($templates as $name => $file) {
                                    echo '<option value="' . esc_attr($file) . '">' . esc_html($name) . '</option>';
                                }
                                echo '</select>';
                                ?>
                            </div>
                        </div>
                        <div class="phiotp-form-group">
                            <label><?php esc_html_e('Featured Image', 'phiotp-manager'); ?></label>
                            <div class="phiotp-image-upload" id="phiotp-page-image">
                                <div class="phiotp-image-preview" id="phiotp-page-image-preview"></div>
                                <input type="hidden" name="thumbnail_id" id="phiotp-page-thumbnail-id" value="" />
                                <button type="button" class="button" id="phiotp-page-image-btn"><?php esc_html_e('Select Image', 'phiotp-manager'); ?></button>
                            </div>
                        </div>
                    </div>
                    <div class="phiotp-modal__footer">
                        <button type="button" class="button" id="phiotp-page-cancel"><?php esc_html_e('Cancel', 'phiotp-manager'); ?></button>
                        <button type="button" class="button button-primary" id="phiotp-page-submit"><?php esc_html_e('Create Page', 'phiotp-manager'); ?></button>
                    </div>
                </div>
            </div>

            <!-- Confirm Delete Modal -->
            <div id="phiotp-confirm-overlay" class="phiotp-modal-overlay" style="display:none;">
                <div class="phiotp-modal phiotp-modal--small">
                    <div class="phiotp-modal__header">
                        <h2><?php esc_html_e('Confirm Delete', 'phiotp-manager'); ?></h2>
                        <button type="button" class="phiotp-modal__close">&times;</button>
                    </div>
                    <div class="phiotp-modal__body">
                        <p><?php esc_html_e('Are you sure you want to delete this? This action cannot be undone.', 'phiotp-manager'); ?></p>
                    </div>
                    <div class="phiotp-modal__footer">
                        <button type="button" class="button" id="phiotp-confirm-cancel"><?php esc_html_e('Cancel', 'phiotp-manager'); ?></button>
                        <button type="button" class="button button-link-delete" id="phiotp-confirm-delete"><?php esc_html_e('Delete Permanently', 'phiotp-manager'); ?></button>
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
            <div id="phiotp-toast" class="phiotp-toast" style="display:none;">
                <span class="phiotp-toast__icon dashicons"></span>
                <span class="phiotp-toast__message"></span>
            </div>
        </div>
        <?php
    }

    public static function render_pages() {
        $pages = get_posts(array(
            'post_type'      => 'page',
            'posts_per_page' => -1,
            'post_status'    => 'any',
            'orderby'        => 'menu_order title',
            'order'          => 'ASC',
        ));
        ?>
        <div class="wrap phiotp-pages-list" id="phiotp-pages-list">
            <h1 class="wp-heading-inline"><?php esc_html_e('Pages', 'phiotp-manager'); ?></h1>
            <a href="<?php echo esc_url(admin_url('post-new.php?post_type=page')); ?>" class="page-title-action"><?php esc_html_e('Add New Page', 'phiotp-manager'); ?></a>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Image', 'phiotp-manager'); ?></th>
                        <th><?php esc_html_e('Title', 'phiotp-manager'); ?></th>
                        <th><?php esc_html_e('Status', 'phiotp-manager'); ?></th>
                        <th><?php esc_html_e('Template', 'phiotp-manager'); ?></th>
                        <th><?php esc_html_e('Date', 'phiotp-manager'); ?></th>
                        <th><?php esc_html_e('Actions', 'phiotp-manager'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pages)) : foreach ($pages as $p) : ?>
                        <tr>
                            <td>
                                <?php echo get_the_post_thumbnail($p->ID, array(50, 50)) ?: '<span style="color:#ccc;">&mdash;</span>'; ?>
                            </td>
                            <td>
                                <strong><a href="<?php echo esc_url(get_edit_post_link($p->ID)); ?>"><?php echo esc_html(get_the_title($p->ID)); ?></a></strong>
                            </td>
                            <td>
                                <span class="phiotp-status phiotp-status--<?php echo esc_attr($p->post_status); ?>"><?php echo esc_html(ucfirst($p->post_status)); ?></span>
                            </td>
                            <td><?php echo esc_html(get_page_template_slug($p->ID) ?: 'Default'); ?></td>
                            <td><?php echo esc_html(get_the_date('', $p->ID)); ?></td>
                            <td>
                                <a href="<?php echo esc_url(get_edit_post_link($p->ID)); ?>" class="button button-small"><span class="dashicons dashicons-edit"></span></a>
                                <a href="<?php echo esc_url(get_permalink($p->ID)); ?>" class="button button-small" target="_blank"><span class="dashicons dashicons-external"></span></a>
                                <button type="button" class="button button-small phiotp-quick-delete" data-id="<?php echo esc_attr($p->ID); ?>" data-type="page"><span class="dashicons dashicons-trash"></span></button>
                            </td>
                        </tr>
                    <?php endforeach; else : ?>
                        <tr><td colspan="6"><?php esc_html_e('No pages found.', 'phiotp-manager'); ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}

PhiOTP_Admin_Page::init();
