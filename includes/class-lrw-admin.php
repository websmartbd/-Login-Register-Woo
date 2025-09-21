<?php
/**
 * Admin functionality
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class LRW_Admin {
    
    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_admin_menu'));
        add_action('admin_init', array(__CLASS__, 'handle_admin_actions'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_admin_styles'));
    }
    
    /**
     * Enqueue admin styles
     */
    public static function enqueue_admin_styles($hook) {
        // Load on all our admin pages
        $our_pages = [
            'toplevel_page_login-register-woo',
            'login-register-woo_page_lrw-general-settings',
            'login-register-woo_page_lrw-payment-settings',
            'login-register-woo_page_lrw-payment-logs',
            'login-register-woo_page_lrw-debug-tools',
            'admin_page_lrw-user-profile',
            'login-register-woo_page_lrw-shortcodes-help'
        ];
        
        // Also load on user profile page (hidden menu page)
        if (isset($_GET['page']) && $_GET['page'] === 'lrw-user-profile') {
            wp_add_inline_style('wp-admin', self::get_admin_css());
            return;
        }
        
        if (!in_array($hook, $our_pages)) {
            return;
        }
        
        // Add custom admin styles
        wp_add_inline_style('wp-admin', self::get_admin_css());
    }
    
    /**
     * Get custom admin CSS
     */
    private static function get_admin_css() {
        return '
        .lrw-admin-wrap {
            background: #f1f1f1;
            margin: -20px -20px 0 -22px;
            padding: 20px;
            min-height: calc(100vh - 32px);
        }
        
        .lrw-admin-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .lrw-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }
        
        .lrw-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        
        .lrw-card-header {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .lrw-card-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .lrw-card-header .dashicons {
            font-size: 24px;
            color: #667eea;
        }
        
        .lrw-card-body {
            padding: 25px;
        }
        
        .lrw-card-body p {
            color: #fff;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .lrw-form-grid {
            display: grid;
            gap: 20px;
        }
        
        .lrw-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .lrw-form-group label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }
        
        .lrw-form-group input,
        .lrw-form-group select {
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        .lrw-form-group input:focus,
        .lrw-form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .lrw-form-group .description {
            font-size: 12px;
            color: #6c757d;
            margin: 0;
        }
        
        .lrw-status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .lrw-status-item {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 15px;
            border-left: 4px solid #e9ecef;
        }
        
        .lrw-status-item.success {
            border-left-color: #28a745;
            background: #f8fff9;
        }
        
        .lrw-status-item.warning {
            border-left-color: #ffc107;
            background: #fffdf5;
        }
        
        .lrw-status-item.error {
            border-left-color: #dc3545;
            background: #fff8f8;
        }
        
        .lrw-status-item h4 {
            margin: 0 0 8px 0;
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .lrw-status-item .status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        
        .lrw-status-item .status .dashicons {
            font-size: 16px;
        }
        
        .lrw-status-item .status.success {
            color: #28a745;
        }
        
        .lrw-status-item .status.warning {
            color: #ffc107;
        }
        
        .lrw-status-item .status.error {
            color: #dc3545;
        }
        
        .lrw-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .lrw-stat-card {
            background: #ffffff;
            color: #1f2937;
            padding: 24px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }
        
        .lrw-stat-card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-color: #d1d5db;
        }
        
        .lrw-stat-card h3 {
            font-size: 36px;
            margin: 0 0 8px 0;
            font-weight: 600;
            color: #111827;
        }
        
        .lrw-stat-card p {
            margin: 0;
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }
        
        .lrw-stat-card:nth-child(1) h3 {
            color: #3b82f6;
        }
        
        .lrw-stat-card:nth-child(2) h3 {
            color: #10b981;
        }
        
        .lrw-stat-card.pending h3 {
            color: #f59e0b;
        }
        
        .lrw-stat-card.revenue h3 {
            color: #059669;
        }
        
        .lrw-button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        .lrw-btn {
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            line-height: 1.25;
        }
        
        .lrw-btn-primary {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
        
        .lrw-btn-primary:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }
        
        .lrw-btn-secondary {
            background: #ffffff;
            color: #374151;
            border-color: #d1d5db;
        }
        
        .lrw-btn-secondary:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            color: #374151;
        }
        
        .lrw-btn-warning {
            background: #f59e0b;
            color: white;
            border-color: #f59e0b;
        }
        
        .lrw-btn-warning:hover {
            background: #d97706;
            border-color: #d97706;
            color: white;
        }
        
        
        .lrw-alert {
            padding: 15px 20px;
            border-radius: 6px;
            margin: 15px 0;
            border-left: 4px solid;
        }
        
        .lrw-alert.info {
            background: #e7f3ff;
            border-left-color: #0066cc;
            color: #004085;
        }
        
        .lrw-alert.warning {
            background: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
        }
        
        .lrw-alert.success {
            background: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        
        .lrw-alert.error {
            background: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        
        .lrw-shortcode-box {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 6px;
            padding: 15px;
            text-align: center;
            margin: 10px 0;
        }
        
        .lrw-shortcode-box code {
            background: #e9ecef;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 600;
            color: #495057;
        }
        
        .lrw-payments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .lrw-payments-table th,
        .lrw-payments-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        .lrw-payments-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        
        .lrw-payments-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .lrw-feature-list {
            list-style: none;
            padding: 0;
        }
        
        .lrw-feature-list li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .lrw-feature-list li::before {
            content: "✓";
            color: #28a745;
            font-weight: bold;
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            .lrw-admin-wrap {
                margin: -20px -10px 0 -12px;
                padding: 10px;
            }
            
            .lrw-admin-content {
                max-width: 100%;
            }
            
            .lrw-card-header,
            .lrw-card-body {
                padding: 15px;
            }
            
            .lrw-button-group {
                flex-direction: column;
                gap: 8px;
            }
            
            .lrw-btn {
                justify-content: center;
                width: 100%;
            }
            
            .lrw-stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 15px;
            }
            
            .lrw-status-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .lrw-form-grid {
                gap: 15px;
            }
            
            .lrw-payments-table {
                font-size: 12px;
            }
            
            .lrw-payments-table th,
            .lrw-payments-table td {
                padding: 8px 6px;
            }
        }
        
        @media (max-width: 480px) {
            .lrw-admin-wrap {
                margin: -20px -5px 0 -7px;
                padding: 5px;
            }
            
            .lrw-card-header h2 {
                font-size: 16px;
            }
            
            .lrw-stat-card h3 {
                font-size: 24px;
            }
            
            .lrw-btn {
                padding: 10px 16px;
                font-size: 13px;
            }
            
            .lrw-payments-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
        
        @media print {
            .lrw-admin-wrap {
                background: white !important;
                margin: 0 !important;
                padding: 20px !important;
            }
            
            .lrw-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                margin-bottom: 20px !important;
                page-break-inside: avoid;
            }
            
            .lrw-card-header {
                background: #f5f5f5 !important;
                border-bottom: 2px solid #ccc !important;
            }
            
            .lrw-btn {
                display: none !important;
            }
            
            .lrw-stat-card {
                border: 1px solid #ccc !important;
                box-shadow: none !important;
            }
            
            h1, h2, h3 {
                color: black !important;
                page-break-after: avoid;
            }
            
            .lrw-payments-table {
                font-size: 12px !important;
            }
            
            .lrw-payments-table th,
            .lrw-payments-table td {
                border: 1px solid #ccc !important;
                padding: 8px !important;
            }
        }
        ';
    }
    public static function add_admin_menu() {
        // Main menu page
        add_menu_page(
            __('Login Register Woo', 'login-register-woo'),        // Page title
            __('Login Register Woo', 'login-register-woo'),        // Menu title
            'manage_options',                                        // Capability
            'login-register-woo',                                   // Menu slug
            array(__CLASS__, 'dashboard_page'),                     // Function
            'dashicons-admin-users',                                // Icon
            30                                                      // Position
        );
        
        // Dashboard submenu (same as main menu)
        add_submenu_page(
            'login-register-woo',                                   // Parent slug
            __('Dashboard', 'login-register-woo'),                  // Page title
            __('Dashboard', 'login-register-woo'),                  // Menu title
            'manage_options',                                        // Capability
            'login-register-woo',                                   // Menu slug
            array(__CLASS__, 'dashboard_page')                      // Function
        );
        
        // General Settings submenu
        add_submenu_page(
            'login-register-woo',                                   // Parent slug
            __('General Settings', 'login-register-woo'),           // Page title
            __('General Settings', 'login-register-woo'),           // Menu title
            'manage_options',                                        // Capability
            'lrw-general-settings',                                 // Menu slug
            array(__CLASS__, 'general_settings_page')               // Function
        );
        
        // Payment Settings submenu
        add_submenu_page(
            'login-register-woo',                                   // Parent slug
            __('Payment Settings', 'login-register-woo'),           // Page title
            __('Payment Settings', 'login-register-woo'),           // Menu title
            'manage_options',                                        // Capability
            'lrw-payment-settings',                                 // Menu slug
            array(__CLASS__, 'payment_settings_page')               // Function
        );
        
        // Payment Logs submenu
        add_submenu_page(
            'login-register-woo',                                   // Parent slug
            __('Payment Logs', 'login-register-woo'),               // Page title
            __('Payment Logs', 'login-register-woo'),               // Menu title
            'manage_options',                                        // Capability
            'lrw-payment-logs',                                     // Menu slug
            array(__CLASS__, 'payment_logs_page')                   // Function
        );
        
        // Debug Tools submenu
        add_submenu_page(
            'login-register-woo',                                   // Parent slug
            __('Debug Tools', 'login-register-woo'),                // Page title
            __('Debug Tools', 'login-register-woo'),                // Menu title
            'manage_options',                                        // Capability
            'lrw-debug-tools',                                      // Menu slug
            array(__CLASS__, 'debug_tools_page')                    // Function
        );
        
        // User Profile page
        add_submenu_page(
            null, // Parent slug (null to hide from menu)
            __('User Profile', 'login-register-woo'), // Page title
            __('User Profile', 'login-register-woo'), // Menu title
            'manage_options', // Capability
            'lrw-user-profile', // Menu slug
            array(__CLASS__, 'user_profile_page') // Function
        );
        
        // Shortcodes & Help submenu
    }
    
    /**
     * Handle admin actions
     */
    public static function handle_admin_actions() {
        if (isset($_POST['lrw_create_pages']) && check_admin_referer('lrw_admin_action', 'lrw_admin_nonce')) {
            LRW_Templates::create_default_pages();
            add_action('admin_notices', array(__CLASS__, 'pages_created_notice'));
        }
        
        if (isset($_POST['lrw_save_settings']) && check_admin_referer('lrw_settings_action', 'lrw_settings_nonce')) {
            // Save redirect URL settings
            $login_redirect_url = isset($_POST['lrw_login_redirect_url']) ? esc_url_raw($_POST['lrw_login_redirect_url']) : '';
            update_option('lrw_login_redirect_url', $login_redirect_url);
            
            $register_redirect_url = isset($_POST['lrw_register_redirect_url']) ? esc_url_raw($_POST['lrw_register_redirect_url']) : '';
            update_option('lrw_register_redirect_url', $register_redirect_url);
            
            add_action('admin_notices', array(__CLASS__, 'settings_saved_notice'));
        }
        
        if (isset($_POST['lrw_test_api']) && check_admin_referer('lrw_test_api_action', 'lrw_test_api_nonce')) {
            self::test_rupantorpay_connection();
        }
        
        if (isset($_POST['lrw_check_pending_payments']) && check_admin_referer('lrw_check_pending_action', 'lrw_check_pending_nonce')) {
            self::check_pending_payments();
        }
        
        if (isset($_POST['lrw_test_webhook']) && check_admin_referer('lrw_test_webhook_action', 'lrw_test_webhook_nonce')) {
            self::test_webhook_endpoint();
        }
        
        if (isset($_POST['lrw_create_users_manually']) && check_admin_referer('lrw_create_users_action', 'lrw_create_users_nonce')) {
            self::create_users_manually();
        }
        
        if (isset($_POST['lrw_create_tables']) && check_admin_referer('lrw_create_tables_action', 'lrw_create_tables_nonce')) {
            self::create_database_tables();
        }
        
        if (isset($_POST['lrw_save_payment_settings']) && check_admin_referer('lrw_payment_settings_action', 'lrw_payment_settings_nonce')) {
            // Save payment settings
            $fee_enabled = isset($_POST['lrw_registration_fee_enabled']) ? 'yes' : 'no';
            $fee_amount = isset($_POST['lrw_registration_fee_amount']) ? floatval($_POST['lrw_registration_fee_amount']) : 0;
            $currency = isset($_POST['lrw_registration_currency']) ? sanitize_text_field($_POST['lrw_registration_currency']) : 'BDT';
            $api_key = isset($_POST['lrw_rupantorpay_api_key']) ? sanitize_text_field($_POST['lrw_rupantorpay_api_key']) : '';
            $payment_site = isset($_POST['lrw_rupantorpay_payment_site']) ? esc_url_raw($_POST['lrw_rupantorpay_payment_site']) : 'https://payment.rupantorpay.com/';
            $currency_rate = isset($_POST['lrw_rupantorpay_currency_rate']) ? floatval($_POST['lrw_rupantorpay_currency_rate']) : 110;
            
            update_option('lrw_registration_fee_enabled', $fee_enabled);
            update_option('lrw_registration_fee_amount', $fee_amount);
            update_option('lrw_registration_currency', $currency);
            update_option('lrw_rupantorpay_api_key', $api_key);
            update_option('lrw_rupantorpay_payment_site', $payment_site);
            update_option('lrw_rupantorpay_currency_rate', $currency_rate);
            
            // Create payment tables if they don't exist
            if (!LRW_Payment_Database::tables_exist()) {
                LRW_Payment_Database::create_tables();
            }
            
            add_action('admin_notices', array(__CLASS__, 'payment_settings_saved_notice'));
        }
        
        // Handle delete payment action
        if (isset($_POST['lrw_delete_payment']) && check_admin_referer('lrw_delete_payment_action', 'lrw_delete_payment_nonce')) {
            $payment_id = intval($_POST['payment_id']);
            if ($payment_id > 0) {
                global $wpdb;
                $table_name = $wpdb->prefix . 'lrw_registration_payments';
                $deleted = $wpdb->delete($table_name, array('id' => $payment_id), array('%d'));
                
                if ($deleted) {
                    add_action('admin_notices', function() {
                        ?>
                        <div class="notice notice-success is-dismissible">
                            <p><?php _e('Payment record deleted successfully.', 'login-register-woo'); ?></p>
                        </div>
                        <?php
                    });
                } else {
                    add_action('admin_notices', function() {
                        ?>
                        <div class="notice notice-error is-dismissible">
                            <p><?php _e('Failed to delete payment record.', 'login-register-woo'); ?></p>
                        </div>
                        <?php
                    });
                }
            }
        }
    }
    
    /**
     * Dashboard page content
     */
    public static function dashboard_page() {
        ?>
        <div class="lrw-admin-wrap">
            <div class="lrw-admin-content">
                <!-- System Status Overview -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-dashboard"></span>
                        <h2><?php _e('System Status', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <?php
                        $login_page = get_page_by_path('login');
                        $register_page = get_page_by_path('register');
                        $forgot_password_page = get_page_by_path('forgot-password');
                        $payment_enabled = get_option('lrw_registration_fee_enabled', 'no') === 'yes';
                        $api_key_set = !empty(get_option('lrw_rupantorpay_api_key'));
                        ?>
                        
                        <div class="lrw-status-grid">
                            <div class="lrw-status-item <?php echo $login_page ? 'success' : 'error'; ?>">
                                <h4><?php _e('Login Page', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo $login_page ? 'success' : 'error'; ?>">
                                    <?php if ($login_page): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Active', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Missing', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="lrw-status-item <?php echo $register_page ? 'success' : 'error'; ?>">
                                <h4><?php _e('Register Page', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo $register_page ? 'success' : 'error'; ?>">
                                    <?php if ($register_page): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Active', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Missing', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="lrw-status-item <?php echo $payment_enabled && $api_key_set ? 'success' : 'warning'; ?>">
                                <h4><?php _e('Payment System', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo $payment_enabled && $api_key_set ? 'success' : 'warning'; ?>">
                                    <?php if ($payment_enabled && $api_key_set): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Configured', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-warning"></span>
                                        <span><?php _e('Not Configured', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (LRW_Payment_Database::tables_exist()): ?>
                            <h3 style="margin-top: 30px; margin-bottom: 20px; color: #2c3e50; font-size: 18px;">
                                <span class="dashicons dashicons-chart-bar" style="margin-right: 8px;"></span>
                                <?php _e('Quick Stats', 'login-register-woo'); ?>
                            </h3>
                            
                            <?php 
                            $stats = LRW_Payment_Database::get_payment_stats();
                            ?>
                            
                            <div class="lrw-stats-grid">
                                <div class="lrw-stat-card">
                                    <h3><?php echo esc_html($stats['total']); ?></h3>
                                    <p><?php _e('Total Payments', 'login-register-woo'); ?></p>
                                </div>
                                
                                <div class="lrw-stat-card">
                                    <h3><?php echo esc_html($stats['completed']); ?></h3>
                                    <p><?php _e('Completed', 'login-register-woo'); ?></p>
                                </div>
                                
                                <div class="lrw-stat-card pending">
                                    <h3><?php echo esc_html($stats['pending']); ?></h3>
                                    <p><?php _e('Pending', 'login-register-woo'); ?></p>
                                </div>
                                
                                <div class="lrw-stat-card revenue">
                                    <h3><?php echo esc_html($stats['revenue'] ? $stats['revenue'] : '0'); ?></h3>
                                    <p><?php _e('Revenue (BDT)', 'login-register-woo'); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Payment Logs -->
                <?php if (LRW_Payment_Database::tables_exist()): ?>
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-list-view"></span>
                        <h2><?php _e('Recent Payment Logs', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <?php 
                        $recent_payments = LRW_Payment_Database::get_recent_payments(10);
                        if (!empty($recent_payments)): ?>
                            <table class="lrw-payments-table">
                                <thead>
                                    <tr>
                                        <th><?php _e('Email', 'login-register-woo'); ?></th>
                                        <th><?php _e('Amount', 'login-register-woo'); ?></th>
                                        <th><?php _e('Status', 'login-register-woo'); ?></th>
                                        <th><?php _e('Date', 'login-register-woo'); ?></th>
                                        <th><?php _e('Actions', 'login-register-woo'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_payments as $payment): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo esc_html($payment->user_data['email']); ?></strong>
                                                <br><small style="color: #6c757d;">
                                                    <?php echo esc_html($payment->user_data['first_name'] . ' ' . $payment->user_data['last_name']); ?>
                                                </small>
                                            </td>
                                            <td><strong><?php echo esc_html($payment->amount . ' BDT'); ?></strong></td>
                                            <td>
                                                <?php 
                                                $status_classes = [
                                                    'completed' => 'success',
                                                    'pending' => 'warning', 
                                                    'failed' => 'error',
                                                    'cancelled' => 'error'
                                                ];
                                                $status_class = $status_classes[$payment->status] ?? 'error';
                                                $status_icons = [
                                                    'completed' => 'yes-alt',
                                                    'pending' => 'clock', 
                                                    'failed' => 'dismiss',
                                                    'cancelled' => 'no-alt'
                                                ];
                                                $status_icon = $status_icons[$payment->status] ?? 'minus';
                                                ?>
                                                <span class="status <?php echo $status_class; ?>" style="display: flex; align-items: center; gap: 5px;">
                                                    <span class="dashicons dashicons-<?php echo $status_icon; ?>" style="font-size: 16px;"></span>
                                                    <?php echo esc_html(ucfirst($payment->status)); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo esc_html(date('M j, Y', strtotime($payment->created_at))); ?>
                                                <br><small style="color: #6c757d;">
                                                    <?php echo esc_html(date('H:i', strtotime($payment->created_at))); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php if ($payment->status === 'pending'): ?>
                                                    <span style="color: #ffc107; font-size: 12px;">
                                                        <span class="dashicons dashicons-warning" style="font-size: 14px;"></span>
                                                        <?php _e('Needs Review', 'login-register-woo'); ?>
                                                    </span>
                                                <?php elseif ($payment->status === 'completed'): ?>
                                                    <?php 
                                                    $user_exists = email_exists($payment->user_data['email']);
                                                    if ($user_exists): ?>
                                                            <a href="<?php echo admin_url('admin.php?page=lrw-user-profile&user_id=' . $user_exists); ?>"
                                                               class="lrw-btn lrw-btn-secondary" 
                                                               style="font-size: 11px; padding: 4px 8px;">
                                                            <span class="dashicons dashicons-visibility" style="font-size: 12px;"></span>
                                                        </a>
                                                    <?php else: ?>
                                                        <span style="color: #dc3545; font-size: 12px;">
                                                            <span class="dashicons dashicons-warning" style="font-size: 14px;"></span>
                                                            <?php _e('User Missing', 'login-register-woo'); ?>
                                                        </span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span style="color: #6c757d; font-size: 12px;">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            
                            <div style="margin-top: 15px; text-align: center;">
                                <a href="<?php echo admin_url('admin.php?page=lrw-payment-logs'); ?>" class="lrw-btn lrw-btn-secondary">
                                    <span class="dashicons dashicons-visibility"></span>
                                    <?php _e('View All Payment Logs', 'login-register-woo'); ?>
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="lrw-alert info">
                                <span class="dashicons dashicons-info" style="margin-right: 8px;"></span>
                                <?php _e('No payment logs yet. Once users start registering with payments, their activity will appear here.', 'login-register-woo'); ?>
                            </div>
                            
                            <div style="margin-top: 15px; text-align: center;">
                                <a href="<?php echo admin_url('admin.php?page=lrw-payment-settings'); ?>" class="lrw-btn lrw-btn-primary">
                                    <span class="dashicons dashicons-admin-settings"></span>
                                    <?php _e('Configure Payment Settings', 'login-register-woo'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <!-- Payment System Not Configured -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-warning"></span>
                        <h2><?php _e('Payment System', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <div class="lrw-alert warning">
                            <strong><?php _e('Payment System Not Configured', 'login-register-woo'); ?></strong>
                            <p><?php _e('The payment database tables are not created yet. Configure your payment settings to start tracking registration payments.', 'login-register-woo'); ?></p>
                        </div>
                        
                        <div style="margin-top: 15px; text-align: center;">
                            <a href="<?php echo admin_url('admin.php?page=lrw-payment-settings'); ?>" class="lrw-btn lrw-btn-primary">
                                <span class="dashicons dashicons-admin-settings"></span>
                                <?php _e('Setup Payment System', 'login-register-woo'); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    
    /**
     * General Settings page content
     */
    public static function general_settings_page() {
        ?>
        <div class="lrw-admin-wrap">
            <div class="lrw-admin-content">
                <!-- Login Settings Card -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-admin-settings"></span>
                        <h2><?php _e('Login Settings', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <p><?php _e('Configure login behavior and redirect settings for your users.', 'login-register-woo'); ?></p>
                        
                        <form method="post" action="">
                            <?php wp_nonce_field('lrw_settings_action', 'lrw_settings_nonce'); ?>
                            
                            <div class="lrw-form-grid">
                                <div class="lrw-form-group">
                                    <label for="lrw_login_redirect_url"><?php _e('Login Redirect URL', 'login-register-woo'); ?></label>
                                    <input type="url" id="lrw_login_redirect_url" name="lrw_login_redirect_url" 
                                           value="<?php echo esc_attr(get_option('lrw_login_redirect_url', '')); ?>" 
                                           placeholder="https://yoursite.com/dashboard">
                                    <p class="description">
                                        <?php _e('Enter the URL where users should be redirected after successful login. Leave empty to redirect to the home page.', 'login-register-woo'); ?>
                                    </p>
                                </div>
                                
                                <div class="lrw-form-group">
                                    <label for="lrw_register_redirect_url"><?php _e('Registration Redirect URL', 'login-register-woo'); ?></label>
                                    <input type="url" id="lrw_register_redirect_url" name="lrw_register_redirect_url" 
                                           value="<?php echo esc_attr(get_option('lrw_register_redirect_url', '')); ?>" 
                                           placeholder="https://yoursite.com/welcome">
                                    <p class="description">
                                        <?php _e('Enter the URL where users should be redirected after successful registration. Leave empty to redirect to the login page with success message.', 'login-register-woo'); ?>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="lrw-button-group">
                                <button type="submit" name="lrw_save_settings" class="lrw-btn lrw-btn-primary">
                                    <span class="dashicons dashicons-yes"></span>
                                    <?php _e('Save Settings', 'login-register-woo'); ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Dedicated Pages Card -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-admin-page"></span>
                        <h2><?php _e('Dedicated Pages', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <p><?php _e('Create dedicated login and register pages without theme header and footer for a cleaner experience.', 'login-register-woo'); ?></p>
                        
                        <?php
                        $login_page = get_page_by_path('login');
                        $register_page = get_page_by_path('register');
                        $forgot_password_page = get_page_by_path('forgot-password');
                        ?>
                        
                        <div class="lrw-status-grid">
                            <div class="lrw-status-item <?php echo $login_page ? 'success' : 'error'; ?>">
                                <h4><?php _e('Login Page', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo $login_page ? 'success' : 'error'; ?>">
                                    <?php if ($login_page): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Active', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Not Found', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($login_page): ?>
                                    <a href="<?php echo get_permalink($login_page->ID); ?>" target="_blank" class="lrw-btn lrw-btn-secondary" style="margin-top: 10px; font-size: 12px; padding: 6px 12px;">
                                        <span class="dashicons dashicons-external"></span>
                                        <?php _e('View Page', 'login-register-woo'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <div class="lrw-status-item <?php echo $register_page ? 'success' : 'error'; ?>">
                                <h4><?php _e('Register Page', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo $register_page ? 'success' : 'error'; ?>">
                                    <?php if ($register_page): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Active', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Not Found', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($register_page): ?>
                                    <a href="<?php echo get_permalink($register_page->ID); ?>" target="_blank" class="lrw-btn lrw-btn-secondary" style="margin-top: 10px; font-size: 12px; padding: 6px 12px;">
                                        <span class="dashicons dashicons-external"></span>
                                        <?php _e('View Page', 'login-register-woo'); ?>
                                    </a>
                                <?php endif; ?>
                                <?php if (!get_option('users_can_register')): ?>
                                    <div class="lrw-alert warning" style="margin-top: 10px; padding: 8px; font-size: 12px;">
                                        <?php _e('Note: User registration is disabled in WordPress settings.', 'login-register-woo'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="lrw-status-item <?php echo $forgot_password_page ? 'success' : 'error'; ?>">
                                <h4><?php _e('Forgot Password Page', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo $forgot_password_page ? 'success' : 'error'; ?>">
                                    <?php if ($forgot_password_page): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Active', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Not Found', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($forgot_password_page): ?>
                                    <a href="<?php echo get_permalink($forgot_password_page->ID); ?>" target="_blank" class="lrw-btn lrw-btn-secondary" style="margin-top: 10px; font-size: 12px; padding: 6px 12px;">
                                        <span class="dashicons dashicons-external"></span>
                                        <?php _e('View Page', 'login-register-woo'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if (!$login_page || (!$register_page && get_option('users_can_register')) || !$forgot_password_page): ?>
                            <div class="lrw-alert warning">
                                <strong><?php _e('Action Required:', 'login-register-woo'); ?></strong>
                                <?php _e('Some pages are missing. Click the button below to create them automatically.', 'login-register-woo'); ?>
                            </div>
                            
                            <form method="post" action="">
                                <?php wp_nonce_field('lrw_admin_action', 'lrw_admin_nonce'); ?>
                                <div class="lrw-button-group">
                                    <button type="submit" name="lrw_create_pages" class="lrw-btn lrw-btn-primary">
                                        <span class="dashicons dashicons-plus-alt"></span>
                                        <?php _e('Create Missing Pages', 'login-register-woo'); ?>
                                    </button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="lrw-alert success">
                                <strong><?php _e('All Set!', 'login-register-woo'); ?></strong>
                                <?php _e('All required pages have been created and are ready to use.', 'login-register-woo'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Show notice when pages are created
     */
    public static function pages_created_notice() {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Login and register pages have been created successfully!', 'login-register-woo'); ?></p>
        </div>
        <?php
    }
    
    /**
     * Show notice when settings are saved
     */
    public static function settings_saved_notice() {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Settings have been saved successfully!', 'login-register-woo'); ?></p>
        </div>
        <?php
    }
    
    /**
     * Show notice when payment settings are saved
     */
    public static function payment_settings_saved_notice() {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Payment settings have been saved successfully!', 'login-register-woo'); ?></p>
        </div>
        <?php
    }
    
    /**
     * Test Rupantorpay API connection
     */
    public static function test_rupantorpay_connection() {
        $payment_handler = new LRW_Payment_Handler();
        
        // Test data
        $test_user_data = array(
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com'
        );
        
        $test_amount = 10; // Small test amount
        $test_session_id = 'test_' . time();
        
        $result = $payment_handler->create_registration_payment($test_user_data, $test_amount, $test_session_id);
        
        if ($result['success']) {
            add_action('admin_notices', function() {
                ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php _e('✅ Rupantorpay API connection successful! Payment gateway is working properly.', 'login-register-woo'); ?></p>
                </div>
                <?php
            });
        } else {
            add_action('admin_notices', function() use ($result) {
                ?>
                <div class="notice notice-error is-dismissible">
                    <p><?php printf(__('❌ Rupantorpay API connection failed: %s', 'login-register-woo'), esc_html($result['message'])); ?></p>
                    <p><strong><?php _e('Common solutions:', 'login-register-woo'); ?></strong></p>
                    <ul>
                        <li><?php _e('1. Check if your API key is correct', 'login-register-woo'); ?></li>
                        <li><?php _e('2. Verify your Rupantorpay account is active', 'login-register-woo'); ?></li>
                        <li><?php _e('3. Check your server\'s internet connection', 'login-register-woo'); ?></li>
                        <li><?php _e('4. Review error logs for detailed information', 'login-register-woo'); ?></li>
                    </ul>
                </div>
                <?php
            });
        }
    }
    
    /**
     * Check and process pending payments
     */
    public static function check_pending_payments() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        // Get pending payments
        $pending_payments = $wpdb->get_results(
            "SELECT * FROM {$table_name} WHERE status = 'pending' ORDER BY created_at DESC LIMIT 20"
        );
        
        if (empty($pending_payments)) {
            add_action('admin_notices', function() {
                ?>
                <div class="notice notice-info is-dismissible">
                    <p><?php _e('✅ No pending payments found. All payments have been processed.', 'login-register-woo'); ?></p>
                </div>
                <?php
            });
            return;
        }
        
        $payment_handler = new LRW_Payment_Handler();
        $processed_count = 0;
        $created_users = 0;
        $already_exists = 0;
        $failed_verifications = 0;
        $detailed_results = array();
        
        foreach ($pending_payments as $payment) {
            $user_data = json_decode($payment->user_data, true);
            $payment_data = json_decode($payment->payment_data, true);
            $email = $user_data['email'];
            
            // Try to get transaction ID from different sources
            $transaction_id = null;
            if (isset($payment_data['transaction_id'])) {
                $transaction_id = $payment_data['transaction_id'];
            } elseif (isset($payment_data['trx_id'])) {
                $transaction_id = $payment_data['trx_id'];
            } elseif (isset($payment->transaction_id)) {
                $transaction_id = $payment->transaction_id;
            }
            
            if (!$transaction_id) {
                // No transaction ID stored - this means payment was created but webhook never called
                // Let's try to find the payment by email and amount using a different approach
                $detailed_results[] = "⚠️ {$email} - No transaction ID found. Payment may be stuck or webhook not received.";
                
                // For now, we can't process this payment without transaction ID
                // In a real scenario, you might want to check Rupantorpay dashboard manually
                continue;
            }
            
            // Verify payment status
            $verification = $payment_handler->verify_payment($transaction_id);
            
            if ($verification['success'] && ($verification['status'] === 'COMPLETED' || $verification['status'] === '2')) {
                // Payment is completed - check if user already exists
                if (username_exists($user_data['username']) || email_exists($user_data['email'])) {
                    $already_exists++;
                    $detailed_results[] = "✅ {$email} - User already exists, marked as completed";
                    
                    // Update payment status even if user exists
                    $payment_handler->update_payment_status($payment->session_id, 'completed', $transaction_id);
                    $processed_count++;
                } else {
                    // Create user account
                    $user_id = wp_create_user($user_data['username'], $user_data['password'], $user_data['email']);
                    
                    if (!is_wp_error($user_id)) {
                        // Update user meta
                        wp_update_user(array(
                            'ID' => $user_id,
                            'first_name' => $user_data['first_name'],
                            'last_name' => $user_data['last_name'],
                            'display_name' => $user_data['first_name'] . ' ' . $user_data['last_name']
                        ));
                        
                        // Add payment meta
                        update_user_meta($user_id, 'lrw_registration_transaction_id', $transaction_id);
                        update_user_meta($user_id, 'lrw_registration_amount', $payment->amount);
                        update_user_meta($user_id, 'lrw_registration_date', current_time('mysql'));
                        
                        $created_users++;
                        $detailed_results[] = "🎉 {$email} - User created successfully (ID: {$user_id})";
                        
                        // Update payment status
                        $payment_handler->update_payment_status($payment->session_id, 'completed', $transaction_id);
                        $processed_count++;
                    } else {
                        $detailed_results[] = "❌ {$email} - Failed to create user: " . $user_id->get_error_message();
                    }
                }
            } else {
                $failed_verifications++;
                $status = $verification['status'] ?? 'unknown';
                $detailed_results[] = "⏳ {$email} - Payment not completed yet (Status: {$status})";
            }
        }
        
        add_action('admin_notices', function() use ($processed_count, $created_users, $already_exists, $failed_verifications, $detailed_results) {
            ?>
            <div class="notice notice-success is-dismissible">
                <h3><?php _e('Payment Processing Results', 'login-register-woo'); ?></h3>
                <p><strong><?php printf(__('✅ Processed %d payments:', 'login-register-woo'), $processed_count); ?></strong></p>
                <ul>
                    <li><?php printf(__('🎉 Created %d new user accounts', 'login-register-woo'), $created_users); ?></li>
                    <?php if ($already_exists > 0): ?>
                        <li><?php printf(__('✅ Found %d users that already existed', 'login-register-woo'), $already_exists); ?></li>
                    <?php endif; ?>
                    <?php if ($failed_verifications > 0): ?>
                        <li><?php printf(__('⏳ %d payments still pending verification', 'login-register-woo'), $failed_verifications); ?></li>
                    <?php endif; ?>
                </ul>
                
                <?php if (!empty($detailed_results)): ?>
                    <details style="margin-top: 10px;">
                        <summary style="cursor: pointer; font-weight: bold;"><?php _e('Show detailed results', 'login-register-woo'); ?></summary>
                        <ul style="margin-top: 10px; font-family: monospace; font-size: 12px;">
                            <?php foreach ($detailed_results as $result): ?>
                                <li><?php echo esc_html($result); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php endif; ?>
            </div>
            <?php
        });
    }
    
    /**
     * Test webhook endpoint accessibility
     */
    public static function test_webhook_endpoint() {
        $webhook_url = site_url('/?wc-api=lrw_payment_webhook&session_id=test_session');
        
        // Test if webhook URL is accessible
        $response = wp_remote_get($webhook_url, array(
            'timeout' => 10,
            'sslverify' => false
        ));
        
        if (is_wp_error($response)) {
            add_action('admin_notices', function() use ($response) {
                ?>
                <div class="notice notice-error is-dismissible">
                    <p><?php printf(__('❌ Webhook URL test failed: %s', 'login-register-woo'), esc_html($response->get_error_message())); ?></p>
                    <p><strong><?php _e('Possible issues:', 'login-register-woo'); ?></strong></p>
                    <ul>
                        <li><?php _e('Your site may not be accessible from external servers', 'login-register-woo'); ?></li>
                        <li><?php _e('Firewall or hosting provider may be blocking webhook calls', 'login-register-woo'); ?></li>
                        <li><?php _e('SSL certificate issues (if using HTTPS)', 'login-register-woo'); ?></li>
                    </ul>
                </div>
                <?php
            });
        } else {
            $response_code = wp_remote_retrieve_response_code($response);
            $response_body = wp_remote_retrieve_body($response);
            
            add_action('admin_notices', function() use ($response_code, $response_body, $webhook_url) {
                ?>
                <div class="notice notice-info is-dismissible">
                    <h3><?php _e('Webhook URL Test Results', 'login-register-woo'); ?></h3>
                    <p><strong><?php _e('Webhook URL:', 'login-register-woo'); ?></strong> <code><?php echo esc_html($webhook_url); ?></code></p>
                    <p><strong><?php _e('Response Code:', 'login-register-woo'); ?></strong> <?php echo esc_html($response_code); ?></p>
                    
                    <?php if ($response_code === 200): ?>
                        <p style="color: green;">✅ <?php _e('Webhook URL is accessible! This is good.', 'login-register-woo'); ?></p>
                    <?php else: ?>
                        <p style="color: orange;">⚠️ <?php printf(__('Webhook returned status %d. This may indicate an issue.', 'login-register-woo'), $response_code); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($response_body)): ?>
                        <details>
                            <summary style="cursor: pointer;"><?php _e('Show response body', 'login-register-woo'); ?></summary>
                            <pre style="background: #f0f0f0; padding: 10px; margin-top: 10px; font-size: 12px; overflow-x: auto;"><?php echo esc_html($response_body); ?></pre>
                        </details>
                    <?php endif; ?>
                    
                    <p><strong><?php _e('Next steps:', 'login-register-woo'); ?></strong></p>
                    <ul>
                        <li><?php _e('If the webhook is accessible, the issue may be with Rupantorpay not calling it', 'login-register-woo'); ?></li>
                        <li><?php _e('Check your Rupantorpay dashboard for webhook logs', 'login-register-woo'); ?></li>
                        <li><?php _e('Ensure your site URL is correct in Rupantorpay settings', 'login-register-woo'); ?></li>
                    </ul>
                </div>
                <?php
            });
        }
    }
    
    /**
     * Create users manually for pending payments (assuming they were paid)
     */
    public static function create_users_manually() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        // Get pending payments
        $pending_payments = $wpdb->get_results(
            "SELECT * FROM {$table_name} WHERE status = 'pending' ORDER BY created_at DESC"
        );
        
        if (empty($pending_payments)) {
            add_action('admin_notices', function() {
                ?>
                <div class="notice notice-info is-dismissible">
                    <p><?php _e('✅ No pending payments found to process.', 'login-register-woo'); ?></p>
                </div>
                <?php
            });
            return;
        }
        
        $payment_handler = new LRW_Payment_Handler();
        $created_users = 0;
        $already_exists = 0;
        $failed_creations = 0;
        $detailed_results = array();
        
        foreach ($pending_payments as $payment) {
            $user_data = json_decode($payment->user_data, true);
            $email = $user_data['email'];
            
            // Check if user already exists
            if (username_exists($user_data['username']) || email_exists($user_data['email'])) {
                $already_exists++;
                $detailed_results[] = "✅ {$email} - User already exists, marked as completed";
                
                // Update payment status
                $payment_handler->update_payment_status($payment->session_id, 'completed', 'manual_creation');
            } else {
                // Create user account
                $user_id = wp_create_user($user_data['username'], $user_data['password'], $user_data['email']);
                
                if (!is_wp_error($user_id)) {
                    // Update user meta
                    wp_update_user(array(
                        'ID' => $user_id,
                        'first_name' => $user_data['first_name'],
                        'last_name' => $user_data['last_name'],
                        'display_name' => $user_data['first_name'] . ' ' . $user_data['last_name']
                    ));
                    
                    // Add payment meta
                    update_user_meta($user_id, 'lrw_registration_amount', $payment->amount);
                    update_user_meta($user_id, 'lrw_registration_date', current_time('mysql'));
                    update_user_meta($user_id, 'lrw_registration_method', 'manual_creation');
                    
                    $created_users++;
                    $detailed_results[] = "🎉 {$email} - User created successfully (ID: {$user_id})";
                    
                    // Update payment status
                    $payment_handler->update_payment_status($payment->session_id, 'completed', 'manual_creation');
                } else {
                    $failed_creations++;
                    $detailed_results[] = "❌ {$email} - Failed to create user: " . $user_id->get_error_message();
                }
            }
        }
        
        add_action('admin_notices', function() use ($created_users, $already_exists, $failed_creations, $detailed_results) {
            ?>
            <div class="notice notice-success is-dismissible">
                <h3><?php _e('Manual User Creation Results', 'login-register-woo'); ?></h3>
                <p><strong><?php _e('✅ Processing completed:', 'login-register-woo'); ?></strong></p>
                <ul>
                    <li><?php printf(__('🎉 Created %d new user accounts', 'login-register-woo'), $created_users); ?></li>
                    <?php if ($already_exists > 0): ?>
                        <li><?php printf(__('✅ Found %d users that already existed', 'login-register-woo'), $already_exists); ?></li>
                    <?php endif; ?>
                    <?php if ($failed_creations > 0): ?>
                        <li><?php printf(__('❌ %d user creations failed', 'login-register-woo'), $failed_creations); ?></li>
                    <?php endif; ?>
                </ul>
                
                <p><strong><?php _e('⚠️ Important Note:', 'login-register-woo'); ?></strong> <?php _e('This created users for all pending payments assuming they were paid. Please verify payments in your Rupantorpay dashboard.', 'login-register-woo'); ?></p>
                
                <?php if (!empty($detailed_results)): ?>
                    <details style="margin-top: 10px;">
                        <summary style="cursor: pointer; font-weight: bold;"><?php _e('Show detailed results', 'login-register-woo'); ?></summary>
                        <ul style="margin-top: 10px; font-family: monospace; font-size: 12px;">
                            <?php foreach ($detailed_results as $result): ?>
                                <li><?php echo esc_html($result); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php endif; ?>
            </div>
            <?php
        });
    }
    
    /**
     * Create database tables manually
     */
    public static function create_database_tables() {
        // Create the payment tables
        LRW_Payment_Database::create_tables();
        
        // Check if tables were created successfully
        global $wpdb;
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") == $table_name;
        
        if ($table_exists) {
            add_action('admin_notices', function() {
                ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php _e('✅ Database tables created successfully!', 'login-register-woo'); ?></p>
                    <p><?php _e('You can now use the payment system. Try making a test payment.', 'login-register-woo'); ?></p>
                </div>
                <?php
            });
        } else {
            add_action('admin_notices', function() {
                ?>
                <div class="notice notice-error is-dismissible">
                    <p><?php _e('❌ Failed to create database tables.', 'login-register-woo'); ?></p>
                    <p><strong><?php _e('Possible solutions:', 'login-register-woo'); ?></strong></p>
                    <ul>
                        <li><?php _e('Check if your WordPress user has database CREATE privileges', 'login-register-woo'); ?></li>
                        <li><?php _e('Contact your hosting provider for database permissions', 'login-register-woo'); ?></li>
                        <li><?php _e('Check WordPress error logs for detailed error messages', 'login-register-woo'); ?></li>
                    </ul>
                </div>
                <?php
            });
        }
    }
    
    /**
     * Payment Settings page content
     */
    public static function payment_settings_page() {
        ?>
        <div class="lrw-admin-wrap">
            <div class="lrw-admin-content">
                <!-- Payment Settings Card -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-money-alt"></span>
                        <h2><?php _e('Registration Payment Settings', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <p><?php _e('Configure registration fees using Rupantorpay payment gateway for Bangladeshi payment methods.', 'login-register-woo'); ?></p>
                        
                        <form method="post" action="">
                            <?php wp_nonce_field('lrw_payment_settings_action', 'lrw_payment_settings_nonce'); ?>
                            
                            <div class="lrw-form-grid">
                                <div class="lrw-form-group">
                                    <label>
                                        <input type="checkbox" name="lrw_registration_fee_enabled" value="1" 
                                               <?php checked(get_option('lrw_registration_fee_enabled', 'no'), 'yes'); ?>>
                                        <?php _e('Enable Registration Fee', 'login-register-woo'); ?>
                                    </label>
                                    <p class="description">
                                        <?php _e('Require payment for user registration to prevent spam and generate revenue.', 'login-register-woo'); ?>
                                    </p>
                                </div>
                                
                                <div class="lrw-form-group">
                                    <label for="lrw_registration_fee_amount"><?php _e('Registration Fee Amount', 'login-register-woo'); ?></label>
                                    <div style="display: flex; gap: 10px; align-items: center;">
                                        <input type="number" id="lrw_registration_fee_amount" name="lrw_registration_fee_amount" 
                                               value="<?php echo esc_attr(get_option('lrw_registration_fee_amount', '100')); ?>" 
                                               min="0" step="0.01" style="width: 120px;">
                                        <select name="lrw_registration_currency" style="width: 80px;">
                                            <option value="BDT" <?php selected(get_option('lrw_registration_currency', 'BDT'), 'BDT'); ?>>BDT</option>
                                            <option value="USD" <?php selected(get_option('lrw_registration_currency', 'BDT'), 'USD'); ?>>USD</option>
                                        </select>
                                    </div>
                                    <p class="description">
                                        <?php _e('Set the registration fee amount. If USD is selected, it will be converted to BDT using the exchange rate below.', 'login-register-woo'); ?>
                                    </p>
                                </div>
                                
                                <div class="lrw-form-group">
                                    <label for="lrw_rupantorpay_api_key"><?php _e('Rupantorpay API Key', 'login-register-woo'); ?></label>
                                    <input type="text" id="lrw_rupantorpay_api_key" name="lrw_rupantorpay_api_key" 
                                           value="<?php echo esc_attr(get_option('lrw_rupantorpay_api_key', '')); ?>" 
                                           placeholder="Enter your Rupantorpay API key">
                                    <p class="description">
                                        <?php _e('Get your API key from <a href="https://rupantorpay.com/user/brands" target="_blank">Rupantorpay Panel → Brands</a>', 'login-register-woo'); ?>
                                    </p>
                                </div>
                                
                                <div class="lrw-form-group">
                                    <label for="lrw_rupantorpay_currency_rate"><?php _e('USD to BDT Exchange Rate', 'login-register-woo'); ?></label>
                                    <input type="number" id="lrw_rupantorpay_currency_rate" name="lrw_rupantorpay_currency_rate" 
                                           value="<?php echo esc_attr(get_option('lrw_rupantorpay_currency_rate', '110')); ?>" 
                                           min="1" step="0.01" style="width: 120px;">
                                    <p class="description">
                                        <?php _e('Exchange rate for converting USD amounts to BDT.', 'login-register-woo'); ?>
                                    </p>
                                </div>
                                
                                <div class="lrw-form-group">
                                    <label for="lrw_rupantorpay_payment_site"><?php _e('Payment Site URL', 'login-register-woo'); ?></label>
                                    <input type="url" id="lrw_rupantorpay_payment_site" name="lrw_rupantorpay_payment_site" 
                                           value="<?php echo esc_attr(get_option('lrw_rupantorpay_payment_site', 'https://payment.rupantorpay.com/')); ?>" 
                                           readonly style="background: #f8f9fa;">
                                    <p class="description">
                                        <?php _e('Rupantorpay payment gateway URL (usually no need to change).', 'login-register-woo'); ?>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="lrw-button-group">
                                <button type="submit" name="lrw_save_payment_settings" class="lrw-btn lrw-btn-primary">
                                    <span class="dashicons dashicons-yes"></span>
                                    <?php _e('Save Payment Settings', 'login-register-woo'); ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Payment Logs page content
     */
    public static function payment_logs_page() {
        ?>
        <div class="lrw-admin-wrap">
            <div class="lrw-admin-content">
                <!-- Payment Statistics Card -->
                <?php if (LRW_Payment_Database::tables_exist()): ?>
                    <?php 
                    $stats = LRW_Payment_Database::get_payment_stats();
                    ?>
                    
                    <div class="lrw-card">
                        <div class="lrw-card-header">
                            <span class="dashicons dashicons-chart-bar"></span>
                            <h2><?php _e('Payment Statistics', 'login-register-woo'); ?></h2>
                        </div>
                        <div class="lrw-card-body">
                            <div class="lrw-stats-grid">
                                <div class="lrw-stat-card">
                                    <h3><?php echo esc_html($stats['total']); ?></h3>
                                    <p><?php _e('Total Payments', 'login-register-woo'); ?></p>
                                </div>
                                
                                <div class="lrw-stat-card">
                                    <h3><?php echo esc_html($stats['completed']); ?></h3>
                                    <p><?php _e('Completed Payments', 'login-register-woo'); ?></p>
                                </div>
                                
                                <div class="lrw-stat-card pending">
                                    <h3><?php echo esc_html($stats['pending']); ?></h3>
                                    <p><?php _e('Pending Payments', 'login-register-woo'); ?></p>
                                </div>
                                
                                <div class="lrw-stat-card revenue">
                                    <h3><?php echo esc_html($stats['revenue'] ? $stats['revenue'] : '0'); ?></h3>
                                    <p><?php _e('Total Revenue (BDT)', 'login-register-woo'); ?></p>
                                </div>
                            </div>
                            
                            <?php if ($stats['pending'] > 0): ?>
                                <div class="lrw-alert warning" style="margin-top: 20px;">
                                    <strong><?php _e('⚠️ Action Required:', 'login-register-woo'); ?></strong>
                                    <?php printf(__('You have %d pending payments. These may be completed payments where users were not created due to webhook issues.', 'login-register-woo'), $stats['pending']); ?>
                                    
                                    <div style="margin-top: 15px;">
                                        <a href="<?php echo admin_url('admin.php?page=lrw-debug-tools'); ?>" class="lrw-btn lrw-btn-warning">
                                            <span class="dashicons dashicons-admin-tools"></span>
                                            <?php _e('Go to Debug Tools', 'login-register-woo'); ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- All Payment Logs Card -->
                    <div class="lrw-card">
                        <div class="lrw-card-header">
                            <span class="dashicons dashicons-list-view"></span>
                            <h2><?php _e('All Payment Logs', 'login-register-woo'); ?></h2>
                        </div>
                        <div class="lrw-card-body">
                            <!-- Search Form -->
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                                <form method="get" action="">
                                    <input type="hidden" name="page" value="lrw-payment-logs">
                                    
                                    <div style="display: flex; gap: 10px; align-items: end; flex-wrap: wrap;">
                                        <div style="flex: 1; min-width: 200px;">
                                            <label for="search_term" style="display: block; margin-bottom: 5px; font-weight: 500;">
                                                <?php _e('Search', 'login-register-woo'); ?>
                                            </label>
                                            <input type="text" id="search_term" name="search" 
                                                   value="<?php echo esc_attr(isset($_GET['search']) ? $_GET['search'] : ''); ?>" 
                                                   placeholder="<?php _e('Email, name, transaction ID...', 'login-register-woo'); ?>"
                                                   style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px;">
                                        </div>
                                        
                                        <div style="min-width: 120px;">
                                            <label for="status_filter" style="display: block; margin-bottom: 5px; font-weight: 500;">
                                                <?php _e('Status', 'login-register-woo'); ?>
                                            </label>
                                            <select id="status_filter" name="status" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px;">
                                                <option value=""><?php _e('All Status', 'login-register-woo'); ?></option>
                                                <option value="completed" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'completed'); ?>><?php _e('Completed', 'login-register-woo'); ?></option>
                                                <option value="pending" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'pending'); ?>><?php _e('Pending', 'login-register-woo'); ?></option>
                                                <option value="failed" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'failed'); ?>><?php _e('Failed', 'login-register-woo'); ?></option>
                                                <option value="cancelled" <?php selected(isset($_GET['status']) ? $_GET['status'] : '', 'cancelled'); ?>><?php _e('Cancelled', 'login-register-woo'); ?></option>
                                            </select>
                                        </div>
                                        
                                        <div style="display: flex; gap: 8px;">
                                            <button type="submit" class="lrw-btn lrw-btn-primary" style="padding: 8px 16px;">
                                                <span class="dashicons dashicons-search"></span>
                                                <?php _e('Search', 'login-register-woo'); ?>
                                            </button>
                                            
                                            <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
                                                <a href="<?php echo admin_url('admin.php?page=lrw-payment-logs'); ?>" class="lrw-btn lrw-btn-secondary" style="padding: 8px 16px;">
                                                    <span class="dashicons dashicons-dismiss"></span>
                                                    <?php _e('Clear', 'login-register-woo'); ?>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                            <?php 
                            // Get search parameters
                            $search_term = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
                            $status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
                            
                            // Get pagination parameters
                            $page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
                            $per_page = 20;
                            $offset = ($page - 1) * $per_page;
                            
                            // Build search query
                            global $wpdb;
                            $table_name = $wpdb->prefix . 'lrw_registration_payments';
                            
                            $where_conditions = array();
                            $query_params = array();
                            
                            // Search term filter
                            if (!empty($search_term)) {
                                $where_conditions[] = "(user_data LIKE %s OR transaction_id LIKE %s OR session_id LIKE %s)";
                                $search_like = '%' . $wpdb->esc_like($search_term) . '%';
                                $query_params[] = $search_like;
                                $query_params[] = $search_like;
                                $query_params[] = $search_like;
                            }
                            
                            // Status filter
                            if (!empty($status_filter)) {
                                $where_conditions[] = "status = %s";
                                $query_params[] = $status_filter;
                            }
                            
                            $where_clause = '';
                            if (!empty($where_conditions)) {
                                $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
                            }
                            
                            // Get total count for pagination
                            $count_query = "SELECT COUNT(*) FROM {$table_name} {$where_clause}";
                            if (!empty($query_params)) {
                                $total_payments = $wpdb->get_var($wpdb->prepare($count_query, $query_params));
                            } else {
                                $total_payments = $wpdb->get_var($count_query);
                            }
                            $total_pages = ceil($total_payments / $per_page);
                            
                            // Get payments for current page
                            $main_query = "SELECT * FROM {$table_name} {$where_clause} ORDER BY created_at DESC LIMIT %d OFFSET %d";
                            $final_params = array_merge($query_params, array($per_page, $offset));
                            $payments = $wpdb->get_results($wpdb->prepare($main_query, $final_params));
                            
                            if (!empty($payments)): ?>
                                <!-- Search Results Info -->
                                <?php if (!empty($search_term) || !empty($status_filter)): ?>
                                    <div class="lrw-alert info" style="margin-bottom: 15px;">
                                        <span class="dashicons dashicons-search" style="margin-right: 8px;"></span>
                                        <strong><?php _e('Search Results:', 'login-register-woo'); ?></strong>
                                        <?php if (!empty($search_term)): ?>
                                            <?php printf(__('Term: "%s"', 'login-register-woo'), esc_html($search_term)); ?>
                                        <?php endif; ?>
                                        <?php if (!empty($status_filter)): ?>
                                            <?php if (!empty($search_term)) echo ' | '; ?>
                                            <?php printf(__('Status: %s', 'login-register-woo'), esc_html(ucfirst($status_filter))); ?>
                                        <?php endif; ?>
                                        <?php printf(__(' - Found %d results', 'login-register-woo'), $total_payments); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Pagination Info -->
                                <div style="margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                    <div>
                                        <strong><?php printf(__('Showing %d-%d of %d payments', 'login-register-woo'), 
                                            $offset + 1, 
                                            min($offset + $per_page, $total_payments), 
                                            $total_payments); ?></strong>
                                    </div>
                                    
                                    <?php if ($total_pages > 1): ?>
                                        <?php
                                        // Build URL parameters for pagination
                                        $url_params = array('page' => 'lrw-payment-logs');
                                        if (!empty($search_term)) $url_params['search'] = $search_term;
                                        if (!empty($status_filter)) $url_params['status'] = $status_filter;
                                        ?>
                                        <div class="lrw-button-group" style="margin: 0;">
                                            <?php if ($page > 1): ?>
                                                <?php $prev_params = array_merge($url_params, array('paged' => $page - 1)); ?>
                                                <a href="<?php echo admin_url('admin.php?' . http_build_query($prev_params)); ?>" class="lrw-btn lrw-btn-secondary" style="padding: 6px 12px; font-size: 12px;">
                                                    <span class="dashicons dashicons-arrow-left-alt2"></span>
                                                    <?php _e('Previous', 'login-register-woo'); ?>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <span style="padding: 6px 12px; background: #f8f9fa; border-radius: 4px; font-size: 12px;">
                                                <?php printf(__('Page %d of %d', 'login-register-woo'), $page, $total_pages); ?>
                                            </span>
                                            
                                            <?php if ($page < $total_pages): ?>
                                                <?php $next_params = array_merge($url_params, array('paged' => $page + 1)); ?>
                                                <a href="<?php echo admin_url('admin.php?' . http_build_query($next_params)); ?>" class="lrw-btn lrw-btn-secondary" style="padding: 6px 12px; font-size: 12px;">
                                                    <?php _e('Next', 'login-register-woo'); ?>
                                                    <span class="dashicons dashicons-arrow-right-alt2"></span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Payments Table -->
                                <table class="lrw-payments-table">
                                    <thead>
                                        <tr>
                                            <th><?php _e('ID', 'login-register-woo'); ?></th>
                                            <th><?php _e('User Details', 'login-register-woo'); ?></th>
                                            <th><?php _e('Amount', 'login-register-woo'); ?></th>
                                            <th><?php _e('Status', 'login-register-woo'); ?></th>
                                            <th><?php _e('Date', 'login-register-woo'); ?></th>
                                            <th><?php _e('Actions', 'login-register-woo'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($payments as $payment): ?>
                                            <?php $user_data = json_decode($payment->user_data, true); ?>
                                            <tr>
                                                <td>
                                                    <strong>#<?php echo esc_html($payment->id); ?></strong>
                                                    <br><small style="color: #6c757d;">
                                                        <?php echo esc_html(substr($payment->session_id, 0, 8)); ?>...
                                                    </small>
                                                </td>
                                                <td>
                                                    <strong><?php echo esc_html($user_data['email']); ?></strong>
                                                    <br><small style="color: #6c757d;">
                                                        <?php echo esc_html($user_data['first_name'] . ' ' . $user_data['last_name']); ?>
                                                    </small>
                                                    <?php if (!empty($user_data['username'])): ?>
                                                        <br><small style="color: #6c757d;">
                                                            <?php _e('Username:', 'login-register-woo'); ?> <?php echo esc_html($user_data['username']); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo esc_html($payment->amount . ' BDT'); ?></strong>
                                                    <?php if (!empty($payment->transaction_id)): ?>
                                                        <br><small style="color: #6c757d;">
                                                            TXN: <?php echo esc_html($payment->transaction_id); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $status_classes = [
                                                        'completed' => 'success',
                                                        'pending' => 'warning', 
                                                        'failed' => 'error',
                                                        'cancelled' => 'error'
                                                    ];
                                                    $status_class = $status_classes[$payment->status] ?? 'error';
                                                    $status_icons = [
                                                        'completed' => 'yes-alt',
                                                        'pending' => 'clock', 
                                                        'failed' => 'dismiss',
                                                        'cancelled' => 'no-alt'
                                                    ];
                                                    $status_icon = $status_icons[$payment->status] ?? 'minus';
                                                    ?>
                                                    <span class="status <?php echo $status_class; ?>" style="display: flex; align-items: center; gap: 5px;">
                                                        <span class="dashicons dashicons-<?php echo $status_icon; ?>" style="font-size: 16px;"></span>
                                                        <?php echo esc_html(ucfirst($payment->status)); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong><?php echo esc_html(date('M j, Y', strtotime($payment->created_at))); ?></strong>
                                                    <br><small style="color: #6c757d;">
                                                        <?php echo esc_html(date('H:i:s', strtotime($payment->created_at))); ?>
                                                    </small>
                                                    <?php if (!empty($payment->updated_at) && $payment->updated_at !== $payment->created_at): ?>
                                                        <br><small style="color: #6c757d;">
                                                            <?php _e('Updated:', 'login-register-woo'); ?> <?php echo esc_html(date('M j, H:i', strtotime($payment->updated_at))); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                                        <?php if ($payment->status === 'pending'): ?>
                                                            <span style="color: #ffc107; font-size: 12px; display: flex; align-items: center; gap: 3px;">
                                                                <span class="dashicons dashicons-warning" style="font-size: 14px;"></span>
                                                                <?php _e('Needs Review', 'login-register-woo'); ?>
                                                            </span>
                                                        <?php elseif ($payment->status === 'completed'): ?>
                                                            <?php 
                                                            $user_exists = email_exists($user_data['email']);
                                                            if ($user_exists): ?>
                                                            <a href="<?php echo admin_url('admin.php?page=lrw-user-profile&user_id=' . $user_exists); ?>"
                                                                   class="lrw-btn lrw-btn-secondary"
                                                                   style="font-size: 11px; padding: 4px 6px; min-width: auto;"
                                                                   title="<?php esc_attr_e('View User Profile', 'login-register-woo'); ?>">
                                                                    <span class="dashicons dashicons-visibility" style="font-size: 12px;"></span>
                                                                </a>
                                                            <?php else: ?>
                                                                <span style="color: #dc3545; font-size: 12px; display: flex; align-items: center; gap: 3px;">
                                                                    <span class="dashicons dashicons-warning" style="font-size: 14px;"></span>
                                                                    <?php _e('User Missing', 'login-register-woo'); ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                        
                                                        <!-- Delete Button -->
                                                        <form method="post" action="" style="display: inline-block;" 
                                                              onsubmit="return confirm('<?php esc_attr_e('Are you sure you want to delete this payment record? This action cannot be undone.', 'login-register-woo'); ?>');">
                                                            <?php wp_nonce_field('lrw_delete_payment_action', 'lrw_delete_payment_nonce'); ?>
                                                            <input type="hidden" name="payment_id" value="<?php echo esc_attr($payment->id); ?>">
                                                            <button type="submit" name="lrw_delete_payment" 
                                                                    style="font-size: 12px; padding: 4px 6px; background: #ffffff; border: 1px solid #d1d5db; color: #6b7280; border-radius: 6px; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 4px; font-weight: 500; min-width: auto;"
                                                                    onmouseover="this.style.background='#ef4444'; this.style.color='#ffffff'; this.style.borderColor='#ef4444';"
                                                                    onmouseout="this.style.background='#ffffff'; this.style.color='#6b7280'; this.style.borderColor='#d1d5db';"
                                                                    title="<?php esc_attr_e('Delete Payment Record', 'login-register-woo'); ?>">
                                                                <span class="dashicons dashicons-trash" style="font-size: 12px;"></span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                
                                <!-- Bottom Pagination -->
                                <?php if ($total_pages > 1): ?>
                                    <div style="margin-top: 20px; text-align: center;">
                                        <div class="lrw-button-group" style="justify-content: center;">
                                            <?php if ($page > 1): ?>
                                                <?php $first_params = array_merge($url_params, array('paged' => 1)); ?>
                                                <a href="<?php echo admin_url('admin.php?' . http_build_query($first_params)); ?>" class="lrw-btn lrw-btn-secondary">
                                                    <?php _e('First', 'login-register-woo'); ?>
                                                </a>
                                                <?php $prev_params = array_merge($url_params, array('paged' => $page - 1)); ?>
                                                <a href="<?php echo admin_url('admin.php?' . http_build_query($prev_params)); ?>" class="lrw-btn lrw-btn-secondary">
                                                    <span class="dashicons dashicons-arrow-left-alt2"></span>
                                                    <?php _e('Previous', 'login-register-woo'); ?>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php 
                                            $start_page = max(1, $page - 2);
                                            $end_page = min($total_pages, $page + 2);
                                            
                                            for ($i = $start_page; $i <= $end_page; $i++): ?>
                                                <?php if ($i == $page): ?>
                                                    <span class="lrw-btn lrw-btn-primary" style="pointer-events: none;">
                                                        <?php echo $i; ?>
                                                    </span>
                                                <?php else: ?>
                                                    <?php $page_params = array_merge($url_params, array('paged' => $i)); ?>
                                                    <a href="<?php echo admin_url('admin.php?' . http_build_query($page_params)); ?>" class="lrw-btn lrw-btn-secondary">
                                                        <?php echo $i; ?>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                            
                                            <?php if ($page < $total_pages): ?>
                                                <?php $next_params = array_merge($url_params, array('paged' => $page + 1)); ?>
                                                <a href="<?php echo admin_url('admin.php?' . http_build_query($next_params)); ?>" class="lrw-btn lrw-btn-secondary">
                                                    <?php _e('Next', 'login-register-woo'); ?>
                                                    <span class="dashicons dashicons-arrow-right-alt2"></span>
                                                </a>
                                                <?php $last_params = array_merge($url_params, array('paged' => $total_pages)); ?>
                                                <a href="<?php echo admin_url('admin.php?' . http_build_query($last_params)); ?>" class="lrw-btn lrw-btn-secondary">
                                                    <?php _e('Last', 'login-register-woo'); ?>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                            <?php else: ?>
                                <div class="lrw-alert info">
                                    <span class="dashicons dashicons-info" style="margin-right: 8px;"></span>
                                    <?php _e('No payment logs found. Once users start registering with payments, their transactions will appear here.', 'login-register-woo'); ?>
                                </div>
                                
                                <div style="margin-top: 15px; text-align: center;">
                                    <a href="<?php echo admin_url('admin.php?page=lrw-payment-settings'); ?>" class="lrw-btn lrw-btn-primary">
                                        <span class="dashicons dashicons-admin-settings"></span>
                                        <?php _e('Configure Payment Settings', 'login-register-woo'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Payment System Not Configured -->
                    <div class="lrw-card">
                        <div class="lrw-card-header">
                            <span class="dashicons dashicons-warning"></span>
                            <h2><?php _e('Payment Logs', 'login-register-woo'); ?></h2>
                        </div>
                        <div class="lrw-card-body">
                            <div class="lrw-alert warning">
                                <strong><?php _e('Payment System Not Configured', 'login-register-woo'); ?></strong>
                                <p><?php _e('The payment database tables are not created yet. Configure your payment settings to start tracking registration payments.', 'login-register-woo'); ?></p>
                            </div>
                            
                            <div style="margin-top: 15px; text-align: center;">
                                <a href="<?php echo admin_url('admin.php?page=lrw-payment-settings'); ?>" class="lrw-btn lrw-btn-primary">
                                    <span class="dashicons dashicons-admin-settings"></span>
                                    <?php _e('Setup Payment System', 'login-register-woo'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    
    /**
     * User Profile page content
     */
    public static function user_profile_page() {
        // Get user ID from URL parameter
        $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
        
        if (!$user_id) {
            ?>
            <div class="lrw-admin-wrap">
                <div class="lrw-admin-content">
                    <div class="lrw-card">
                        <div class="lrw-card-body">
                            <div class="lrw-alert error">
                                <span class="dashicons dashicons-warning"></span>
                                <?php _e('User ID not provided.', 'login-register-woo'); ?>
                            </div>
                            <a href="<?php echo admin_url('admin.php?page=lrw-payment-logs'); ?>" class="lrw-btn lrw-btn-primary">
                                <span class="dashicons dashicons-arrow-left-alt"></span>
                                <?php _e('Back to Payment Logs', 'login-register-woo'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            return;
        }
        
        $user = get_userdata($user_id);
        if (!$user) {
            ?>
            <div class="lrw-admin-wrap">
                <div class="lrw-admin-content">
                    <div class="lrw-card">
                        <div class="lrw-card-body">
                            <div class="lrw-alert error">
                                <span class="dashicons dashicons-warning"></span>
                                <?php _e('User not found.', 'login-register-woo'); ?>
                            </div>
                            <a href="<?php echo admin_url('admin.php?page=lrw-payment-logs'); ?>" class="lrw-btn lrw-btn-primary">
                                <span class="dashicons dashicons-arrow-left-alt"></span>
                                <?php _e('Back to Payment Logs', 'login-register-woo'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            return;
        }
        
        // Get user payment history
        global $wpdb;
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        $user_payments = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_name} WHERE user_data LIKE %s ORDER BY created_at DESC",
            '%' . $wpdb->esc_like('"' . $user->user_email . '"') . '%'
        ));
        
        ?>
        <div class="lrw-admin-wrap">
            <div class="lrw-admin-content">
                <!-- Back Button -->
                <div style="margin-bottom: 32px;">
                    <a href="<?php echo wp_get_referer() ?: admin_url('admin.php?page=lrw-payment-logs'); ?>" class="lrw-btn lrw-btn-secondary">
                        <span class="dashicons dashicons-arrow-left-alt"></span>
                        <?php _e('Back to Payment Logs', 'login-register-woo'); ?>
                    </a>
                </div>
                
                <!-- User Profile Header -->
                <div class="lrw-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 24px;">
                    <div class="lrw-card-body" style="padding: 40px;">
                        <div style="display: flex; align-items: center; gap: 24px;">
                            <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                                <span class="dashicons dashicons-admin-users"></span>
                            </div>
                            <div>
                                <h1 style="margin: 0 0 8px 0; font-size: 32px; font-weight: 700;"><?php echo esc_html($user->display_name); ?></h1>
                                <p style="margin: 0; font-size: 16px; opacity: 0.9;"><?php echo esc_html($user->user_email); ?></p>
                                <div style="margin-top: 8px;">
                                    <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; font-size: 14px;">
                                        <span class="dashicons <?php echo $user->user_status == 0 ? 'dashicons-yes-alt' : 'dashicons-no-alt'; ?>"></span>
                                        <?php echo $user->user_status == 0 ? __('Active', 'login-register-woo') : __('Inactive', 'login-register-woo'); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- User Information Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px; margin-bottom: 24px;">
                    <!-- Basic Information -->
                    <div class="lrw-card">
                        <div class="lrw-card-header">
                            <span class="dashicons dashicons-id" style="color: #3b82f6;"></span>
                            <h2><?php _e('Basic Information', 'login-register-woo'); ?></h2>
                        </div>
                        <div class="lrw-card-body">
                            <div style="display: grid; gap: 16px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div>
                                        <strong style="color: #374151; display: block; margin-bottom: 4px;"><?php _e('Number', 'login-register-woo'); ?></strong>
                                        <span style="color: #6b7280; font-size: 14px;"><?php echo esc_html($user->user_login); ?></span>
                                    </div>
                                    <span class="dashicons dashicons-admin-users" style="color: #9ca3af; font-size: 20px;"></span>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div>
                                        <strong style="color: #374151; display: block; margin-bottom: 4px;"><?php _e('Full Name', 'login-register-woo'); ?></strong>
                                        <span style="color: #6b7280; font-size: 14px;"><?php echo esc_html(($user->first_name ?: '') . ' ' . ($user->last_name ?: '')); ?></span>
                                    </div>
                                    <span class="dashicons dashicons-admin-users" style="color: #9ca3af; font-size: 20px;"></span>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div>
                                        <strong style="color: #374151; display: block; margin-bottom: 4px;"><?php _e('Email', 'login-register-woo'); ?></strong>
                                        <span style="color: #6b7280; font-size: 14px;"><?php echo esc_html($user->user_email); ?></span>
                                    </div>
                                    <span class="dashicons dashicons-email" style="color: #9ca3af; font-size: 20px;"></span>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div>
                                        <strong style="color: #374151; display: block; margin-bottom: 4px;"><?php _e('Registration Date', 'login-register-woo'); ?></strong>
                                        <span style="color: #6b7280; font-size: 14px;"><?php echo esc_html(date('M j, Y \a\t g:i A', strtotime($user->user_registered))); ?></span>
                                    </div>
                                    <span class="dashicons dashicons-calendar" style="color: #9ca3af; font-size: 20px;"></span>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8fafc; border-radius: 8px;">
                                    <div>
                                        <strong style="color: #374151; display: block; margin-bottom: 4px;"><?php _e('Last Login', 'login-register-woo'); ?></strong>
                                        <span style="color: #6b7280; font-size: 14px;"><?php echo esc_html(get_user_meta($user->ID, 'last_login', true) ? date('M j, Y \a\t g:i A', strtotime(get_user_meta($user->ID, 'last_login', true))) : 'Never'); ?></span>
                                    </div>
                                    <span class="dashicons dashicons-clock" style="color: #9ca3af; font-size: 20px;"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Status & Actions -->
                    <div class="lrw-card">
                        <div class="lrw-card-header">
                            <span class="dashicons dashicons-admin-generic" style="color: #10b981;"></span>
                            <h2><?php _e('Account Status & Actions', 'login-register-woo'); ?></h2>
                        </div>
                        <div class="lrw-card-body">
                            <!-- Status Indicators -->
                            <div style="display: grid; gap: 16px; margin-bottom: 24px;">
                                <div style="display: flex; align-items: center; gap: 12px; padding: 16px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px;">
                                    <span class="dashicons <?php echo $user->user_status == 0 ? 'dashicons-yes-alt' : 'dashicons-no-alt'; ?>" 
                                          style="color: <?php echo $user->user_status == 0 ? '#10b981' : '#ef4444'; ?>; font-size: 24px;"></span>
                                    <div>
                                        <strong style="color: #166534;"><?php echo $user->user_status == 0 ? __('Active Account', 'login-register-woo') : __('Inactive Account', 'login-register-woo'); ?></strong>
                                        <p style="margin: 4px 0 0 0; color: #166534; font-size: 14px;"><?php echo $user->user_status == 0 ? __('User can login and access the site', 'login-register-woo') : __('User cannot login', 'login-register-woo'); ?></p>
                                    </div>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 12px; padding: 16px; background: #fefce8; border: 1px solid #fde047; border-radius: 8px;">
                                    <span class="dashicons dashicons-admin-users" style="color: #ca8a04; font-size: 24px;"></span>
                                    <div>
                                        <strong style="color: #92400e;"><?php echo implode(', ', $user->roles); ?></strong>
                                        <p style="margin: 4px 0 0 0; color: #92400e; font-size: 14px;"><?php _e('User role and permissions', 'login-register-woo'); ?></p>
                                    </div>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 12px; padding: 16px; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px;">
                                    <span class="dashicons dashicons-email" style="color: #0369a1; font-size: 24px;"></span>
                                    <div>
                                        <strong style="color: #0c4a6e;"><?php echo get_user_meta($user->ID, 'lrw_email_verified', true) ? __('Email Verified', 'login-register-woo') : __('Email Not Verified', 'login-register-woo'); ?></strong>
                                        <p style="margin: 4px 0 0 0; color: #0c4a6e; font-size: 14px;"><?php echo get_user_meta($user->ID, 'lrw_email_verified', true) ? __('User has verified their email address', 'login-register-woo') : __('Email verification pending', 'login-register-woo'); ?></p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div>
                                <h3 style="margin: 0 0 16px 0; color: #1f2937; font-size: 18px;"><?php _e('Quick Actions', 'login-register-woo'); ?></h3>
                                <div class="lrw-button-group" style="flex-direction: column; gap: 12px; align-items: stretch;">
                                    <a href="<?php echo admin_url('users.php?s=' . urlencode($user->user_email)); ?>" class="lrw-btn lrw-btn-primary">
                                        <span class="dashicons dashicons-search"></span>
                                        <?php _e('Find in Users List', 'login-register-woo'); ?>
                                    </a>

                                    <a href="<?php echo admin_url('admin.php?page=lrw-payment-logs&search=' . urlencode($user->user_email)); ?>" class="lrw-btn lrw-btn-secondary">
                                        <span class="dashicons dashicons-money-alt"></span>
                                        <?php _e('View Payment History', 'login-register-woo'); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Payment History -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-money-alt" style="color: #f59e0b;"></span>
                        <h2><?php _e('Payment History', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <?php if (!empty($user_payments)): ?>
                            <div style="overflow-x: auto; border-radius: 8px; border: 1px solid #e5e7eb;">
                                <table class="lrw-payments-table" style="border: none; margin: 0;">
                                    <thead style="background: #f8fafc;">
                                        <tr>
                                            <th style="padding: 16px 20px; border-bottom: 1px solid #e5e7eb; font-weight: 600; color: #374151;"><?php _e('Transaction ID', 'login-register-woo'); ?></th>
                                            <th style="padding: 16px 20px; border-bottom: 1px solid #e5e7eb; font-weight: 600; color: #374151;"><?php _e('Amount', 'login-register-woo'); ?></th>
                                            <th style="padding: 16px 20px; border-bottom: 1px solid #e5e7eb; font-weight: 600; color: #374151;"><?php _e('Status', 'login-register-woo'); ?></th>
                                            <th style="padding: 16px 20px; border-bottom: 1px solid #e5e7eb; font-weight: 600; color: #374151;"><?php _e('Date & Time', 'login-register-woo'); ?></th>
                                            <th style="padding: 16px 20px; border-bottom: 1px solid #e5e7eb; font-weight: 600; color: #374151;"><?php _e('Method', 'login-register-woo'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($user_payments as $payment): ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td style="padding: 16px 20px;">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <span class="dashicons dashicons-money-alt" style="color: #6b7280;"></span>
                                                        <code style="font-size: 13px; background: #f3f4f6; padding: 4px 8px; border-radius: 4px; color: #374151;"><?php echo esc_html($payment->transaction_id ?: 'N/A'); ?></code>
                                                    </div>
                                                </td>
                                                <td style="padding: 16px 20px;">
                                                    <strong style="font-size: 16px; color: #059669;"><?php echo esc_html($payment->amount . ' BDT'); ?></strong>
                                                </td>
                                                <td style="padding: 16px 20px;">
                                                    <?php 
                                                    $status_classes = [
                                                        'completed' => 'success',
                                                        'pending' => 'warning', 
                                                        'failed' => 'error',
                                                        'cancelled' => 'error'
                                                    ];
                                                    $status_class = $status_classes[$payment->status] ?? 'error';
                                                    $status_icons = [
                                                        'completed' => 'yes-alt',
                                                        'pending' => 'clock', 
                                                        'failed' => 'dismiss',
                                                        'cancelled' => 'no-alt'
                                                    ];
                                                    $status_icon = $status_icons[$payment->status] ?? 'minus';
                                                    $status_colors = [
                                                        'completed' => '#10b981',
                                                        'pending' => '#f59e0b', 
                                                        'failed' => '#ef4444',
                                                        'cancelled' => '#ef4444'
                                                    ];
                                                    $status_color = $status_colors[$payment->status] ?? '#ef4444';
                                                    ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(<?php echo $status_color === '#10b981' ? '16, 185, 129' : ($status_color === '#f59e0b' ? '245, 158, 11' : '239, 68, 68'); ?>, 0.1); color: <?php echo $status_color; ?>; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 500;">
                                                        <span class="dashicons dashicons-<?php echo $status_icon; ?>" style="font-size: 14px;"></span>
                                                        <?php echo esc_html(ucfirst($payment->status)); ?>
                                                    </span>
                                                </td>
                                                <td style="padding: 16px 20px;">
                                                    <div>
                                                        <div style="font-weight: 500; color: #374151; margin-bottom: 2px;"><?php echo esc_html(date('M j, Y', strtotime($payment->created_at))); ?></div>
                                                        <div style="color: #6b7280; font-size: 13px;"><?php echo esc_html(date('g:i A', strtotime($payment->created_at))); ?></div>
                                                    </div>
                                                </td>
                                                <td style="padding: 16px 20px;">
                                                    <span style="display: inline-flex; align-items: center; gap: 6px; background: #f3f4f6; color: #374151; padding: 6px 12px; border-radius: 20px; font-size: 13px;">
                                                        <span class="dashicons dashicons-bank" style="font-size: 14px;"></span>
                                                        <?php echo esc_html(get_user_meta($user->ID, 'lrw_registration_method', true) ?: 'Registration Fee'); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div style="margin-top: 20px; padding: 16px; background: #f8fafc; border-radius: 8px; border: 1px solid #e5e7eb;">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <span class="dashicons dashicons-chart-bar" style="color: #6b7280; font-size: 20px;"></span>
                                        <div>
                                            <strong style="color: #374151;"><?php printf(_n('%d Payment Record', '%d Payment Records', count($user_payments), 'login-register-woo'), count($user_payments)); ?></strong>
                                            <p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">Total payments made by this user</p>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 18px; font-weight: 700; color: #059669; margin-bottom: 2px;">
                                            <?php 
                                            $total_amount = array_sum(array_column($user_payments, 'amount'));
                                            echo esc_html($total_amount . ' BDT');
                                            ?>
                                        </div>
                                        <div style="color: #6b7280; font-size: 13px;">Total Amount Paid</div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 60px 20px;">
                                <div style="font-size: 48px; color: #d1d5db; margin-bottom: 16px;">
                                    <span class="dashicons dashicons-money-alt"></span>
                                </div>
                                <h3 style="margin: 0 0 8px 0; color: #6b7280;"><?php _e('No Payment History', 'login-register-woo'); ?></h3>
                                <p style="margin: 0; color: #9ca3af;"><?php _e('This user has not made any payments yet.', 'login-register-woo'); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Additional User Meta -->
                <?php 
                $user_meta = array_filter(get_user_meta($user->ID), function($key) {
                    return strpos($key, 'lrw_') === 0;
                }, ARRAY_FILTER_USE_KEY);
                
                if (!empty($user_meta)): ?>
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-admin-generic" style="color: #8b5cf6;"></span>
                        <h2><?php _e('Registration Details', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <div style="display: grid; gap: 16px;">
                            <?php foreach ($user_meta as $key => $value): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #f8fafc; border-radius: 8px; border: 1px solid #e5e7eb;">
                                    <div>
                                        <strong style="color: #374151; display: block; margin-bottom: 4px;"><?php echo esc_html(str_replace('lrw_', '', $key)); ?></strong>
                                        <span style="color: #6b7280; font-size: 14px;"><?php echo is_array($value) ? esc_html(implode(', ', $value)) : esc_html($value[0] ?? $value); ?></span>
                                    </div>
                                    <span class="dashicons dashicons-info" style="color: #9ca3af; font-size: 20px;"></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    
    /**
     * Debug Tools page content
     */
    public static function debug_tools_page() {
        ?>
        <div class="lrw-admin-wrap">
            <div class="lrw-admin-content">
                <!-- Debug Tools Card -->
                <?php if (!empty(get_option('lrw_rupantorpay_api_key'))): ?>
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-admin-tools"></span>
                        <h2><?php _e('Payment Debug Tools', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <div class="lrw-alert info">
                            <strong><?php _e('If payments are successful but users are not created:', 'login-register-woo'); ?></strong>
                            <ol style="margin: 10px 0; padding-left: 20px;">
                                <li><?php _e('First, click "Check Pending Payments" to process any stuck payments', 'login-register-woo'); ?></li>
                                <li><?php _e('Then test the API connection to ensure it\'s working', 'login-register-woo'); ?></li>
                                <li><?php _e('Check your WordPress error logs for webhook details', 'login-register-woo'); ?></li>
                            </ol>
                        </div>
                        
                        <div class="lrw-button-group">
                            <form method="post" action="">
                                <?php wp_nonce_field('lrw_check_pending_action', 'lrw_check_pending_nonce'); ?>
                                <button type="submit" name="lrw_check_pending_payments" class="lrw-btn lrw-btn-primary">
                                    <span class="dashicons dashicons-update"></span>
                                    <?php _e('Check Pending Payments', 'login-register-woo'); ?>
                                </button>
                            </form>
                            
                            <form method="post" action="">
                                <?php wp_nonce_field('lrw_test_api_action', 'lrw_test_api_nonce'); ?>
                                <button type="submit" name="lrw_test_api" class="lrw-btn lrw-btn-secondary">
                                    <span class="dashicons dashicons-admin-plugins"></span>
                                    <?php _e('Test API Connection', 'login-register-woo'); ?>
                                </button>
                            </form>
                            
                            <form method="post" action="">
                                <?php wp_nonce_field('lrw_test_webhook_action', 'lrw_test_webhook_nonce'); ?>
                                <button type="submit" name="lrw_test_webhook" class="lrw-btn lrw-btn-secondary">
                                    <span class="dashicons dashicons-admin-links"></span>
                                    <?php _e('Test Webhook URL', 'login-register-woo'); ?>
                                </button>
                            </form>
                            
                            <form method="post" action="">
                                <?php wp_nonce_field('lrw_create_tables_action', 'lrw_create_tables_nonce'); ?>
                                <button type="submit" name="lrw_create_tables" class="lrw-btn lrw-btn-secondary">
                                    <span class="dashicons dashicons-database-repair"></span>
                                    <?php _e('Fix Database Tables', 'login-register-woo'); ?>
                                </button>
                            </form>
                        </div>
                        
                        <div class="lrw-alert info" style="margin-top: 20px;">
                            <strong><?php _e('Quick Diagnostics:', 'login-register-woo'); ?></strong>
                            <ul style="margin: 10px 0; padding-left: 20px; font-size: 14px;">
                                <li><strong>API Key:</strong> <?php echo !empty(get_option('lrw_rupantorpay_api_key')) ? ' ✅ Configured (' . strlen(get_option('lrw_rupantorpay_api_key')) . ' chars)' : ' ❌ Not Set'; ?></li>
                                <li><strong>Payment Site:</strong> <?php echo esc_html(get_option('lrw_rupantorpay_payment_site', 'https://payment.rupantorpay.com/')); ?></li>
                                <li><strong>Registration Fee:</strong> <?php 
                                $fee_enabled = get_option('lrw_registration_fee_enabled', 'no') === 'yes';
                                $fee_amount = get_option('lrw_registration_fee_amount', 0);
                                ?>
                                <?php if ($fee_enabled && $fee_amount > 0): ?>
                                    <?php printf(__(' ✅ Enabled (%s %s)', 'login-register-woo'), $fee_amount, get_option('lrw_registration_currency', 'BDT')); ?>
                                <?php else: ?>
                                    <?php _e(' ⚠️ Disabled', 'login-register-woo'); ?>
                                <?php endif; ?>
                                </li>
                                <li><strong>Error Logs:</strong> Check <code>/wp-content/debug.log</code> for "LRW Payment" entries</li>
                            </ul>
                        </div>
                        
                        <small style="color: #6c757d; display: block; margin-top: 15px;">
                            <?php _e('💡 Tip: If you see database errors, click "Fix Database Tables" first, then try other buttons.', 'login-register-woo'); ?>
                        </small>
                    </div>
                </div>
                <?php else: ?>
                <!-- API Key Not Configured -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-warning"></span>
                        <h2><?php _e('Debug Tools', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <div class="lrw-alert warning">
                            <strong><?php _e('API Key Required', 'login-register-woo'); ?></strong>
                            <p><?php _e('Debug tools require a Rupantorpay API key to be configured. Please set up your payment settings first.', 'login-register-woo'); ?></p>
                        </div>
                        
                        <div style="margin-top: 15px; text-align: center;">
                            <a href="<?php echo admin_url('admin.php?page=lrw-payment-settings'); ?>" class="lrw-btn lrw-btn-primary">
                                <span class="dashicons dashicons-admin-settings"></span>
                                <?php _e('Configure Payment Settings', 'login-register-woo'); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Manual User Creation Tools -->
                <?php if (LRW_Payment_Database::tables_exist()): ?>
                    <?php 
                    $stats = LRW_Payment_Database::get_payment_stats();
                    if ($stats['pending'] > 0): ?>
                    <div class="lrw-card">
                        <div class="lrw-card-header">
                            <span class="dashicons dashicons-admin-users"></span>
                            <h2><?php _e('Manual User Creation', 'login-register-woo'); ?></h2>
                        </div>
                        <div class="lrw-card-body">
                            <div class="lrw-alert warning">
                                <strong><?php _e('⚠️ Pending Payments Detected:', 'login-register-woo'); ?></strong>
                                <?php printf(__('You have %d pending payments. These may be completed payments where users were not created due to webhook issues.', 'login-register-woo'), $stats['pending']); ?>
                            </div>
                            
                            <p><?php _e('If you\'re confident that these pending payments were actually completed, you can manually create user accounts for them:', 'login-register-woo'); ?></p>
                            
                            <form method="post" action="">
                                <?php wp_nonce_field('lrw_create_users_action', 'lrw_create_users_nonce'); ?>
                                <div class="lrw-button-group">
                                    <button type="submit" name="lrw_create_users_manually" class="lrw-btn lrw-btn-warning">
                                        <span class="dashicons dashicons-admin-users"></span>
                                        <?php _e('Create Users for Pending Payments', 'login-register-woo'); ?>
                                    </button>
                                </div>
                            </form>
                            
                            <div class="lrw-alert info" style="margin-top: 15px;">
                                <strong><?php _e('⚠️ Important Warning:', 'login-register-woo'); ?></strong>
                                <p style="margin: 5px 0 0 0;"><?php _e('This will create user accounts for ALL pending payments, assuming they were paid. Please verify payments in your Rupantorpay dashboard before proceeding.', 'login-register-woo'); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
                
                <!-- System Information -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-info"></span>
                        <h2><?php _e('System Information', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <div class="lrw-status-grid">
                            <div class="lrw-status-item <?php echo LRW_Payment_Database::tables_exist() ? 'success' : 'error'; ?>">
                                <h4><?php _e('Payment Tables', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo LRW_Payment_Database::tables_exist() ? 'success' : 'error'; ?>">
                                    <?php if (LRW_Payment_Database::tables_exist()): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Created', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Missing', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!LRW_Payment_Database::tables_exist()): ?>
                                    <small style="display: block; margin-top: 8px; color: #6c757d;">
                                        <?php _e('Save payment settings to create tables automatically.', 'login-register-woo'); ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                            
                            <div class="lrw-status-item <?php echo !empty(get_option('lrw_rupantorpay_api_key')) ? 'success' : 'error'; ?>">
                                <h4><?php _e('API Key Status', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo !empty(get_option('lrw_rupantorpay_api_key')) ? 'success' : 'error'; ?>">
                                    <?php if (!empty(get_option('lrw_rupantorpay_api_key'))): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Configured', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Not Set', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="lrw-status-item <?php 
                            $fee_enabled = get_option('lrw_registration_fee_enabled', 'no') === 'yes';
                            $fee_amount = get_option('lrw_registration_fee_amount', 0);
                            echo ($fee_enabled && $fee_amount > 0) ? 'success' : 'warning'; 
                            ?>">
                                <h4><?php _e('Registration Fee', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo ($fee_enabled && $fee_amount > 0) ? 'success' : 'warning'; ?>">
                                    <?php if ($fee_enabled && $fee_amount > 0): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php printf(__('Enabled (%s %s)', 'login-register-woo'), $fee_amount, get_option('lrw_registration_currency', 'BDT')); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-warning"></span>
                                        <span><?php _e('Disabled', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="lrw-alert info" style="margin-top: 20px;">
                            <strong><?php _e('Webhook URL Format:', 'login-register-woo'); ?></strong><br>
                            <code><?php echo esc_html(site_url('/?wc-api=lrw_payment_webhook&session_id=SESSION_ID')); ?></code>
                            <p style="margin: 10px 0 0 0; font-size: 12px;">
                                <?php _e('This URL format will be used for payment confirmations (matches original Rupantorpay format).', 'login-register-woo'); ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Troubleshooting Guide -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-sos"></span>
                        <h2><?php _e('Troubleshooting Guide', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <h4 style="margin-top: 0; color: #2c3e50;"><?php _e('Common Issues & Solutions', 'login-register-woo'); ?></h4>
                        
                        <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; margin-bottom: 15px;">
                            <p><strong>"Invalid API Response":</strong></p>
                            <ul style="margin: 5px 0; padding-left: 20px;">
                                <li><?php _e('Check your Rupantorpay API key in the Payment Settings', 'login-register-woo'); ?></li>
                                <li><?php _e('Ensure your Rupantorpay account is active and has sufficient balance', 'login-register-woo'); ?></li>
                                <li><?php _e('Verify your server can make outbound HTTP requests', 'login-register-woo'); ?></li>
                                <li><?php _e('Check WordPress error logs for detailed API responses', 'login-register-woo'); ?></li>
                            </ul>
                        </div>
                        
                        <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; margin-bottom: 15px;">
                            <p><strong>"Payment successful but no user created":</strong></p>
                            <ul style="margin: 5px 0; padding-left: 20px;">
                                <li><?php _e('Use "Check Pending Payments" button above to process stuck payments', 'login-register-woo'); ?></li>
                                <li><?php _e('Test webhook URL accessibility using the debug tools', 'login-register-woo'); ?></li>
                                <li><?php _e('Check if your hosting provider blocks external webhook calls', 'login-register-woo'); ?></li>
                                <li><?php _e('Verify webhook URL format matches Rupantorpay requirements', 'login-register-woo'); ?></li>
                            </ul>
                        </div>
                        
                        <div style="background: #f9f9f9; padding: 15px; border-radius: 4px;">
                            <p><strong>"Database errors":</strong></p>
                            <ul style="margin: 5px 0; padding-left: 20px;">
                                <li><?php _e('Click "Fix Database Tables" button to recreate payment tables', 'login-register-woo'); ?></li>
                                <li><?php _e('Check if your WordPress user has database CREATE privileges', 'login-register-woo'); ?></li>
                                <li><?php _e('Contact your hosting provider for database permissions', 'login-register-woo'); ?></li>
                                <li><?php _e('Check WordPress error logs for detailed error messages', 'login-register-woo'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Shortcodes & Help page content
     */
    public static function shortcodes_help_page() {
        ?>
        <div class="lrw-admin-wrap">
            <div class="lrw-admin-content">
                <!-- Shortcodes Card -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-shortcode"></span>
                        <h2><?php _e('Shortcodes', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <p><?php _e('Use these shortcodes to display forms on any page or post. Simply copy and paste them into your content.', 'login-register-woo'); ?></p>
                        
                        <div class="lrw-status-grid">
                            <div class="lrw-shortcode-box">
                                <h4 style="margin: 0 0 10px 0; color: #2c3e50;"><?php _e('Login Form', 'login-register-woo'); ?></h4>
                                <code>[lrw_login_form]</code>
                                <p style="margin: 10px 0 0 0; font-size: 12px; color: #6c757d;">
                                    <?php _e('Displays a complete login form with styling', 'login-register-woo'); ?>
                                </p>
                            </div>
                            
                            <div class="lrw-shortcode-box">
                                <h4 style="margin: 0 0 10px 0; color: #2c3e50;"><?php _e('Register Form', 'login-register-woo'); ?></h4>
                                <code>[lrw_register_form]</code>
                                <p style="margin: 10px 0 0 0; font-size: 12px; color: #6c757d;">
                                    <?php _e('Displays registration form with payment integration', 'login-register-woo'); ?>
                                </p>
                            </div>
                            
                            <div class="lrw-shortcode-box">
                                <h4 style="margin: 0 0 10px 0; color: #2c3e50;"><?php _e('Forgot Password Form', 'login-register-woo'); ?></h4>
                                <code>[lrw_forgot_password_form]</code>
                                <p style="margin: 10px 0 0 0; font-size: 12px; color: #6c757d;">
                                    <?php _e('Displays password reset form', 'login-register-woo'); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Features Card -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-star-filled"></span>
                        <h2><?php _e('Plugin Features', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <ul class="lrw-feature-list">
                            <li><?php _e('Dedicated login and register pages without theme header/footer', 'login-register-woo'); ?></li>
                            <li><?php _e('Clean, professional styling included', 'login-register-woo'); ?></li>
                            <li><?php _e('Cross-form navigation (login ↔ register)', 'login-register-woo'); ?></li>
                            <li><?php _e('Secure form processing with nonce validation', 'login-register-woo'); ?></li>
                            <li><?php _e('Mobile-responsive design', 'login-register-woo'); ?></li>
                            <li><?php _e('Registration fee collection via Rupantorpay', 'login-register-woo'); ?></li>
                            <li><?php _e('Bangladeshi payment methods support (bKash, Nagad, Rocket, etc.)', 'login-register-woo'); ?></li>
                            <li><?php _e('Automatic user account creation after payment', 'login-register-woo'); ?></li>
                            <li><?php _e('Payment tracking and statistics', 'login-register-woo'); ?></li>
                            <li><?php _e('Debug tools for troubleshooting', 'login-register-woo'); ?></li>
                        </ul>
                    </div>
                </div>
                
                <!-- System Information Card -->
                <div class="lrw-card">
                    <div class="lrw-card-header">
                        <span class="dashicons dashicons-info"></span>
                        <h2><?php _e('System Information', 'login-register-woo'); ?></h2>
                    </div>
                    <div class="lrw-card-body">
                        <div class="lrw-status-grid">
                            <div class="lrw-status-item <?php echo LRW_Payment_Database::tables_exist() ? 'success' : 'error'; ?>">
                                <h4><?php _e('Payment Tables', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo LRW_Payment_Database::tables_exist() ? 'success' : 'error'; ?>">
                                    <?php if (LRW_Payment_Database::tables_exist()): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Created', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Missing', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="lrw-status-item <?php echo !empty(get_option('lrw_rupantorpay_api_key')) ? 'success' : 'error'; ?>">
                                <h4><?php _e('API Key Status', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo !empty(get_option('lrw_rupantorpay_api_key')) ? 'success' : 'error'; ?>">
                                    <?php if (!empty(get_option('lrw_rupantorpay_api_key'))): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php _e('Configured', 'login-register-woo'); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-dismiss"></span>
                                        <span><?php _e('Not Set', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="lrw-status-item <?php 
                            $fee_enabled = get_option('lrw_registration_fee_enabled', 'no') === 'yes';
                            $fee_amount = get_option('lrw_registration_fee_amount', 0);
                            echo ($fee_enabled && $fee_amount > 0) ? 'success' : 'warning'; 
                            ?>">
                                <h4><?php _e('Registration Fee', 'login-register-woo'); ?></h4>
                                <div class="status <?php echo ($fee_enabled && $fee_amount > 0) ? 'success' : 'warning'; ?>">
                                    <?php if ($fee_enabled && $fee_amount > 0): ?>
                                        <span class="dashicons dashicons-yes-alt"></span>
                                        <span><?php printf(__('Enabled (%s %s)', 'login-register-woo'), $fee_amount, get_option('lrw_registration_currency', 'BDT')); ?></span>
                                    <?php else: ?>
                                        <span class="dashicons dashicons-warning"></span>
                                        <span><?php _e('Disabled', 'login-register-woo'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="lrw-alert info" style="margin-top: 20px;">
                            <strong><?php _e('Webhook URL Format:', 'login-register-woo'); ?></strong><br>
                            <code><?php echo esc_html(site_url('/?wc-api=lrw_payment_webhook&session_id=SESSION_ID')); ?></code>
                            <p style="margin: 10px 0 0 0; font-size: 12px;">
                                <?php _e('This URL format will be used for payment confirmations (matches original Rupantorpay format).', 'login-register-woo'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}