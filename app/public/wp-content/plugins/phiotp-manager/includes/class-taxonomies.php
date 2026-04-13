<?php
if (!defined('ABSPATH')) {
    exit;
}

class PhiOTP_Taxonomies {

    public static function register() {
        register_taxonomy('artifact_category', 'artifact', array(
            'labels' => array(
                'name'              => esc_html__('Categories', 'phiotp-manager'),
                'singular_name'     => esc_html__('Category', 'phiotp-manager'),
                'search_items'      => esc_html__('Search Categories', 'phiotp-manager'),
                'all_items'         => esc_html__('All Categories', 'phiotp-manager'),
                'parent_item'       => esc_html__('Parent Category', 'phiotp-manager'),
                'parent_item_colon' => esc_html__('Parent Category:', 'phiotp-manager'),
                'edit_item'         => esc_html__('Edit Category', 'phiotp-manager'),
                'update_item'       => esc_html__('Update Category', 'phiotp-manager'),
                'add_new_item'      => esc_html__('Add New Category', 'phiotp-manager'),
                'new_item_name'     => esc_html__('New Category Name', 'phiotp-manager'),
                'menu_name'         => esc_html__('Categories', 'phiotp-manager'),
            ),
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_in_menu'      => 'phiotp-manager',
            'show_in_rest'      => true,
            'rest_base'         => 'artifact-categories',
            'show_admin_column' => true,
            'rewrite'           => array('slug' => 'artifact-category', 'with_front' => false),
            'capabilities'      => array(
                'manage_terms' => 'manage_categories',
                'edit_terms'   => 'manage_categories',
                'delete_terms' => 'manage_categories',
                'assign_terms' => 'edit_posts',
            ),
        ));

        register_taxonomy('artifact_tag', 'artifact', array(
            'labels' => array(
                'name'              => esc_html__('Tags', 'phiotp-manager'),
                'singular_name'     => esc_html__('Tag', 'phiotp-manager'),
                'search_items'      => esc_html__('Search Tags', 'phiotp-manager'),
                'all_items'         => esc_html__('All Tags', 'phiotp-manager'),
                'edit_item'         => esc_html__('Edit Tag', 'phiotp-manager'),
                'update_item'       => esc_html__('Update Tag', 'phiotp-manager'),
                'add_new_item'      => esc_html__('Add New Tag', 'phiotp-manager'),
                'new_item_name'     => esc_html__('New Tag Name', 'phiotp-manager'),
                'menu_name'         => esc_html__('Tags', 'phiotp-manager'),
            ),
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_in_menu'      => 'phiotp-manager',
            'show_in_rest'      => true,
            'rest_base'         => 'artifact-tags',
            'show_admin_column' => true,
            'rewrite'           => array('slug' => 'artifact-tag', 'with_front' => false),
        ));
    }
}
