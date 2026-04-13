<?php
/**
 * Plugin Name: PhiOTP Manager
 * Plugin URI: https://phiotp.com
 * Description: Admin content management for PhiOTP — manage artifacts (photography collections) and pages with one-click CRUD operations.
 * Version: 1.0.0
 * Author: PhiOTP
 * Author URI: https://phiotp.com
 * License: GPL v2 or later
 * Text Domain: phiotp-manager
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PHIOTP_MGR_VERSION', '1.0.0');
define('PHIOTP_MGR_DIR', plugin_dir_path(__FILE__));
define('PHIOTP_MGR_URI', plugin_dir_url(__FILE__));
define('PHIOTP_MGR_BASENAME', plugin_basename(__FILE__));

require_once PHIOTP_MGR_DIR . 'includes/class-cpt-artifact.php';
require_once PHIOTP_MGR_DIR . 'includes/class-taxonomies.php';
require_once PHIOTP_MGR_DIR . 'includes/class-meta-boxes.php';
require_once PHIOTP_MGR_DIR . 'includes/class-ajax-handlers.php';
require_once PHIOTP_MGR_DIR . 'includes/class-rest-api.php';
require_once PHIOTP_MGR_DIR . 'includes/class-admin-page.php';
require_once PHIOTP_MGR_DIR . 'includes/class-columns.php';

final class PhiOTP_Manager {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('init', array($this, 'load_textdomain'));
        add_action('admin_enqueue_scripts', array($this, 'admin_assets'));
        register_activation_hook(PHIOTP_MGR_BASENAME, array($this, 'activate'));
        register_deactivation_hook(PHIOTP_MGR_BASENAME, array($this, 'deactivate'));
    }

    public function load_textdomain() {
        load_plugin_textdomain('phiotp-manager', false, dirname(PHIOTP_MGR_BASENAME) . '/languages');
    }

    public function activate() {
        PhiOTP_CPT_Artifact::register();
        PhiOTP_Taxonomies::register();
        flush_rewrite_rules();

        if (!get_option('phiotp_manager_db_version')) {
            update_option('phiotp_manager_db_version', PHIOTP_MGR_VERSION);
        }
    }

    public function deactivate() {
        flush_rewrite_rules();
    }

    public function admin_assets($hook) {
        if (strpos($hook, 'phiotp') === false && $hook !== 'toplevel_page_phiotp-manager') {
            return;
        }

        wp_enqueue_style(
            'phiotp-manager-admin',
            PHIOTP_MGR_URI . 'assets/css/admin.css',
            array(),
            PHIOTP_MGR_VERSION
        );

        wp_enqueue_media();

        wp_enqueue_script(
            'phiotp-manager-admin',
            PHIOTP_MGR_URI . 'assets/js/admin.js',
            array('jquery', 'wp-util'),
            PHIOTP_MGR_VERSION,
            true
        );

        wp_localize_script('phiotp-manager-admin', 'phiotpManager', array(
            'ajaxUrl'  => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('phiotp_manager_nonce'),
            'restUrl'  => rest_url('phiotp/v1/'),
            'restNonce' => wp_create_nonce('wp_rest'),
            'strings'  => array(
                'confirmDelete'  => esc_html__('Are you sure you want to delete this? This cannot be undone.', 'phiotp-manager'),
                'saving'         => esc_html__('Saving...', 'phiotp-manager'),
                'saved'          => esc_html__('Saved!', 'phiotp-manager'),
                'deleting'       => esc_html__('Deleting...', 'phiotp-manager'),
                'deleted'        => esc_html__('Deleted!', 'phiotp-manager'),
                'error'          => esc_html__('An error occurred. Please try again.', 'phiotp-manager'),
                'selectImage'    => esc_html__('Select Image', 'phiotp-manager'),
                'useImage'       => esc_html__('Use this Image', 'phiotp-manager'),
            ),
        ));
    }
}

PhiOTP_Manager::get_instance();
