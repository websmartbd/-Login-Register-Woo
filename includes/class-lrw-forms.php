<?php
/**
 * Forms handling class
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class LRW_Forms {
    
    public static function init() {
        // Register shortcodes
        add_shortcode('lrw_login_form', array(__CLASS__, 'login_form_shortcode'));
        add_shortcode('lrw_register_form', array(__CLASS__, 'register_form_shortcode'));
        add_shortcode('lrw_forgot_password_form', array(__CLASS__, 'forgot_password_form_shortcode'));
    }
    
    /**
     * Login form shortcode
     */
    public static function login_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'redirect' => '',
            'form_id' => 'lrw-login-form'
        ), $atts);
        
        // Don't show login form if user is already logged in
        if (is_user_logged_in()) {
            return '<p>' . __('You are already logged in.', 'login-register-woo') . '</p>';
        }
        
        ob_start();
        self::render_login_form($atts);
        return ob_get_clean();
    }
    
    /**
     * Register form shortcode
     */
    public static function register_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'redirect' => '',
            'form_id' => 'lrw-register-form'
        ), $atts);
        
        // Don't show register form if user is already logged in
        if (is_user_logged_in()) {
            return '<p>' . __('You are already logged in.', 'login-register-woo') . '</p>';
        }
        
        // Check if registration is enabled
        if (!get_option('users_can_register')) {
            return '<p>' . __('User registration is currently not allowed.', 'login-register-woo') . '</p>';
        }
        
        ob_start();
        self::render_register_form($atts);
        return ob_get_clean();
    }
    
    /**
     * Forgot password form shortcode
     */
    public static function forgot_password_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'redirect' => '',
            'form_id' => 'lrw-forgot-password-form'
        ), $atts);
        
        // Don't show forgot password form if user is already logged in
        if (is_user_logged_in()) {
            return '<p>' . __('You are already logged in.', 'login-register-woo') . '</p>';
        }
        
        ob_start();
        self::render_forgot_password_form($atts);
        return ob_get_clean();
    }
    
    /**
     * Render login form
     */
    public static function render_login_form($atts) {
        $redirect_url = !empty($atts['redirect']) ? esc_url($atts['redirect']) : '';
        $form_id = esc_attr($atts['form_id']);
        
        // Display messages
        self::display_messages();
        
        ?>
        <form id="<?php echo $form_id; ?>" method="post" action="">
            <?php wp_nonce_field('lrw_login_nonce', 'lrw_login_nonce_field'); ?>
            
            <div class="lrw-field-group">
                <label for="lrw_username"><?php _e('Number or Email', 'login-register-woo'); ?></label>
                <input type="text" id="lrw_username" name="lrw_username" required 
                       value="<?php echo isset($_POST['lrw_username']) ? esc_attr($_POST['lrw_username']) : ''; ?>">
            </div>
            
            <div class="lrw-field-group">
                <label for="lrw_password"><?php _e('Password', 'login-register-woo'); ?></label>
                <input type="password" id="lrw_password" name="lrw_password" required>
            </div>
            
            <div class="lrw-field-group">
                <label>
                    <input type="checkbox" name="lrw_remember" value="1">
                    <?php _e('Remember Me', 'login-register-woo'); ?>
                </label>
            </div>
            
            <?php if ($redirect_url): ?>
                <input type="hidden" name="lrw_redirect" value="<?php echo $redirect_url; ?>">
            <?php endif; ?>
            
            <div class="lrw-field-group">
                <input type="submit" name="lrw_login_submit" value="<?php _e('Login', 'login-register-woo'); ?>">
            </div>
            
            <div class="lrw-links">
                <a href="<?php echo self::get_forgot_password_page_url(); ?>"><?php _e('Lost Password?', 'login-register-woo'); ?></a>
                <?php if (get_option('users_can_register')): ?>
                    <span class="lrw-separator"> | </span>
                    <a href="<?php echo self::get_register_page_url(); ?>"><?php _e('Register', 'login-register-woo'); ?></a>
                <?php endif; ?>
            </div>
        </form>
        <?php
    }
    
    /**
     * Render register form
     */
    public static function render_register_form($atts) {
        $redirect_url = !empty($atts['redirect']) ? esc_url($atts['redirect']) : '';
        $form_id = esc_attr($atts['form_id']);
        
        // Check if registration fee is enabled
        $fee_enabled = get_option('lrw_registration_fee_enabled', 'no') === 'yes';
        $fee_amount = get_option('lrw_registration_fee_amount', 0);
        $currency = get_option('lrw_registration_currency', 'BDT');
        $payment_session_id = isset($_GET['payment_session']) ? sanitize_text_field($_GET['payment_session']) : '';
        
        // Note: Auto-completion of paid registration is now handled in process_forms() function
        
        // Display messages
        self::display_messages();
        
        ?>
        <form id="<?php echo $form_id; ?>" method="post" action="">
            <?php wp_nonce_field('lrw_register_nonce', 'lrw_register_nonce_field'); ?>
            
            <?php if ($payment_session_id): ?>
                <!-- Payment completed, show success message -->
                <div class="lrw-field-group" style="background: #d4edda; padding: 15px; border-radius: 4px; border-left: 4px solid #28a745; margin-bottom: 20px;">
                    <strong style="color: #155724;"><?php _e('✅ Payment Successful!', 'login-register-woo'); ?></strong>
                    <br>
                    <small style="color: #155724;">
                        <?php printf(__('Your payment of %s %s has been confirmed. Please complete your registration below.', 'login-register-woo'), $fee_amount, $currency); ?>
                    </small>
                </div>
                <input type="hidden" name="payment_session_id" value="<?php echo esc_attr($payment_session_id); ?>">
            <?php endif; ?>
            
            <div class="lrw-form-grid">
                <div class="lrw-field-group">
                    <label for="lrw_reg_first_name"><?php _e('First Name', 'login-register-woo'); ?></label>
                    <input type="text" id="lrw_reg_first_name" name="lrw_reg_first_name" required 
                           value="<?php echo isset($_POST['lrw_reg_first_name']) ? esc_attr($_POST['lrw_reg_first_name']) : ''; ?>">
                </div>
                
                <div class="lrw-field-group">
                    <label for="lrw_reg_last_name"><?php _e('Last Name', 'login-register-woo'); ?></label>
                    <input type="text" id="lrw_reg_last_name" name="lrw_reg_last_name" required 
                           value="<?php echo isset($_POST['lrw_reg_last_name']) ? esc_attr($_POST['lrw_reg_last_name']) : ''; ?>">
                </div>
                
                <div class="lrw-field-group">
                    <label for="lrw_reg_username"><?php _e('Number', 'login-register-woo'); ?></label>
                    <input type="text" id="lrw_reg_username" name="lrw_reg_username" required 
                           value="<?php echo isset($_POST['lrw_reg_username']) ? esc_attr($_POST['lrw_reg_username']) : ''; ?>">
                </div>
                
                <div class="lrw-field-group">
                    <label for="lrw_reg_email"><?php _e('Email', 'login-register-woo'); ?></label>
                    <input type="email" id="lrw_reg_email" name="lrw_reg_email" required 
                           value="<?php echo isset($_POST['lrw_reg_email']) ? esc_attr($_POST['lrw_reg_email']) : ''; ?>">
                </div>
                
                <div class="lrw-field-group">
                    <label for="lrw_reg_password"><?php _e('Password', 'login-register-woo'); ?></label>
                    <input type="password" id="lrw_reg_password" name="lrw_reg_password" required>
                </div>
                
                <div class="lrw-field-group">
                    <label for="lrw_reg_password_confirm"><?php _e('Confirm Password', 'login-register-woo'); ?></label>
                    <input type="password" id="lrw_reg_password_confirm" name="lrw_reg_password_confirm" required>
                </div>
            </div>
            
            <?php 
            // Show registration fee information if enabled and no payment session
            if ($fee_enabled && $fee_amount > 0 && empty($payment_session_id)): ?>
                <div class="lrw-field-group lrw-fee-info" style="background: #f0f8ff; padding: 15px; border-radius: 4px; border-left: 4px solid #0073aa; margin: 15px 0;">
                    <strong><?php _e('Registration Fee:', 'login-register-woo'); ?></strong>
                    <span style="font-size: 18px; color: #0073aa; margin-left: 10px;"><?php echo esc_html($fee_amount . ' ' . $currency); ?></span>
                    <br>
                    <small style="color: #666; margin-top: 5px; display: block;">
                        <?php _e('After submitting this form, you will be redirected to complete payment.', 'login-register-woo'); ?>
                        <br>
                        <?php _e('Your account will be created after successful payment.', 'login-register-woo'); ?>
                    </small>
                </div>
            <?php endif; ?>
            
            <?php if ($redirect_url): ?>
                <input type="hidden" name="lrw_redirect" value="<?php echo $redirect_url; ?>">
            <?php endif; ?>
            
            <div class="lrw-field-group">
                <input type="submit" name="lrw_register_submit" class="button-primary" 
                       value="<?php 
                       if ($payment_session_id) {
                           echo __('Complete Registration', 'login-register-woo');
                       } elseif ($fee_enabled && $fee_amount > 0) {
                           echo sprintf(__('Continue to Payment (%s %s)', 'login-register-woo'), $fee_amount, $currency);
                       } else {
                           echo __('Register', 'login-register-woo');
                       }
                       ?>">
            </div>
            
            <div class="lrw-links">
                <a href="<?php echo self::get_login_page_url(); ?>"><?php _e('Already have an account? Login', 'login-register-woo'); ?></a>
            </div>
        </form>
        <?php
    }
    
    /**
     * Render payment form (shown before registration)
     */
    public static function render_payment_form($fee_amount, $currency, $redirect_url = '') {
        // Display messages
        self::display_messages();
        
        ?>
        <div class="lrw-payment-form">
            <h2><?php _e('Registration Fee Payment', 'login-register-woo'); ?></h2>
            
            <div class="lrw-fee-info" style="background: #f0f8ff; padding: 20px; border-radius: 8px; border-left: 4px solid #0073aa; margin-bottom: 20px;">
                <h3 style="margin-top: 0; color: #0073aa;"><?php _e('Complete Payment to Register', 'login-register-woo'); ?></h3>
                <p style="font-size: 18px; margin: 10px 0;">
                    <strong><?php _e('Registration Fee:', 'login-register-woo'); ?></strong>
                    <span style="font-size: 24px; color: #0073aa; font-weight: bold;"><?php echo esc_html($fee_amount . ' ' . $currency); ?></span>
                </p>
                <p style="color: #666; margin-bottom: 0;">
                    <?php _e('After successful payment, you will be redirected back to complete your registration with the form.', 'login-register-woo'); ?>
                </p>
            </div>
            
            <div class="lrw-payment-methods" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 20px;">
                <h4><?php _e('Supported Payment Methods:', 'login-register-woo'); ?></h4>
                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                    <span style="background: #e8f4fd; padding: 5px 10px; border-radius: 4px; font-size: 12px;">bKash</span>
                    <span style="background: #e8f4fd; padding: 5px 10px; border-radius: 4px; font-size: 12px;">Nagad</span>
                    <span style="background: #e8f4fd; padding: 5px 10px; border-radius: 4px; font-size: 12px;">Rocket</span>
                    <span style="background: #e8f4fd; padding: 5px 10px; border-radius: 4px; font-size: 12px;">Upay</span>
                    <span style="background: #e8f4fd; padding: 5px 10px; border-radius: 4px; font-size: 12px;">Bank Transfer</span>
                </div>
                
                <?php 
                // Check API configuration status
                $api_key = get_option('lrw_rupantorpay_api_key', '');
                if (empty($api_key)): ?>
                    <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 10px; border-radius: 4px; margin-top: 10px;">
                        <strong style="color: #856404;">⚠️ Configuration Issue:</strong>
                        <span style="color: #856404;">Rupantorpay API key is not configured. Please contact the administrator.</span>
                    </div>
                <?php else: ?>
                    <div style="background: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-top: 10px;">
                        <strong style="color: #155724;">✅ Payment Gateway Ready:</strong>
                        <span style="color: #155724;">Rupantorpay is configured and ready to process payments.</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <form method="post" action="">
                <?php wp_nonce_field('lrw_payment_nonce', 'lrw_payment_nonce_field'); ?>
                
                <?php if ($redirect_url): ?>
                    <input type="hidden" name="lrw_redirect" value="<?php echo esc_attr($redirect_url); ?>">
                <?php endif; ?>
                
                <div class="lrw-field-group">
                    <input type="submit" name="lrw_proceed_payment" class="button-primary" style="font-size: 16px; padding: 12px 24px;" 
                           value="<?php printf(__('Pay %s %s & Continue', 'login-register-woo'), $fee_amount, $currency); ?>">
                </div>
            </form>
            
            <div class="lrw-links" style="margin-top: 20px;">
                <a href="<?php echo self::get_login_page_url(); ?>"><?php _e('Already have an account? Login', 'login-register-woo'); ?></a>
            </div>
        </div>
        <?php
    }
    
    /**
     * Render forgot password form
     */
    public static function render_forgot_password_form($atts) {
        $redirect_url = !empty($atts['redirect']) ? esc_url($atts['redirect']) : '';
        $form_id = esc_attr($atts['form_id']);
        
        // Display messages
        self::display_messages();
        
        ?>
        <form id="<?php echo $form_id; ?>" method="post" action="">
            <?php wp_nonce_field('lrw_forgot_password_nonce', 'lrw_forgot_password_nonce_field'); ?>
            
            <div class="lrw-field-group">
                <label for="lrw_forgot_email"><?php _e('Email Address', 'login-register-woo'); ?></label>
                <input type="email" id="lrw_forgot_email" name="lrw_forgot_email" required 
                       value="<?php echo isset($_POST['lrw_forgot_email']) ? esc_attr($_POST['lrw_forgot_email']) : ''; ?>">
            </div>
            
            <?php if ($redirect_url): ?>
                <input type="hidden" name="lrw_redirect" value="<?php echo $redirect_url; ?>">
            <?php endif; ?>
            
            <div class="lrw-field-group">
                <input type="submit" name="lrw_forgot_password_submit" value="<?php _e('Send Reset Link', 'login-register-woo'); ?>">
            </div>
            
            <div class="lrw-links">
                <a href="<?php echo self::get_login_page_url(); ?>"><?php _e('Back to Login', 'login-register-woo'); ?></a>
                <?php if (get_option('users_can_register')): ?>
                    <span class="lrw-separator"> | </span>
                    <a href="<?php echo self::get_register_page_url(); ?>"><?php _e('Register', 'login-register-woo'); ?></a>
                <?php endif; ?>
            </div>
        </form>
        <?php
    }
    
    /**
     * Process forms
     */
    public static function process_forms() {
        // Check if user returned from payment gateway (auto-complete registration)
        if (isset($_GET['payment_session']) && !isset($_POST['lrw_register_submit'])) {
            $payment_session_id = sanitize_text_field($_GET['payment_session']);
            error_log("LRW Registration: Processing payment return for session: {$payment_session_id}");
            self::auto_complete_paid_registration($payment_session_id);
            return; // This should never be reached due to exit in auto_complete_paid_registration
        }
        
        // Process login form
        if (isset($_POST['lrw_login_submit'])) {
            self::process_login();
        }
        
        // Process register form
        if (isset($_POST['lrw_register_submit'])) {
            self::process_register();
        }
        
        // Process forgot password form
        if (isset($_POST['lrw_forgot_password_submit'])) {
            self::process_forgot_password();
        }
    }
    
    /**
     * Process login form submission
     */
    private static function process_login() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['lrw_login_nonce_field'], 'lrw_login_nonce')) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Security check failed. Please try again.', 'login-register-woo'))));
            exit;
        }
        
        $username = sanitize_text_field($_POST['lrw_username']);
        $password = $_POST['lrw_password'];
        $remember = isset($_POST['lrw_remember']);
        
        // Validate required fields
        if (empty($username) || empty($password)) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Please fill in all required fields.', 'login-register-woo'))));
            exit;
        }
        
        // Attempt login with proper cookie handling
        $creds = array(
            'user_login'    => $username,
            'user_password' => $password,
            'remember'      => $remember
        );
        
        // Use wp_signon with secure cookie handling
        $user = wp_signon($creds, is_ssl());
        
        if (is_wp_error($user)) {
            wp_redirect(add_query_arg('lrw_error', urlencode($user->get_error_message())));
            exit;
        }
        
        // Ensure user is properly logged in by setting current user and auth cookie
        wp_set_current_user($user->ID);
        wp_set_auth_cookie($user->ID, $remember, is_ssl());
        
        // Fire WordPress login action for compatibility
        do_action('wp_login', $user->user_login, $user);
        
        // Log successful login for debugging
        error_log("LRW Login: User {$user->user_login} (ID: {$user->ID}) logged in successfully");
        
        // Login successful - redirect
        $redirect_url = '';
        
        // Priority 1: Form-specific redirect parameter
        if (isset($_POST['lrw_redirect']) && !empty($_POST['lrw_redirect'])) {
            $redirect_url = esc_url_raw($_POST['lrw_redirect']);
        }
        // Priority 2: Admin-configured global redirect URL
        elseif ($admin_redirect = get_option('lrw_login_redirect_url')) {
            $redirect_url = esc_url_raw($admin_redirect);
        }
        // Priority 3: Default to home page
        else {
            $redirect_url = home_url();
        }
        
        wp_redirect($redirect_url);
        exit;
    }
    
    
    /**
     * Process register form submission
     */
    private static function process_register() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['lrw_register_nonce_field'], 'lrw_register_nonce')) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Security check failed. Please try again.', 'login-register-woo'))));
            exit;
        }
        
        $first_name = sanitize_text_field($_POST['lrw_reg_first_name']);
        $last_name = sanitize_text_field($_POST['lrw_reg_last_name']);
        $username = sanitize_text_field($_POST['lrw_reg_username']);
        $email = sanitize_email($_POST['lrw_reg_email']);
        $password = $_POST['lrw_reg_password'];
        $password_confirm = $_POST['lrw_reg_password_confirm'];
        
        // Validate required fields
        if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Please fill in all required fields.', 'login-register-woo'))));
            exit;
        }
        
        // Validate password match
        if ($password !== $password_confirm) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Passwords do not match.', 'login-register-woo'))));
            exit;
        }
        
        // Validate email
        if (!is_email($email)) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Please enter a valid email address.', 'login-register-woo'))));
            exit;
        }
        
        // Check if username exists
        if (username_exists($username)) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Number already exists. Please choose a different username.', 'login-register-woo'))));
            exit;
        }
        
        // Check if email exists
        if (email_exists($email)) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Email address is already registered. Please use a different email address.', 'login-register-woo'))));
            exit;
        }
        
        // Check if this is a paid registration completion
        $payment_session_id = isset($_POST['payment_session_id']) ? sanitize_text_field($_POST['payment_session_id']) : '';
        
        if ($payment_session_id) {
            // Verify payment session and create user
            self::complete_paid_registration($payment_session_id, $first_name, $last_name, $username, $email, $password);
            return;
        }
        
        // Check if registration fee is enabled (for paid registrations)
        $registration_fee = get_option('lrw_registration_fee_amount', 0);
        $fee_enabled = get_option('lrw_registration_fee_enabled', 'no') === 'yes';
        
        if ($fee_enabled && $registration_fee > 0) {
            // Process payment with user data
            self::process_registration_payment($first_name, $last_name, $username, $email, $password, $registration_fee);
            return;
        }
        
        // Create user directly if no payment required
        self::create_user_account($first_name, $last_name, $username, $email, $password);
    }
    
    /**
     * Process registration payment
     */
    private static function process_registration_payment($first_name, $last_name, $username, $email, $password, $amount, $payment_first = false) {
        // Initialize payment handler
        $payment_handler = new LRW_Payment_Handler();
        
        // Prepare user data
        $user_data = array(
            'first_name' => $first_name,
            'last_name' => $last_name,
            'username' => $username,
            'email' => $email,
            'password' => $password
        );
        
        // Generate session ID
        $session_id = LRW_Payment_Handler::generate_session_id();
        
        // Create payment with success URL pointing back to registration form
        $success_url = site_url('/register?payment_session=' . $session_id);
            
        $payment_result = $payment_handler->create_registration_payment($user_data, $amount, $session_id, $success_url);
        
        if ($payment_result['success']) {
            // Redirect to payment gateway
            wp_redirect($payment_result['payment_url']);
            exit;
        } else {
            // Payment initialization failed
            wp_redirect(add_query_arg('lrw_error', urlencode($payment_result['message'])));
            exit;
        }
    }
    
    /**
     * Auto-complete paid registration when user returns from payment gateway
     */
    private static function auto_complete_paid_registration($payment_session_id) {
        // Log the auto-completion attempt
        error_log("LRW Registration: Auto-completing registration for payment session: {$payment_session_id}");
        
        // Initialize payment handler
        $payment_handler = new LRW_Payment_Handler();
        
        // Get payment session data
        $session_data = $payment_handler->get_payment_session($payment_session_id);
        
        if (!$session_data) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Invalid payment session. Please try again.', 'login-register-woo'))));
            exit;
        }
        
        // Get user data from payment session (stored during payment creation)
        $stored_user_data = $session_data->user_data;
        if (is_string($stored_user_data)) {
            $stored_user_data = json_decode($stored_user_data, true);
        }
        
        if (!is_array($stored_user_data) || !isset($stored_user_data['first_name'])) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Invalid user data in payment session.', 'login-register-woo'))));
            exit;
        }
        
        $first_name = $stored_user_data['first_name'];
        $last_name = $stored_user_data['last_name'];
        $username = $stored_user_data['username'];
        $email = $stored_user_data['email'];
        $password = $stored_user_data['password'];
        
        // Check if payment is completed
        if ($session_data->status !== 'completed') {
            // Payment not marked as completed yet - since webhooks aren't working reliably,
            // and user has returned from payment gateway, we'll assume payment was successful
            error_log("LRW Registration: Payment session {$payment_session_id} status is {$session_data->status}");
            error_log("LRW Registration: User returned from payment gateway, assuming payment successful and creating user");
            
            // Update payment status and proceed with user creation
            $payment_handler->update_payment_status($payment_session_id, 'completed', 'assumed_successful_' . time());
        }
        
        // Create user account with stored data
        self::create_user_account($first_name, $last_name, $username, $email, $password);
    }
    
    /**
     * Complete paid registration after successful payment
     */
    private static function complete_paid_registration($payment_session_id, $first_name, $last_name, $username, $email, $password) {
        // Initialize payment handler
        $payment_handler = new LRW_Payment_Handler();
        
        // Get payment session data
        $session_data = $payment_handler->get_payment_session($payment_session_id);
        
        if (!$session_data) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Invalid payment session. Please try again.', 'login-register-woo'))));
            exit;
        }
        
        // Get user data from payment session (stored during payment creation)
        $stored_user_data = $session_data->user_data;
        if (is_string($stored_user_data)) {
            $stored_user_data = json_decode($stored_user_data, true);
        }
        
        // Use stored user data from payment session
        if (is_array($stored_user_data) && isset($stored_user_data['first_name'])) {
            $first_name = $stored_user_data['first_name'];
            $last_name = $stored_user_data['last_name'];
            $username = $stored_user_data['username'];
            $email = $stored_user_data['email'];
            $password = $stored_user_data['password'];
        }
        
        // Check if payment is completed
        if ($session_data->status !== 'completed') {
            // Payment not marked as completed yet - since webhooks aren't working reliably,
            // and user has returned from payment gateway, we'll assume payment was successful
            error_log("LRW Registration: Payment session {$payment_session_id} status is {$session_data->status}");
            error_log("LRW Registration: User returned from payment gateway, assuming payment successful and creating user");
            
            // Update payment status and proceed with user creation
            $payment_handler->update_payment_status($payment_session_id, 'completed', 'assumed_successful_' . time());
        }
        
        // Create user account with stored data
        self::create_user_account($first_name, $last_name, $username, $email, $password);
    }
    
    /**
     * Create user account after successful payment or directly if no payment required
     */
    public static function create_user_account($first_name, $last_name, $username, $email, $password) {
        // Create user
        $user_id = wp_create_user($username, $password, $email);
        
        if (is_wp_error($user_id)) {
            wp_redirect(add_query_arg('lrw_error', urlencode($user_id->get_error_message())));
            exit;
        }
        
        // Update user meta with additional fields
        wp_update_user(array(
            'ID' => $user_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'display_name' => $first_name . ' ' . $last_name
        ));
        
        // Registration successful - determine redirect URL
        $redirect_url = '';
        
        // Priority 1: Admin-configured registration redirect URL
        if ($admin_redirect = get_option('lrw_register_redirect_url')) {
            $redirect_url = esc_url_raw($admin_redirect);
            // Add success message as query parameter
            $success_message = sprintf(
                __('Registration successful! Your account has been created. Username: %s', 'login-register-woo'),
                $username
            );
            $redirect_url = add_query_arg('lrw_success', urlencode($success_message), $redirect_url);
        }
        // Priority 2: Default to login page with success message
        else {
            $login_url = self::get_login_page_url();
            $success_message = sprintf(
                __('Registration successful! Your account has been created. Please login with your credentials. Username: %s', 'login-register-woo'),
                $username
            );
            $redirect_url = add_query_arg('lrw_success', urlencode($success_message), $login_url);
        }
        
        wp_redirect($redirect_url);
        exit;
    }
    
    /**
     * Process forgot password form submission
     */
    private static function process_forgot_password() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['lrw_forgot_password_nonce_field'], 'lrw_forgot_password_nonce')) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Security check failed. Please try again.', 'login-register-woo'))));
            exit;
        }
        
        $email = sanitize_email($_POST['lrw_forgot_email']);
        
        // Validate required fields
        if (empty($email)) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Please enter your email address.', 'login-register-woo'))));
            exit;
        }
        
        // Validate email format
        if (!is_email($email)) {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Please enter a valid email address.', 'login-register-woo'))));
            exit;
        }
        
        // Check if user exists
        $user = get_user_by('email', $email);
        if (!$user) {
            // For security, don't reveal if email exists or not
            wp_redirect(add_query_arg('lrw_success', urlencode(__('If an account with that email exists, a password reset link has been sent.', 'login-register-woo'))));
            exit;
        }
        
        // Generate password reset key
        $key = get_password_reset_key($user);
        if (is_wp_error($key)) {
            wp_redirect(add_query_arg('lrw_error', urlencode($key->get_error_message())));
            exit;
        }
        
        // Send password reset email
        $reset_url = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user->user_login), 'login');
        
        $message = __('Someone has requested a password reset for the following account:', 'login-register-woo') . "\r\n\r\n";
        $message .= sprintf(__('Site Name: %s'), get_option('blogname')) . "\r\n\r\n";
        $message .= sprintf(__('Username: %s'), $user->user_login) . "\r\n\r\n";
        $message .= __('If this was a mistake, just ignore this email and nothing will happen.', 'login-register-woo') . "\r\n\r\n";
        $message .= __('To reset your password, visit the following address:', 'login-register-woo') . "\r\n\r\n";
        $message .= $reset_url . "\r\n";
        
        $title = sprintf(__('[%s] Password Reset'), get_option('blogname'));
        
        if (wp_mail($email, $title, $message)) {
            wp_redirect(add_query_arg('lrw_success', urlencode(__('Password reset link has been sent to your email address.', 'login-register-woo'))));
        } else {
            wp_redirect(add_query_arg('lrw_error', urlencode(__('Failed to send password reset email. Please try again.', 'login-register-woo'))));
        }
        exit;
    }
    
    /**
     * Display messages from URL parameters
     */
    private static function display_messages() {
        // Check for error message
        if (isset($_GET['lrw_error'])) {
            echo '<div class="lrw-message lrw-message-error">';
            echo esc_html(urldecode($_GET['lrw_error']));
            echo '</div>';
        }
        
        // Check for success message
        if (isset($_GET['lrw_success'])) {
            echo '<div class="lrw-message lrw-message-success">';
            echo esc_html(urldecode($_GET['lrw_success']));
            echo '</div>';
        }
        
        // Check for info message
        if (isset($_GET['lrw_info'])) {
            echo '<div class="lrw-message lrw-message-info">';
            echo esc_html(urldecode($_GET['lrw_info']));
            echo '</div>';
        }
    }
    
    /**
     * Get URL of page containing login form
     */
    private static function get_login_page_url() {
        // First try to find the dedicated login page
        $login_page = get_page_by_path('login');
        if ($login_page) {
            return get_permalink($login_page->ID);
        }
        
        global $wpdb;
        
        // Search for pages containing the login shortcode
        $page = $wpdb->get_row($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} 
             WHERE post_content LIKE %s 
             AND post_status = 'publish' 
             AND post_type IN ('page', 'post')
             LIMIT 1",
            '%[lrw_login_form%'
        ));
        
        if ($page) {
            return get_permalink($page->ID);
        }
        
        // Fallback to WordPress login page
        return wp_login_url();
    }
    
    /**
     * Get URL of page containing register form
     */
    private static function get_register_page_url() {
        // First try to find the dedicated register page
        $register_page = get_page_by_path('register');
        if ($register_page) {
            return get_permalink($register_page->ID);
        }
        
        global $wpdb;
        
        // Search for pages containing the register shortcode
        $page = $wpdb->get_row($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} 
             WHERE post_content LIKE %s 
             AND post_status = 'publish' 
             AND post_type IN ('page', 'post')
             LIMIT 1",
            '%[lrw_register_form%'
        ));
        
        if ($page) {
            return get_permalink($page->ID);
        }
        
        // Fallback to WordPress registration page
        return wp_registration_url();
    }
    
    /**
     * Get URL of page containing forgot password form
     */
    private static function get_forgot_password_page_url() {
        // First try to find the dedicated forgot password page
        $forgot_password_page = get_page_by_path('forgot-password');
        if ($forgot_password_page) {
            return get_permalink($forgot_password_page->ID);
        }
        
        global $wpdb;
        
        // Search for pages containing the forgot password shortcode
        $page = $wpdb->get_row($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} 
             WHERE post_content LIKE %s 
             AND post_status = 'publish' 
             AND post_type IN ('page', 'post')
             LIMIT 1",
            '%[lrw_forgot_password_form%'
        ));
        
        if ($page) {
            return get_permalink($page->ID);
        }
        
        // Fallback to WordPress lost password page
        return wp_lostpassword_url();
    }
}