<?php
/**
 * Payment Webhook Handler for Registration Payments
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class LRW_Payment_Webhook {
    
    public static function init() {
        // Handle webhook callbacks using WordPress API (like original Rupantorpay)
        add_action('woocommerce_api_lrw_payment_webhook', array(__CLASS__, 'handle_webhook'));
        
        // Also handle via WordPress init for non-WooCommerce compatibility
        add_action('init', array(__CLASS__, 'handle_wc_api_compatibility'));
        
        // Handle payment return URLs
        add_action('init', array(__CLASS__, 'handle_payment_return'));
    }
    
    /**
     * Handle webhook from Rupantorpay (WooCommerce API style)
     */
    public static function handle_webhook() {
        // Check for session_id parameter
        if (empty($_GET['session_id'])) {
            error_log("LRW Webhook: No session_id provided");
            wp_die(__('Invalid request. Session ID missing.', 'login-register-woo'));
        }
        
        $session_id = sanitize_text_field($_GET['session_id']);
        
        // Log webhook received
        error_log("LRW Webhook: Received webhook for session {$session_id}. Data: " . json_encode($_REQUEST));
        
        // Get payment session data
        $payment_handler = new LRW_Payment_Handler();
        $session_data = $payment_handler->get_payment_session($session_id);
        
        if (!$session_data) {
            error_log("LRW Webhook: Invalid session {$session_id}");
            wp_die(__('Invalid payment session.', 'login-register-woo'));
        }
        
        error_log("LRW Webhook: Session data found for {$session_id}. Status: {$session_data->status}");
        
        // Process the webhook exactly like original Rupantorpay
        if (!isset($_REQUEST['transactionId'])) {
            error_log("LRW Webhook: No transaction ID provided");
            wp_die(__('Invalid request. Transaction ID missing.', 'login-register-woo'));
        }
        
        $transaction_id = sanitize_text_field($_REQUEST['transactionId']);
        $status = isset($_REQUEST['status']) ? sanitize_text_field($_REQUEST['status']) : '';
        
        error_log("LRW Webhook: Processing transaction {$transaction_id} with status {$status}");
        
        if ($status === 'completed' || $status === '2') {
            // Verify payment with Rupantorpay API (like original)
            $verification = $payment_handler->verify_payment($transaction_id);
            
            error_log("LRW Webhook: Payment verification result: " . json_encode($verification));
            
            if ($verification['success'] && ($verification['status'] === 'COMPLETED' || $verification['status'] === '2')) {
                // Payment successful - update status (don't create user yet for payment-first flow)
                error_log("LRW Webhook: Payment verified successfully for session {$session_id}");
                
                // Update payment status
                $payment_handler->update_payment_status($session_id, 'completed', $transaction_id);
                
                error_log("LRW Webhook: Payment marked as completed for session {$session_id}");
            } else {
                // Payment verification failed
                error_log("LRW Webhook: Payment verification failed for transaction {$transaction_id}");
                $payment_handler->update_payment_status($session_id, 'failed');
            }
        } elseif ($status === 'pending' || $status === '0') {
            error_log("LRW Webhook: Payment is pending for session {$session_id}");
            // Keep status as pending
        } elseif ($status === 'cancelled' || $status === '3') {
            error_log("LRW Webhook: Payment was cancelled for session {$session_id}");
            $payment_handler->update_payment_status($session_id, 'cancelled');
        } else {
            error_log("LRW Webhook: Unknown payment status {$status} for session {$session_id}");
            $payment_handler->update_payment_status($session_id, 'failed');
        }
        
        // Always return success response (like original)
        status_header(200);
        echo wp_json_encode(['message' => __('Webhook received and processed.', 'login-register-woo')]);
        exit;
    }
    
    /**
     * Handle WooCommerce API compatibility (for sites without WooCommerce)
     */
    public static function handle_wc_api_compatibility() {
        // Check if this is a wc-api request for our webhook
        if (isset($_GET['wc-api']) && $_GET['wc-api'] === 'lrw_payment_webhook') {
            self::handle_webhook();
        }
    }
    
    /**
     * Handle payment return URLs (success/cancel)
     */
    public static function handle_payment_return() {
        if (!isset($_GET['payment']) || !isset($_GET['session_id'])) {
            return;
        }
        
        $payment_status = sanitize_text_field($_GET['payment']);
        $session_id = sanitize_text_field($_GET['session_id']);
        
        // Get payment session data
        $payment_handler = new LRW_Payment_Handler();
        $session_data = $payment_handler->get_payment_session($session_id);
        
        if (!$session_data) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Invalid payment session.', 'login-register-woo')), site_url('/register')));
            exit;
        }
        
        if ($payment_status === 'success') {
            // Check if payment is already completed
            if ($session_data->status === 'completed') {
                // User already created, redirect with success message
                wp_redirect(add_query_arg('lrw_success', urlencode(__('Registration and payment completed successfully!', 'login-register-woo')), site_url('/login')));
                exit;
            } else {
                // Payment success but not yet processed - try to verify and create user
                error_log("LRW Return: Payment success but status is {$session_data->status}. Attempting verification...");
                
                // Try to get transaction ID from URL parameters (some gateways pass it)
                $transaction_id = isset($_GET['transactionId']) ? sanitize_text_field($_GET['transactionId']) : null;
                
                if ($transaction_id) {
                    // Verify payment directly
                    $verification = $payment_handler->verify_payment($transaction_id);
                    
                    if ($verification['success'] && ($verification['status'] === 'COMPLETED' || $verification['status'] === '2')) {
                        // Payment verified - create user account
                        error_log("LRW Return: Payment verified on return. Creating user account...");
                        self::complete_registration($session_data, $transaction_id);
                        
                        // Update payment status
                        $payment_handler->update_payment_status($session_id, 'completed', $transaction_id);
                        
                        wp_redirect(add_query_arg('lrw_success', urlencode(__('Registration and payment completed successfully!', 'login-register-woo')), site_url('/login')));
                        exit;
                    }
                }
                
                // Payment pending verification
                wp_redirect(add_query_arg('lrw_info', urlencode(__('Payment is being processed. You will receive confirmation shortly.', 'login-register-woo')), site_url('/register')));
                exit;
            }
        } elseif ($payment_status === 'cancelled') {
            // Payment cancelled
            $payment_handler->update_payment_status($session_id, 'cancelled');
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Payment was cancelled. Please try again.', 'login-register-woo')), site_url('/register')));
            exit;
        }
    }
    
    /**
     * Complete user registration after successful payment
     */
    private static function complete_registration($session_data, $transaction_id) {
        $user_data = $session_data->user_data;
        
        // Check if user already exists
        if (username_exists($user_data['username']) || email_exists($user_data['email'])) {
            error_log("LRW Registration: User {$user_data['email']} already exists. Skipping creation.");
            return;
        }
        
        // Create user account
        $user_id = wp_create_user($user_data['username'], $user_data['password'], $user_data['email']);
        
        if (is_wp_error($user_id)) {
            error_log("LRW Registration Error: " . $user_id->get_error_message());
            return;
        }
        
        // Update user meta with additional fields
        wp_update_user(array(
            'ID' => $user_id,
            'first_name' => $user_data['first_name'],
            'last_name' => $user_data['last_name'],
            'display_name' => $user_data['first_name'] . ' ' . $user_data['last_name']
        ));
        
        // Add payment transaction ID to user meta
        update_user_meta($user_id, 'lrw_registration_transaction_id', $transaction_id);
        update_user_meta($user_id, 'lrw_registration_amount', $session_data->amount);
        update_user_meta($user_id, 'lrw_registration_date', current_time('mysql'));
        
        // Log the successful registration with payment
        error_log("LRW Registration: User {$user_data['email']} (ID: {$user_id}) registered with payment. Transaction ID: {$transaction_id}");
        
        // Send notification email (optional)
        self::send_registration_confirmation($user_data, $transaction_id, $session_data->amount);
    }
    
    /**
     * Send registration confirmation email
     */
    private static function send_registration_confirmation($user_data, $transaction_id, $amount) {
        $to = $user_data['email'];
        $subject = sprintf(__('[%s] Registration Confirmed - Payment Received', 'login-register-woo'), get_option('blogname'));
        
        $message = sprintf(__('Hello %s,', 'login-register-woo'), $user_data['first_name']) . "\r\n\r\n";
        $message .= __('Your registration has been completed successfully!', 'login-register-woo') . "\r\n\r\n";
        $message .= __('Payment Details:', 'login-register-woo') . "\r\n";
        $message .= sprintf(__('Amount: %s BDT', 'login-register-woo'), $amount) . "\r\n";
        $message .= sprintf(__('Transaction ID: %s', 'login-register-woo'), $transaction_id) . "\r\n\r\n";
        $message .= __('You can now login to your account using your credentials.', 'login-register-woo') . "\r\n\r\n";
        $message .= sprintf(__('Login URL: %s', 'login-register-woo'), site_url('/login')) . "\r\n\r\n";
        $message .= sprintf(__('Thank you for joining %s!', 'login-register-woo'), get_option('blogname')) . "\r\n";
        
        wp_mail($to, $subject, $message);
    }
    
    /**
     * Clean up expired payment sessions (called via cron)
     */
    public static function cleanup_expired_sessions() {
        $payment_handler = new LRW_Payment_Handler();
        $payment_handler->cleanup_expired_sessions();
    }
}
