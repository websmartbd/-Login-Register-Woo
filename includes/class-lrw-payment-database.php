<?php
/**
 * Database handler for registration payments
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class LRW_Payment_Database {
    
    /**
     * Create payment tracking table
     */
    public static function create_tables() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id int(11) NOT NULL AUTO_INCREMENT,
            session_id varchar(255) NOT NULL,
            user_data longtext NOT NULL,
            amount decimal(10,2) NOT NULL,
            payment_data longtext,
            transaction_id varchar(255),
            status enum('pending','completed','failed','cancelled','expired') DEFAULT 'pending',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY session_id (session_id),
            KEY status (status),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Set table creation flag
        update_option('lrw_payment_tables_created', true);
    }
    
    /**
     * Drop payment tables (for uninstall)
     */
    public static function drop_tables() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
        
        delete_option('lrw_payment_tables_created');
    }
    
    /**
     * Check if tables exist
     */
    public static function tables_exist() {
        return get_option('lrw_payment_tables_created', false);
    }
    
    /**
     * Get payment statistics for admin
     */
    public static function get_payment_stats() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $stats = array();
        
        // Total payments
        $stats['total'] = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        
        // Completed payments
        $stats['completed'] = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'completed'");
        
        // Pending payments
        $stats['pending'] = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pending'");
        
        // Failed payments
        $stats['failed'] = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status IN ('failed', 'cancelled')");
        
        // Total revenue
        $stats['revenue'] = $wpdb->get_var("SELECT SUM(amount) FROM $table_name WHERE status = 'completed'");
        
        // Recent payments (last 30 days)
        $stats['recent'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE created_at >= %s",
            date('Y-m-d H:i:s', strtotime('-30 days'))
        ));
        
        return $stats;
    }
    
    /**
     * Get recent payment records for admin
     */
    public static function get_recent_payments($limit = 10) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT %d",
            $limit
        ));
        
        foreach ($results as $result) {
            $result->user_data = json_decode($result->user_data, true);
            $result->payment_data = json_decode($result->payment_data, true);
        }
        
        return $results;
    }
}
