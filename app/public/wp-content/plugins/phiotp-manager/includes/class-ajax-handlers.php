<?php
if (!defined('ABSPATH')) {
    exit;
}

class PhiOTP_AJAX_Handlers {

    public static function init() {
        $actions = array(
            'create_artifact',
            'update_artifact',
            'delete_artifact',
            'get_artifact',
            'list_artifacts',
            'create_page',
            'update_page',
            'delete_page',
            'get_page',
            'list_pages',
            'upload_image',
            'reorder_artifacts',
            'bulk_delete_artifacts',
            'duplicate_artifact',
        );

        foreach ($actions as $action) {
            add_action('wp_ajax_phiotp_' . $action, array(__CLASS__, $action));
        }
    }

    private static function verify_nonce() {
        check_ajax_referer('phiotp_manager_nonce', 'nonce');
        if (!current_user_can('edit_posts')) {
            wp_send_json_error(array('message' => esc_html__('Unauthorized.', 'phiotp-manager')), 403);
        }
    }

    public static function create_artifact() {
        self::verify_nonce();

        $title = sanitize_text_field(wp_unslash($_POST['title'] ?? ''));
        if (empty($title)) {
            wp_send_json_error(array('message' => esc_html__('Title is required.', 'phiotp-manager')));
        }

        $post_data = array(
            'post_title'   => $title,
            'post_content' => wp_kses_post(wp_unslash($_POST['content'] ?? '')),
            'post_excerpt' => sanitize_textarea_field(wp_unslash($_POST['excerpt'] ?? '')),
            'post_status'  => sanitize_text_field($_POST['status'] ?? 'draft'),
            'post_type'    => 'artifact',
            'post_name'    => sanitize_title($title),
        );

        $post_id = wp_insert_post($post_data, true);
        if (is_wp_error($post_id)) {
            wp_send_json_error(array('message' => $post_id->get_error_message()));
        }

        if (!empty($_POST['categories'])) {
            $cat_ids = array_map('absint', (array) $_POST['categories']);
            wp_set_post_terms($post_id, $cat_ids, 'artifact_category');
        }

        if (!empty($_POST['tags'])) {
            $tags = array_map('sanitize_text_field', (array) $_POST['tags']);
            wp_set_post_terms($post_id, $tags, 'artifact_tag');
        }

        $meta_fields = array('subtitle', 'client', 'date', 'location', 'camera', 'gallery_ids', 'featured', 'order');
        foreach ($meta_fields as $field) {
            if (isset($_POST[$field])) {
                $value = sanitize_text_field(wp_unslash($_POST[$field]));
                update_post_meta($post_id, '_artifact_' . $field, $value);
            }
        }

        if (!empty($_POST['thumbnail_id'])) {
            set_post_thumbnail($post_id, absint($_POST['thumbnail_id']));
        }

        wp_send_json_success(self::format_artifact($post_id));
    }

    public static function update_artifact() {
        self::verify_nonce();

        $post_id = absint($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id) !== 'artifact') {
            wp_send_json_error(array('message' => esc_html__('Invalid artifact ID.', 'phiotp-manager')));
        }

        $post_data = array('ID' => $post_id);

        if (isset($_POST['title'])) {
            $post_data['post_title'] = sanitize_text_field(wp_unslash($_POST['title']));
        }
        if (isset($_POST['content'])) {
            $post_data['post_content'] = wp_kses_post(wp_unslash($_POST['content']));
        }
        if (isset($_POST['excerpt'])) {
            $post_data['post_excerpt'] = sanitize_textarea_field(wp_unslash($_POST['excerpt']));
        }
        if (isset($_POST['status'])) {
            $post_data['post_status'] = sanitize_text_field($_POST['status']);
        }

        $result = wp_update_post($post_data, true);
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        if (isset($_POST['categories'])) {
            $cat_ids = array_map('absint', (array) $_POST['categories']);
            wp_set_post_terms($post_id, $cat_ids, 'artifact_category');
        }

        if (isset($_POST['tags'])) {
            $tags = array_map('sanitize_text_field', (array) $_POST['tags']);
            wp_set_post_terms($post_id, $tags, 'artifact_tag');
        }

        $meta_fields = array('subtitle', 'client', 'date', 'location', 'camera', 'gallery_ids', 'featured', 'order');
        foreach ($meta_fields as $field) {
            if (isset($_POST[$field])) {
                $value = sanitize_text_field(wp_unslash($_POST[$field]));
                update_post_meta($post_id, '_artifact_' . $field, $value);
            }
        }

        if (isset($_POST['thumbnail_id'])) {
            set_post_thumbnail($post_id, absint($_POST['thumbnail_id']));
        }

        wp_send_json_success(self::format_artifact($post_id));
    }

    public static function delete_artifact() {
        self::verify_nonce();

        $post_id = absint($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id) !== 'artifact') {
            wp_send_json_error(array('message' => esc_html__('Invalid artifact ID.', 'phiotp-manager')));
        }

        $force = !empty($_POST['force']);
        wp_delete_post($post_id, $force);

        wp_send_json_success(array('message' => esc_html__('Artifact deleted.', 'phiotp-manager')));
    }

    public static function get_artifact() {
        self::verify_nonce();

        $post_id = absint($_POST['post_id'] ?? $_GET['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id) !== 'artifact') {
            wp_send_json_error(array('message' => esc_html__('Invalid artifact ID.', 'phiotp-manager')));
        }

        wp_send_json_success(self::format_artifact($post_id));
    }

    public static function list_artifacts() {
        self::verify_nonce();

        $page = absint($_POST['paged'] ?? $_GET['paged'] ?? 1);
        $per_page = absint($_POST['per_page'] ?? $_GET['per_page'] ?? 20);
        $search = sanitize_text_field(wp_unslash($_POST['s'] ?? $_GET['s'] ?? ''));
        $status = sanitize_text_field($_POST['status'] ?? $_GET['status'] ?? '');
        $category = absint($_POST['category'] ?? $_GET['category'] ?? 0);

        $args = array(
            'post_type'      => 'artifact',
            'posts_per_page' => $per_page,
            'paged'         => $page,
            'orderby'       => 'date',
            'order'         => 'DESC',
        );

        if (!empty($search)) {
            $args['s'] = $search;
        }
        if (!empty($status)) {
            $args['post_status'] = $status;
        }
        if (!empty($category)) {
            $args['tax_query'] = array(array(
                'taxonomy' => 'artifact_category',
                'field'    => 'term_id',
                'terms'    => $category,
            ));
        }

        $query = new WP_Query($args);
        $items = array();

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $items[] = self::format_artifact(get_the_ID());
            }
            wp_reset_postdata();
        }

        wp_send_json_success(array(
            'items'      => $items,
            'total'      => (int) $query->found_posts,
            'totalPages' => (int) $query->max_num_pages,
            'currentPage' => $page,
        ));
    }

    public static function create_page() {
        self::verify_nonce();

        $title = sanitize_text_field(wp_unslash($_POST['title'] ?? ''));
        if (empty($title)) {
            wp_send_json_error(array('message' => esc_html__('Title is required.', 'phiotp-manager')));
        }

        $post_data = array(
            'post_title'   => $title,
            'post_content' => wp_kses_post(wp_unslash($_POST['content'] ?? '')),
            'post_status'  => sanitize_text_field($_POST['status'] ?? 'draft'),
            'post_type'    => 'page',
            'post_name'    => sanitize_title($title),
        );

        if (!empty($_POST['template'])) {
            $post_data['meta_input'] = array('_wp_page_template' => sanitize_text_field($_POST['template']));
        }

        if (!empty($_POST['parent_id'])) {
            $post_data['post_parent'] = absint($_POST['parent_id']);
        }

        $post_id = wp_insert_post($post_data, true);
        if (is_wp_error($post_id)) {
            wp_send_json_error(array('message' => $post_id->get_error_message()));
        }

        if (!empty($_POST['thumbnail_id'])) {
            set_post_thumbnail($post_id, absint($_POST['thumbnail_id']));
        }

        wp_send_json_success(self::format_page($post_id));
    }

    public static function update_page() {
        self::verify_nonce();

        $post_id = absint($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id) !== 'page') {
            wp_send_json_error(array('message' => esc_html__('Invalid page ID.', 'phiotp-manager')));
        }

        $post_data = array('ID' => $post_id);

        if (isset($_POST['title'])) {
            $post_data['post_title'] = sanitize_text_field(wp_unslash($_POST['title']));
        }
        if (isset($_POST['content'])) {
            $post_data['post_content'] = wp_kses_post(wp_unslash($_POST['content']));
        }
        if (isset($_POST['status'])) {
            $post_data['post_status'] = sanitize_text_field($_POST['status']);
        }
        if (isset($_POST['template'])) {
            $post_data['meta_input'] = array('_wp_page_template' => sanitize_text_field($_POST['template']));
        }
        if (isset($_POST['parent_id'])) {
            $post_data['post_parent'] = absint($_POST['parent_id']);
        }

        $result = wp_update_post($post_data, true);
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        if (isset($_POST['thumbnail_id'])) {
            set_post_thumbnail($post_id, absint($_POST['thumbnail_id']));
        }

        wp_send_json_success(self::format_page($post_id));
    }

    public static function delete_page() {
        self::verify_nonce();

        $post_id = absint($_POST['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id) !== 'page') {
            wp_send_json_error(array('message' => esc_html__('Invalid page ID.', 'phiotp-manager')));
        }

        $force = !empty($_POST['force']);
        wp_delete_post($post_id, $force);

        wp_send_json_success(array('message' => esc_html__('Page deleted.', 'phiotp-manager')));
    }

    public static function get_page() {
        self::verify_nonce();

        $post_id = absint($_POST['post_id'] ?? $_GET['post_id'] ?? 0);
        if (!$post_id || get_post_type($post_id) !== 'page') {
            wp_send_json_error(array('message' => esc_html__('Invalid page ID.', 'phiotp-manager')));
        }

        wp_send_json_success(self::format_page($post_id));
    }

    public static function list_pages() {
        self::verify_nonce();

        $args = array(
            'post_type'      => 'page',
            'posts_per_page' => -1,
            'orderby'       => 'menu_order title',
            'order'         => 'ASC',
        );

        $search = sanitize_text_field(wp_unslash($_POST['s'] ?? $_GET['s'] ?? ''));
        if (!empty($search)) {
            $args['s'] = $search;
        }

        $pages = get_posts($args);
        $items = array();

        foreach ($pages as $p) {
            $items[] = self::format_page($p->ID);
        }

        wp_send_json_success(array('items' => $items));
    }

    public static function upload_image() {
        self::verify_nonce();

        if (empty($_FILES['image'])) {
            wp_send_json_error(array('message' => esc_html__('No image provided.', 'phiotp-manager')));
        }

        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        $attachment_id = media_handle_upload('image', 0);

        if (is_wp_error($attachment_id)) {
            wp_send_json_error(array('message' => $attachment_id->get_error_message()));
        }

        wp_send_json_success(array(
            'id'  => $attachment_id,
            'url' => wp_get_attachment_url($attachment_id),
            'thumb' => wp_get_attachment_image_url($attachment_id, 'thumbnail'),
        ));
    }

    public static function reorder_artifacts() {
        self::verify_nonce();

        $order = json_decode(stripslashes($_POST['order'] ?? '[]'), true);
        if (!is_array($order)) {
            wp_send_json_error(array('message' => esc_html__('Invalid order data.', 'phiotp-manager')));
        }

        foreach ($order as $position => $post_id) {
            wp_update_post(array(
                'ID'         => absint($post_id),
                'menu_order' => $position,
            ));
        }

        wp_send_json_success(array('message' => esc_html__('Order updated.', 'phiotp-manager')));
    }

    public static function bulk_delete_artifacts() {
        self::verify_nonce();

        $ids = json_decode(stripslashes($_POST['ids'] ?? '[]'), true);
        if (!is_array($ids)) {
            wp_send_json_error(array('message' => esc_html__('Invalid IDs.', 'phiotp-manager')));
        }

        foreach ($ids as $id) {
            wp_delete_post(absint($id), true);
        }

        wp_send_json_success(array(
            'message' => sprintf(esc_html__('%d artifacts deleted.', 'phiotp-manager'), count($ids)),
            'deleted' => count($ids),
        ));
    }

    public static function duplicate_artifact() {
        self::verify_nonce();

        $post_id = absint($_POST['post_id'] ?? 0);
        $post = get_post($post_id);

        if (!$post || get_post_type($post) !== 'artifact') {
            wp_send_json_error(array('message' => esc_html__('Invalid artifact.', 'phiotp-manager')));
        }

        $new_id = wp_insert_post(array(
            'post_title'   => $post->post_title . ' (Copy)',
            'post_content' => $post->post_content,
            'post_excerpt' => $post->post_excerpt,
            'post_status'  => 'draft',
            'post_type'    => 'artifact',
        ));

        if (is_wp_error($new_id)) {
            wp_send_json_error(array('message' => $new_id->get_error_message()));
        }

        $meta = get_post_meta($post_id);
        foreach ($meta as $key => $values) {
            if (strpos($key, '_artifact_') === 0) {
                update_post_meta($new_id, $key, maybe_unserialize($values[0]));
            }
        }

        $terms = wp_get_object_terms($post_id, array('artifact_category', 'artifact_tag'), array('fields' => 'ids'));
        wp_set_post_terms($new_id, $terms, array('artifact_category', 'artifact_tag'));

        $thumb_id = get_post_thumbnail_id($post_id);
        if ($thumb_id) {
            set_post_thumbnail($new_id, $thumb_id);
        }

        wp_send_json_success(self::format_artifact($new_id));
    }

    private static function format_artifact($post_id) {
        $post = get_post($post_id);
        $categories = wp_get_post_terms($post_id, 'artifact_category', array('fields' => 'all'));
        $tags = wp_get_post_terms($post_id, 'artifact_tag', array('fields' => 'names'));

        $formatted_cats = array();
        foreach ($categories as $cat) {
            $formatted_cats[] = array(
                'id'   => $cat->term_id,
                'name' => $cat->name,
                'slug' => $cat->slug,
            );
        }

        return array(
            'id'         => $post_id,
            'title'      => $post->post_title,
            'content'    => $post->post_content,
            'excerpt'    => $post->post_excerpt,
            'status'     => $post->post_status,
            'slug'       => $post->post_name,
            'date'       => $post->post_date,
            'modified'   => $post->post_modified,
            'permalink'  => get_permalink($post_id),
            'editUrl'    => get_edit_post_link($post_id, 'raw'),
            'thumbnail'  => get_the_post_thumbnail_url($post_id, 'phiotp-card'),
            'thumbnailId' => get_post_thumbnail_id($post_id),
            'categories' => $formatted_cats,
            'tags'       => $tags,
            'subtitle'   => get_post_meta($post_id, '_artifact_subtitle', true),
            'client'     => get_post_meta($post_id, '_artifact_client', true),
            'artifactDate' => get_post_meta($post_id, '_artifact_date', true),
            'location'   => get_post_meta($post_id, '_artifact_location', true),
            'camera'     => get_post_meta($post_id, '_artifact_camera', true),
            'galleryIds' => get_post_meta($post_id, '_artifact_gallery_ids', true),
            'featured'   => (bool) get_post_meta($post_id, '_artifact_featured', true),
            'order'      => get_post_meta($post_id, '_artifact_order', true),
            'author'     => get_the_author_meta('display_name', $post->post_author),
        );
    }

    private static function format_page($post_id) {
        $post = get_post($post_id);
        return array(
            'id'        => $post_id,
            'title'     => $post->post_title,
            'content'   => $post->post_content,
            'status'    => $post->post_status,
            'slug'      => $post->post_name,
            'template'  => get_page_template_slug($post_id),
            'parentId'  => $post->post_parent,
            'date'      => $post->post_date,
            'modified'  => $post->post_modified,
            'permalink' => get_permalink($post_id),
            'editUrl'   => get_edit_post_link($post_id, 'raw'),
            'thumbnail'   => get_the_post_thumbnail_url($post_id, 'phiotp-card'),
            'thumbnailId' => get_post_thumbnail_id($post_id),
            'author'    => get_the_author_meta('display_name', $post->post_author),
        );
    }
}

PhiOTP_AJAX_Handlers::init();
