<?php
if (!defined('ABSPATH')) {
    exit;
}

class PhiOTP_CPT_Artifact {

    public static function register() {
        register_post_type('artifact', array(
            'labels' => array(
                'name'               => esc_html__('Artifacts', 'phiotp-manager'),
                'singular_name'      => esc_html__('Artifact', 'phiotp-manager'),
                'add_new'            => esc_html__('Add New', 'phiotp-manager'),
                'add_new_item'       => esc_html__('Add New Artifact', 'phiotp-manager'),
                'edit_item'          => esc_html__('Edit Artifact', 'phiotp-manager'),
                'new_item'           => esc_html__('New Artifact', 'phiotp-manager'),
                'view_item'          => esc_html__('View Artifact', 'phiotp-manager'),
                'view_items'         => esc_html__('View Artifacts', 'phiotp-manager'),
                'search_items'       => esc_html__('Search Artifacts', 'phiotp-manager'),
                'not_found'          => esc_html__('No artifacts found.', 'phiotp-manager'),
                'not_found_in_trash' => esc_html__('No artifacts found in Trash.', 'phiotp-manager'),
                'all_items'          => esc_html__('All Artifacts', 'phiotp-manager'),
                'archives'           => esc_html__('Artifact Archives', 'phiotp-manager'),
                'insert_into_item'   => esc_html__('Insert into artifact', 'phiotp-manager'),
                'uploaded_to_this_item' => esc_html__('Uploaded to this artifact', 'phiotp-manager'),
                'filter_items_list'  => esc_html__('Filter artifacts list', 'phiotp-manager'),
                'items_list_navigation' => esc_html__('Artifacts list navigation', 'phiotp-manager'),
                'items_list'         => esc_html__('Artifacts list', 'phiotp-manager'),
                'menu_name'          => esc_html__('Artifacts', 'phiotp-manager'),
            ),
            'public'              => true,
            'publicly_queryable'  => true,
            'show_ui'             => true,
            'show_in_menu'        => 'phiotp-manager',
            'show_in_rest'        => true,
            'rest_base'           => 'artifacts',
            'rest_controller_class' => 'WP_REST_Posts_Controller',
            'has_archive'         => true,
            'has_archive'         => 'artifacts',
            'rewrite'             => array('slug' => 'artifacts', 'with_front' => false),
            'capability_type'     => 'post',
            'map_meta_cap'        => true,
            'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes'),
            'menu_position'       => null,
            'menu_icon'           => 'dashicons-camera',
            'can_export'          => true,
            'delete_with_user'    => false,
        ));
    }
}
