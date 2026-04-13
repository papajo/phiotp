<?php
if (!defined('ABSPATH')) {
    exit;
}

class PhiOTP_REST_API {

    public static function init() {
        add_action('rest_api_init', array(__CLASS__, 'register_routes'));
    }

    public static function register_routes() {
        register_rest_route('phiotp/v1', '/artifacts', array(
            'methods'             => 'GET',
            'callback'            => array(__CLASS__, 'get_artifacts'),
            'permission_callback' => array(__CLASS__, 'check_permission'),
            'args' => array(
                'page'     => array('default' => 1, 'sanitize_callback' => 'absint'),
                'per_page' => array('default' => 20, 'sanitize_callback' => 'absint'),
                'search'   => array('default' => '', 'sanitize_callback' => 'sanitize_text_field'),
                'status'   => array('default' => 'publish', 'sanitize_callback' => 'sanitize_text_field'),
                'category' => array('default' => 0, 'sanitize_callback' => 'absint'),
                'featured' => array('default' => false, 'sanitize_callback' => 'rest_sanitize_boolean'),
            ),
        ));

        register_rest_route('phiotp/v1', '/artifacts/(?P<id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array(__CLASS__, 'get_artifact'),
            'permission_callback' => array(__CLASS__, 'check_permission'),
        ));

        register_rest_route('phiotp/v1', '/pages', array(
            'methods'             => 'GET',
            'callback'            => array(__CLASS__, 'get_pages'),
            'permission_callback' => array(__CLASS__, 'check_permission'),
        ));

        register_rest_route('phiotp/v1', '/pages/(?P<id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array(__CLASS__, 'get_page'),
            'permission_callback' => array(__CLASS__, 'check_permission'),
        ));

        register_rest_route('phiotp/v1', '/categories', array(
            'methods'             => 'GET',
            'callback'            => array(__CLASS__, 'get_categories'),
            'permission_callback' => array(__CLASS__, 'check_permission'),
        ));

        register_rest_route('phiotp/v1', '/stats', array(
            'methods'             => 'GET',
            'callback'            => array(__CLASS__, 'get_stats'),
            'permission_callback' => array(__CLASS__, 'check_permission'),
        ));
    }

    public static function check_permission() {
        return current_user_can('edit_posts');
    }

    public static function get_artifacts($request) {
        $args = array(
            'post_type'      => 'artifact',
            'posts_per_page' => $request->get_param('per_page'),
            'paged'         => $request->get_param('page'),
            'post_status'   => $request->get_param('status'),
            'orderby'       => 'date',
            'order'         => 'DESC',
        );

        $search = $request->get_param('search');
        if (!empty($search)) {
            $args['s'] = $search;
        }

        $category = $request->get_param('category');
        if (!empty($category)) {
            $args['tax_query'] = array(array(
                'taxonomy' => 'artifact_category',
                'field'    => 'term_id',
                'terms'    => $category,
            ));
        }

        $featured = $request->get_param('featured');
        if ($featured) {
            $args['meta_query'] = array(array(
                'key'   => '_artifact_featured',
                'value' => '1',
            ));
        }

        $query = new WP_Query($args);
        $items = array();

        while ($query->have_posts()) {
            $query->the_post();
            $id = get_the_ID();
            $items[] = self::format_artifact_rest($id);
        }
        wp_reset_postdata();

        return new WP_REST_Response(array(
            'items'       => $items,
            'total'       => (int) $query->found_posts,
            'totalPages'  => (int) $query->max_num_pages,
            'currentPage' => $request->get_param('page'),
        ), 200);
    }

    public static function get_artifact($request) {
        $id = absint($request['id']);
        if (get_post_type($id) !== 'artifact') {
            return new WP_Error('not_found', 'Artifact not found', array('status' => 404));
        }
        return new WP_REST_Response(self::format_artifact_rest($id), 200);
    }

    public static function get_pages($request) {
        $args = array(
            'post_type'      => 'page',
            'posts_per_page' => -1,
            'orderby'       => 'menu_order title',
            'order'         => 'ASC',
        );

        $search = $request->get_param('search');
        if (!empty($search)) {
            $args['s'] = $search;
        }

        $pages = get_posts($args);
        $items = array();
        foreach ($pages as $p) {
            $items[] = self::format_page_rest($p->ID);
        }

        return new WP_REST_Response(array('items' => $items), 200);
    }

    public static function get_page($request) {
        $id = absint($request['id']);
        if (get_post_type($id) !== 'page') {
            return new WP_Error('not_found', 'Page not found', array('status' => 404));
        }
        return new WP_REST_Response(self::format_page_rest($id), 200);
    }

    public static function get_categories() {
        $terms = get_terms(array(
            'taxonomy'   => 'artifact_category',
            'hide_empty' => false,
        ));

        $items = array();
        foreach ($terms as $term) {
            $items[] = array(
                'id'    => $term->term_id,
                'name'  => $term->name,
                'slug'  => $term->slug,
                'count' => $term->count,
                'parent' => $term->parent,
            );
        }

        return new WP_REST_Response(array('items' => $items), 200);
    }

    public static function get_stats() {
        $artifacts = wp_count_posts('artifact');
        $pages = wp_count_posts('page');
        $categories = wp_count_terms(array('taxonomy' => 'artifact_category'));

        return new WP_REST_Response(array(
            'artifacts' => array(
                'total'    => (int) $artifacts->publish + (int) $artifacts->draft,
                'published' => (int) $artifacts->publish,
                'draft'    => (int) $artifacts->draft,
            ),
            'pages' => array(
                'total'     => (int) $pages->publish + (int) $pages->draft,
                'published' => (int) $pages->publish,
                'draft'     => (int) $pages->draft,
            ),
            'categories' => (int) $categories,
        ), 200);
    }

    private static function format_artifact_rest($id) {
        $post = get_post($id);
        $categories = wp_get_post_terms($id, 'artifact_category', array('fields' => 'all'));
        $tags = wp_get_post_terms($id, 'artifact_tag', array('fields' => 'names'));

        $formatted_cats = array();
        foreach ($categories as $cat) {
            $formatted_cats[] = array('id' => $cat->term_id, 'name' => $cat->name, 'slug' => $cat->slug);
        }

        return array(
            'id'          => $id,
            'title'       => $post->post_title,
            'excerpt'     => $post->post_excerpt,
            'status'      => $post->post_status,
            'slug'        => $post->post_name,
            'date'        => $post->post_date,
            'permalink'   => get_permalink($id),
            'thumbnail'   => get_the_post_thumbnail_url($id, 'phiotp-card'),
            'categories'  => $formatted_cats,
            'tags'        => $tags,
            'subtitle'    => get_post_meta($id, '_artifact_subtitle', true),
            'client'      => get_post_meta($id, '_artifact_client', true),
            'location'    => get_post_meta($id, '_artifact_location', true),
            'featured'    => (bool) get_post_meta($id, '_artifact_featured', true),
            'order'       => get_post_meta($id, '_artifact_order', true),
        );
    }

    private static function format_page_rest($id) {
        $post = get_post($id);
        return array(
            'id'        => $id,
            'title'     => $post->post_title,
            'status'    => $post->post_status,
            'slug'      => $post->post_name,
            'template'  => get_page_template_slug($id),
            'parentId'  => $post->post_parent,
            'date'      => $post->post_date,
            'permalink' => get_permalink($id),
            'thumbnail' => get_the_post_thumbnail_url($id, 'phiotp-card'),
        );
    }
}

PhiOTP_REST_API::init();
