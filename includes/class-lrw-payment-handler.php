<?php
/**
 * Rupantorpay Payment Handler for Registration Fees
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class LRW_Payment_Handler {
    
    private $api_key;
    private $payment_site;
    private $currency_rate;
    
    public function __construct() {
        $this->api_key = get_option('lrw_rupantorpay_api_key', '');
        $this->payment_site = get_option('lrw_rupantorpay_payment_site', 'https://payment.rupantorpay.com/');
        $this->currency_rate = get_option('lrw_rupantorpay_currency_rate', 110);
    }
    
    /**
     * Create payment for registration fee
     */
    public function create_registration_payment($user_data, $amount, $session_id, $custom_success_url = null) {
        // Validate API key first
        if (empty($this->api_key)) {
            return array(
                'success' => false,
                'message' => __('Rupantorpay API key is not configured. Please check admin settings.', 'login-register-woo')
            );
        }
        
        // Convert USD to BDT if needed
        if (get_option('lrw_registration_currency', 'BDT') == 'USD') {
            $amount = $amount * $this->currency_rate;
        }
        
        $success_url = $custom_success_url ?: site_url('/register?payment=success&session_id=' . $session_id);
        
        $payment_data = array(
            "fullname"    => $user_data['first_name'] . ' ' . $user_data['last_name'],
            "email"       => $user_data['email'],
            "amount"      => (float) $amount,
            "webhook_url" => site_url('/?wc-api=lrw_payment_webhook&session_id=' . $session_id),
            "success_url" => $success_url,
            "cancel_url"  => site_url('/register?payment=cancelled&session_id=' . $session_id)
        );
        
        $headers = array(
            'Content-Type' => 'application/json',
            'X-API-KEY'    => $this->api_key,
            'X-CLIENT'     => $_SERVER['HTTP_HOST'],
        );
        
        $url = $this->payment_site . "api/payment/checkout";
        $response = $this->make_api_request($url, $payment_data, $headers);
        
        // Log the full response for debugging
        error_log('LRW Payment: Payment creation result: ' . json_encode($response));
        
        if ($response && isset($response['payment_url'])) {
            // Store payment session data
            $this->store_payment_session($session_id, $user_data, $amount, $response);
            
            return array(
                'success' => true,
                'payment_url' => $response['payment_url'],
                'session_id' => $session_id
            );
        } else {
            $error_message = __('Payment initialization failed', 'login-register-woo');
            
            if (is_array($response)) {
                if (isset($response['message'])) {
                    $error_message = $response['message'];
                } elseif (isset($response['status']) && $response['status'] == 0) {
                    $error_message = isset($response['message']) ? $response['message'] : 'Payment failed';
                }
            } else {
                $error_message = 'Invalid API response format';
            }
            
            return array(
                'success' => false,
                'message' => $error_message
            );
        }
    }
    
    /**
     * Verify payment status
     */
    public function verify_payment($transaction_id) {
        $data = array(
            "transaction_id" => $transaction_id,
        );
        
        $headers = array(
            'Content-Type' => 'application/json',
            'X-API-KEY'    => $this->api_key,
        );
        
        $url = $this->payment_site . "api/payment/verify-payment";
        $response = $this->make_api_request($url, $data, $headers);
        
        if ($response && isset($response['status'])) {
            return array(
                'success' => true,
                'status' => $response['status'],
                'transaction_id' => $response['trx_id'] ?? $response['transaction_id'],
                'amount' => $response['amount'],
                'email' => $response['email']
            );
        }
        
        return array(
            'success' => false,
            'message' => isset($response['message']) ? $response['message'] : __('Payment verification failed', 'login-register-woo')
        );
    }
    
    /**
     * Make API request to Rupantorpay
     */
    private function make_api_request($url, $data, $headers) {
        $args = array(
            'headers' => $headers,
            'body'    => json_encode($data),
            'timeout' => 30,
        );
        
        // Log the request for debugging (hide sensitive data)
        $debug_headers = $headers;
        $debug_headers['X-API-KEY'] = !empty($headers['X-API-KEY']) ? 'SET (' . strlen($headers['X-API-KEY']) . ' chars)' : 'NOT SET';
        
        error_log('LRW Payment Request: ' . json_encode(array(
            'url' => $url,
            'headers' => $debug_headers,
            'data' => $data
        )));
        
        $response = wp_remote_post($url, $args);
        
        if (is_wp_error($response)) {
            $error_message = 'LRW Payment Error: ' . $response->get_error_message();
            error_log($error_message);
            return array(
                'status' => 0,
                'message' => $error_message
            );
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        
        // Log the response for debugging
        error_log('LRW Payment Response: Code=' . $response_code . ', Body=' . $body);
        
        if ($response_code !== 200) {
            return array(
                'status' => 0,
                'message' => 'HTTP Error: ' . $response_code
            );
        }
        
        $decoded = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return array(
                'status' => 0,
                'message' => 'Invalid JSON response: ' . json_last_error_msg()
            );
        }
        
        return $decoded;
    }
    
    /**
     * Store payment session data
     */
    private function store_payment_session($session_id, $user_data, $amount, $payment_response) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $wpdb->insert(
            $table_name,
            array(
                'session_id' => $session_id,
                'user_data' => json_encode($user_data),
                'amount' => $amount,
                'payment_data' => json_encode($payment_response),
                'status' => 'pending',
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%f', '%s', '%s', '%s')
        );
    }
    
    /**
     * Get payment session data
     */
    public function get_payment_session($session_id) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $result = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$table_name} WHERE session_id = %s",
            $session_id
        ));
        
        if ($result) {
            $result->user_data = json_decode($result->user_data, true);
            $result->payment_data = json_decode($result->payment_data, true);
        }
        
        return $result;
    }
    
    /**
     * Update payment status
     */
    public function update_payment_status($session_id, $status, $transaction_id = null) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $update_data = array(
            'status' => $status,
            'updated_at' => current_time('mysql')
        );
        
        if ($transaction_id) {
            $update_data['transaction_id'] = $transaction_id;
        }
        
        $wpdb->update(
            $table_name,
            $update_data,
            array('session_id' => $session_id),
            array('%s', '%s', '%s'),
            array('%s')
        );
    }
    
    /**
     * Generate unique session ID
     */
    public static function generate_session_id() {
        return 'lrw_' . wp_generate_uuid4();
    }
    
    /**
     * Clean up expired payment sessions (older than 24 hours)
     */
    public function cleanup_expired_sessions() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'lrw_registration_payments';
        
        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$table_name} WHERE status = 'pending' AND created_at < %s",
            date('Y-m-d H:i:s', strtotime('-24 hours'))
        ));
    }
}
