<?php
/**
 * Template handling class
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class LRW_Templates {
    
    public static function init() {
        add_filter('template_include', array(__CLASS__, 'load_custom_template'));
        add_action('wp_enqueue_scripts', array(__CLASS__, 'dequeue_theme_styles'), 999);
    }
    
    /**
     * Load custom template for login/register pages
     */
    public static function load_custom_template($template) {
        global $post;
        
        if (!is_page() || !$post) {
            return $template;
        }
        
        // Check if this is a login page
        if (self::is_login_page($post)) {
            $custom_template = LRW_PLUGIN_PATH . 'templates/page-login.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        // Check if this is a register page
        if (self::is_register_page($post)) {
            $custom_template = LRW_PLUGIN_PATH . 'templates/page-register.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        // Check if this is a forgot password page
        if (self::is_forgot_password_page($post)) {
            $custom_template = LRW_PLUGIN_PATH . 'templates/page-forgot-password.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        return $template;
    }
    
    /**
     * Check if current page is a login page
     */
    private static function is_login_page($post) {
        // Check if page contains login shortcode
        if (has_shortcode($post->post_content, 'lrw_login_form')) {
            return true;
        }
        
        // Check by page slug
        if ($post->post_name === 'login' || $post->post_name === 'user-login') {
            return true;
        }
        
        // Check by page title
        $title = strtolower($post->post_title);
        if (strpos($title, 'login') !== false || strpos($title, 'sign in') !== false) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Check if current page is a register page
     */
    private static function is_register_page($post) {
        // Check if page contains register shortcode
        if (has_shortcode($post->post_content, 'lrw_register_form')) {
            return true;
        }
        
        // Check by page slug
        if ($post->post_name === 'register' || $post->post_name === 'signup' || $post->post_name === 'user-register') {
            return true;
        }
        
        // Check by page title
        $title = strtolower($post->post_title);
        if (strpos($title, 'register') !== false || strpos($title, 'sign up') !== false || strpos($title, 'signup') !== false) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Check if current page is a forgot password page
     */
    private static function is_forgot_password_page($post) {
        // Check if page contains forgot password shortcode
        if (has_shortcode($post->post_content, 'lrw_forgot_password_form')) {
            return true;
        }
        
        // Check by page slug
        if ($post->post_name === 'forgot-password' || $post->post_name === 'lost-password' || $post->post_name === 'reset-password') {
            return true;
        }
        
        // Check by page title
        $title = strtolower($post->post_title);
        if (strpos($title, 'forgot') !== false || strpos($title, 'lost') !== false || strpos($title, 'reset') !== false) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Dequeue theme styles on login/register pages
     */
    public static function dequeue_theme_styles() {
        global $post;
        
        if (!is_page() || !$post) {
            return;
        }
        
        if (self::is_login_page($post) || self::is_register_page($post) || self::is_forgot_password_page($post)) {
            // Dequeue theme styles to prevent interference
            wp_dequeue_style('theme-style');
            wp_dequeue_style('style');
            
            // Get all registered styles
            global $wp_styles;
            if (isset($wp_styles->registered)) {
                foreach ($wp_styles->registered as $handle => $style) {
                    // Skip WordPress core styles and our plugin styles
                    if (strpos($handle, 'wp-') === 0 || strpos($handle, 'admin-') === 0 || strpos($handle, 'lrw-') === 0) {
                        continue;
                    }
                    
                    // Dequeue theme and other plugin styles
                    wp_dequeue_style($handle);
                }
            }
        }
    }
    
    /**
     * Create default login and register pages
     */
    public static function create_default_pages() {
        // Create login page
        $login_page = get_page_by_path('login');
        if (!$login_page) {
            $login_page_id = wp_insert_post(array(
                'post_title'    => __('Login', 'login-register-woo'),
                'post_content'  => '[lrw_login_form]',
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_name'     => 'login'
            ));
            
            if ($login_page_id) {
                // Set page template
                update_post_meta($login_page_id, '_wp_page_template', 'page-login.php');
            }
        }
        
        // Create register page
        $register_page = get_page_by_path('register');
        if (!$register_page && get_option('users_can_register')) {
            $register_page_id = wp_insert_post(array(
                'post_title'    => __('Register', 'login-register-woo'),
                'post_content'  => '[lrw_register_form]',
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_name'     => 'register'
            ));
            
            if ($register_page_id) {
                // Set page template
                update_post_meta($register_page_id, '_wp_page_template', 'page-register.php');
            }
        }
        
        // Create forgot password page
        $forgot_password_page = get_page_by_path('forgot-password');
        if (!$forgot_password_page) {
            $forgot_password_page_id = wp_insert_post(array(
                'post_title'    => __('Forgot Password', 'login-register-woo'),
                'post_content'  => '[lrw_forgot_password_form]',
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_name'     => 'forgot-password'
            ));
            
            if ($forgot_password_page_id) {
                // Set page template
                update_post_meta($forgot_password_page_id, '_wp_page_template', 'page-forgot-password.php');
            }
        }
    }
}