<?php
if (!defined('ABSPATH')) {
    exit;
}

class PhiOTP_Columns {

    public static function init() {
        add_filter('manage_artifact_posts_columns', array(__CLASS__, 'artifact_columns'));
        add_action('manage_artifact_posts_custom_column', array(__CLASS__, 'artifact_column_content'), 10, 2);
        add_filter('manage_edit-artifact_sortable_columns', array(__CLASS__, 'sortable_columns'));
        add_action('pre_get_posts', array(__CLASS__, 'orderby_meta'));
        add_filter('bulk_actions-edit-artifact', array(__CLASS__, 'bulk_actions'));
        add_filter('handle_bulk_actions-edit-artifact', array(__CLASS__, 'handle_bulk_duplicate'), 10, 3);

        add_action('restrict_manage_posts', array(__CLASS__, 'filter_by_category'));
    }

    public static function artifact_columns($columns) {
        $new = array();
        $new['cb'] = $columns['cb'];
        $new['thumbnail'] = esc_html__('Image', 'phiotp-manager');
        $new['title'] = $columns['title'];
        $new['artifact_category'] = esc_html__('Category', 'phiotp-manager');
        $new['featured'] = esc_html__('Featured', 'phiotp-manager');
        $new['artifact_order'] = esc_html__('Order', 'phiotp-manager');
        $new['date'] = $columns['date'];
        return $new;
    }

    public static function artifact_column_content($column, $post_id) {
        switch ($column) {
            case 'thumbnail':
                $thumb = get_the_post_thumbnail($post_id, array(60, 60));
                echo $thumb ? $thumb : '<span style="color:#ccc;">&mdash;</span>';
                break;
            case 'featured':
                $is_featured = get_post_meta($post_id, '_artifact_featured', true);
                if ($is_featured) {
                    echo '<span style="color:#c8956c;font-size:16px;" title="' . esc_attr__('Featured', 'phiotp-manager') . '">&#9733;</span>';
                } else {
                    echo '<span style="color:#ddd;">&#9734;</span>';
                }
                break;
            case 'artifact_order':
                $order = get_post_meta($post_id, '_artifact_order', true);
                echo esc_html($order ?: '0');
                break;
            case 'artifact_category':
                $terms = get_the_term_list($post_id, 'artifact_category', '', ', ');
                echo $terms ? $terms : '<span style="color:#ccc;">&mdash;</span>';
                break;
        }
    }

    public static function sortable_columns($columns) {
        $columns['artifact_order'] = 'artifact_order';
        $columns['featured'] = 'featured';
        return $columns;
    }

    public static function orderby_meta($query) {
        if (!is_admin() || !$query->is_main_query()) {
            return;
        }
        if ($query->get('orderby') === 'artifact_order') {
            $query->set('meta_key', '_artifact_order');
            $query->set('orderby', 'meta_value_num');
        }
        if ($query->get('orderby') === 'featured') {
            $query->set('meta_key', '_artifact_featured');
            $query->set('orderby', 'meta_value_num');
        }
    }

    public static function bulk_actions($actions) {
        $actions['duplicate'] = esc_html__('Duplicate', 'phiotp-manager');
        return $actions;
    }

    public static function handle_bulk_duplicate($redirect, $doaction, $post_ids) {
        if ($doaction !== 'duplicate') {
            return $redirect;
        }
        foreach ($post_ids as $id) {
            $post = get_post($id);
            if (!$post || get_post_type($post) !== 'artifact') continue;

            $new_id = wp_insert_post(array(
                'post_title'  => $post->post_title . ' (Copy)',
                'post_content' => $post->post_content,
                'post_excerpt' => $post->post_excerpt,
                'post_status' => 'draft',
                'post_type'   => 'artifact',
            ));

            if (is_wp_error($new_id)) continue;

            $meta = get_post_meta($id);
            foreach ($meta as $key => $values) {
                if (strpos($key, '_artifact_') === 0) {
                    update_post_meta($new_id, $key, maybe_unserialize($values[0]));
                }
            }

            $terms = wp_get_object_terms($id, array('artifact_category', 'artifact_tag'), array('fields' => 'ids'));
            wp_set_post_terms($new_id, $terms, array('artifact_category', 'artifact_tag'));

            $thumb_id = get_post_thumbnail_id($id);
            if ($thumb_id) {
                set_post_thumbnail($new_id, $thumb_id);
            }
        }

        $redirect = add_query_arg('duplicated', count($post_ids), $redirect);
        return $redirect;
    }

    public static function filter_by_category() {
        global $typenow;
        if ($typenow !== 'artifact') return;

        $selected = isset($_GET['artifact_category']) ? absint($_GET['artifact_category']) : '';
        wp_dropdown_categories(array(
            'show_option_all' => esc_html__('All Categories', 'phiotp-manager'),
            'taxonomy'        => 'artifact_category',
            'name'            => 'artifact_category',
            'orderby'         => 'name',
            'selected'        => $selected,
            'hierarchical'    => true,
            'show_count'      => true,
            'hide_empty'      => false,
            'value_field'     => 'term_id',
        ));
    }
}

PhiOTP_Columns::init();
