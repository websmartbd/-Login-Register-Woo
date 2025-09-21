<?php
/**
 * Plugin Name: Login Register Woo
 * Plugin URI: https://example.com/
 * Description: A simple styleless login and register form plugin for WordPress
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: login-register-woo
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('LRW_PLUGIN_URL', plugin_dir_url(__FILE__));
define('LRW_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('LRW_PLUGIN_VERSION', '1.0.0');

// Main plugin class
class LoginRegisterWoo {
    
    public function __construct() {
        add_action('plugins_loaded', array($this, 'init'));
    }
    
    public function init() {
        // Load text domain for translations
        load_plugin_textdomain('login-register-woo', false, dirname(plugin_basename(__FILE__)) . '/languages');
        
        // Initialize components
        $this->includes();
        $this->init_hooks();
    }
    
    private function includes() {
        require_once LRW_PLUGIN_PATH . 'includes/class-lrw-forms.php';
        require_once LRW_PLUGIN_PATH . 'includes/class-lrw-templates.php';
        require_once LRW_PLUGIN_PATH . 'includes/class-lrw-admin.php';
        require_once LRW_PLUGIN_PATH . 'includes/class-lrw-payment-handler.php';
        require_once LRW_PLUGIN_PATH . 'includes/class-lrw-payment-database.php';
        require_once LRW_PLUGIN_PATH . 'includes/class-lrw-payment-webhook.php';
    }
    
    private function init_hooks() {
        // Register shortcodes
        add_action('init', array('LRW_Forms', 'init'));
        
        // Initialize templates
        add_action('init', array('LRW_Templates', 'init'));
        
        // Initialize admin
        if (is_admin()) {
            add_action('init', array('LRW_Admin', 'init'));
        }
        
        // Process forms
        add_action('init', array('LRW_Forms', 'process_forms'));
        
        // Initialize payment webhook handler
        add_action('init', array('LRW_Payment_Webhook', 'init'));
        
        // Create default pages on activation
        register_activation_hook(__FILE__, array('LRW_Templates', 'create_default_pages'));
        
        // Create payment tables on activation
        register_activation_hook(__FILE__, array('LRW_Payment_Database', 'create_tables'));
        
        // Schedule cleanup cron job
        add_action('wp', array($this, 'schedule_cleanup'));
        add_action('lrw_cleanup_expired_sessions', array('LRW_Payment_Webhook', 'cleanup_expired_sessions'));
    }
    
    /**
     * Schedule cleanup of expired payment sessions
     */
    public function schedule_cleanup() {
        if (!wp_next_scheduled('lrw_cleanup_expired_sessions')) {
            wp_schedule_event(time(), 'daily', 'lrw_cleanup_expired_sessions');
        }
    }
}

// Initialize the plugin
new LoginRegisterWoo();