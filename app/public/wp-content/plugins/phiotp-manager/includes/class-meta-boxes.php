<?php
if (!defined('ABSPATH')) {
    exit;
}

class PhiOTP_Meta_Boxes {

    private static $fields = array(
        'artifact_subtitle' => array(
            'label'    => 'Subtitle',
            'type'     => 'text',
            'sanitize' => 'sanitize_text_field',
        ),
        'artifact_client' => array(
            'label'    => 'Client',
            'type'     => 'text',
            'sanitize' => 'sanitize_text_field',
        ),
        'artifact_date' => array(
            'label'    => 'Date',
            'type'     => 'date',
            'sanitize' => 'sanitize_text_field',
        ),
        'artifact_location' => array(
            'label'    => 'Location',
            'type'     => 'text',
            'sanitize' => 'sanitize_text_field',
        ),
        'artifact_camera' => array(
            'label'    => 'Camera / Equipment',
            'type'     => 'text',
            'sanitize' => 'sanitize_text_field',
        ),
        'artifact_gallery_ids' => array(
            'label'    => 'Gallery Images',
            'type'     => 'gallery',
            'sanitize' => 'sanitize_text_field',
        ),
        'artifact_featured' => array(
            'label'    => 'Featured on Homepage',
            'type'     => 'checkbox',
            'sanitize' => 'absint',
        ),
        'artifact_order' => array(
            'label'    => 'Display Order',
            'type'     => 'number',
            'sanitize' => 'absint',
        ),
    );

    public static function init() {
        add_action('add_meta_boxes', array(__CLASS__, 'add_meta_boxes'));
        add_action('save_post_artifact', array(__CLASS__, 'save_meta'), 10, 2);
    }

    public static function add_meta_boxes() {
        add_meta_box(
            'phiotp-artifact-details',
            esc_html__('Artifact Details', 'phiotp-manager'),
            array(__CLASS__, 'render_details_box'),
            'artifact',
            'normal',
            'high'
        );

        add_meta_box(
            'phiotp-artifact-gallery',
            esc_html__('Photo Gallery', 'phiotp-manager'),
            array(__CLASS__, 'render_gallery_box'),
            'artifact',
            'normal',
            'high'
        );
    }

    public static function render_details_box($post) {
        wp_nonce_field('phiotp_save_artifact_meta', 'phiotp_artifact_nonce');
        ?>
        <div class="phiotp-meta-grid">
            <?php foreach (self::$fields as $key => $field) :
                if ($field['type'] === 'gallery') continue;
                $value = get_post_meta($post->ID, '_' . $key, true);
            ?>
                <div class="phiotp-meta-field">
                    <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($field['label']); ?></label>
                    <?php if ($field['type'] === 'checkbox') : ?>
                        <input type="checkbox" id="<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" value="1" <?php checked($value, 1); ?> />
                    <?php elseif ($field['type'] === 'number') : ?>
                        <input type="number" id="<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>" min="0" class="small-text" />
                    <?php else : ?>
                        <input type="<?php echo esc_attr($field['type']); ?>" id="<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>" class="regular-text" />
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }

    public static function render_gallery_box($post) {
        $gallery_ids = get_post_meta($post->ID, '_artifact_gallery_ids', true);
        $ids = array_filter(explode(',', $gallery_ids));
        ?>
        <div class="phiotp-gallery-metabox">
            <div class="phiotp-gallery-preview" id="phiotp-gallery-preview">
                <?php foreach ($ids as $id) :
                    $img = wp_get_attachment_image($id, 'thumbnail');
                    if ($img) :
                ?>
                    <div class="phiotp-gallery-thumb" data-id="<?php echo esc_attr($id); ?>">
                        <?php echo $img; ?>
                        <button type="button" class="phiotp-gallery-remove" aria-label="<?php esc_attr_e('Remove image', 'phiotp-manager'); ?>">&times;</button>
                    </div>
                <?php endif; endforeach; ?>
            </div>
            <input type="hidden" name="artifact_gallery_ids" id="artifact_gallery_ids" value="<?php echo esc_attr($gallery_ids); ?>" />
            <button type="button" class="button button-primary" id="phiotp-add-gallery"><?php esc_html_e('Add Images', 'phiotp-manager'); ?></button>
            <button type="button" class="button" id="phiotp-clear-gallery"><?php esc_html_e('Clear Gallery', 'phiotp-manager'); ?></button>
        </div>
        <?php
    }

    public static function save_meta($post_id, $post) {
        if (!isset($_POST['phiotp_artifact_nonce']) || !wp_verify_nonce($_POST['phiotp_artifact_nonce'], 'phiotp_save_artifact_meta')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        foreach (self::$fields as $key => $field) {
            if (!isset($_POST[$key])) {
                if ($field['type'] === 'checkbox') {
                    update_post_meta($post_id, '_' . $key, 0);
                }
                continue;
            }

            $sanitizer = $field['sanitize'];
            $value = $sanitizer(wp_unslash($_POST[$key]));
            update_post_meta($post_id, '_' . $key, $value);
        }
    }
}

PhiOTP_Meta_Boxes::init();
