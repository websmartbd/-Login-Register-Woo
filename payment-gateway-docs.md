# Rupantorpay Payment Gateway Integration Documentation

## Overview

This documentation explains how the Rupantorpay payment gateway is integrated into the Login Register Woo plugin for handling registration fees. The integration supports a registration-first payment flow where users fill out their registration form first, then proceed to payment, and finally have their account created upon successful payment.

## Key Components

### 1. Payment Handler (`LRW_Payment_Handler`)
The main class responsible for all payment-related operations.

**Key Methods:**
- `create_registration_payment()` - Creates payment requests to Rupantorpay API
- `verify_payment()` - Verifies payment status with Rupantorpay API
- `make_api_request()` - Handles HTTP requests to Rupantorpay
- `store_payment_session()` - Stores payment session data in database
- `get_payment_session()` - Retrieves payment session data
- `update_payment_status()` - Updates payment status in database

### 2. Database Handler (`LRW_Payment_Database`)
Manages the custom database table for payment tracking.

**Database Table Structure:**
```sql
CREATE TABLE wp_lrw_registration_payments (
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
);
```

### 3. Webhook Handler (`LRW_Payment_Webhook`)
Handles webhook callbacks and return URL processing from Rupantorpay.

**Key Methods:**
- `handle_webhook()` - Processes webhook callbacks from Rupantorpay
- `handle_payment_return()` - Handles success/cancel return URLs
- `complete_registration()` - Creates user account after successful payment

### 4. Form Integration (`LRW_Forms`)
Integrates payment flow into the registration form.

**Key Methods:**
- `render_register_form()` - Shows registration form with payment information
- `process_register()` - Processes registration form submissions
- `process_registration_payment()` - Initiates payment process with user data

## Payment Flow

### User Experience Flow

1. **Registration Form Display**
   - User visits registration page
   - Sees full registration form with payment fee information
   - Button text: "Continue to Payment (25 BDT)" or "Register" (free)

2. **Form Submission**
   - User fills out all details (name, email, username, password)
   - If payment required, system validates form and creates payment session

3. **Payment Processing**
   - User redirected to Rupantorpay payment gateway
   - User completes payment using bKash, Nagad, Rocket, Upay, or bank transfer

4. **Payment Completion**
   - User redirected back to registration page with success message
   - System automatically creates user account using stored data

### Technical Flow

```
User fills form → process_register() → process_registration_payment()
    ↓
Payment session created → store_payment_session()
    ↓
Redirect to Rupantorpay → create_registration_payment()
    ↓
User completes payment → Returns to success URL
    ↓
handle_payment_return() → auto_complete_paid_registration()
    ↓
User account created → wp_create_user()
```

## API Integration

### Rupantorpay API Details

**Base URL:** `https://payment.rupantorpay.com/`

**Authentication:** X-API-KEY header

**Endpoints:**
- `POST /api/payment/checkout` - Create payment request
- `POST /api/payment/verify-payment` - Verify payment status

### Payment Creation Request

```php
$payment_data = array(
    "fullname"    => "John Doe",
    "email"       => "john@example.com",
    "amount"      => 25.00,
    "webhook_url" => "https://yourdomain.com/?wc-api=lrw_payment_webhook&session_id=SESSION_ID",
    "success_url" => "https://yourdomain.com/register?payment=success&session_id=SESSION_ID",
    "cancel_url"  => "https://yourdomain.com/register?payment=cancelled&session_id=SESSION_ID"
);

$headers = array(
    'Content-Type' => 'application/json',
    'X-API-KEY'    => 'YOUR_API_KEY',
    'X-CLIENT'     => $_SERVER['HTTP_HOST']
);

$response = wp_remote_post('https://payment.rupantorpay.com/api/payment/checkout', array(
    'headers' => $headers,
    'body'    => json_encode($payment_data)
));
```

### Payment Verification Request

```php
$verify_data = array(
    "transaction_id" => "TXN_123456789"
);

$headers = array(
    'Content-Type' => 'application/json',
    'X-API-KEY'    => 'YOUR_API_KEY'
);

$response = wp_remote_post('https://payment.rupantorpay.com/api/payment/verify-payment', array(
    'headers' => $headers,
    'body'    => json_encode($verify_data)
));
```

## Configuration Options

### WordPress Options
- `lrw_rupantorpay_api_key` - Rupantorpay API key
- `lrw_rupantorpay_payment_site` - Payment site URL (default: https://payment.rupantorpay.com/)
- `lrw_rupantorpay_currency_rate` - USD to BDT conversion rate (default: 110)
- `lrw_registration_fee_enabled` - Enable/disable registration fee
- `lrw_registration_fee_amount` - Registration fee amount
- `lrw_registration_currency` - Currency (BDT or USD)

## Webhook Handling

### Webhook URL Format
`https://yourdomain.com/?wc-api=lrw_payment_webhook&session_id=SESSION_ID`

### Webhook Parameters
- `transactionId` - Rupantorpay transaction ID
- `status` - Payment status (completed/2, pending/0, cancelled/3, failed)

### Webhook Processing Logic
1. Validate session_id parameter
2. Retrieve payment session from database
3. Verify payment with Rupantorpay API
4. Update payment status based on verification result
5. For successful payments, mark as completed and store transaction ID

## Return URL Handling

### Success URL
`https://yourdomain.com/register?payment=success&session_id=SESSION_ID`

### Cancel URL
`https://yourdomain.com/register?payment=cancelled&session_id=SESSION_ID`

### Return Processing Logic
1. Check payment parameter (success/cancelled)
2. Retrieve payment session data
3. If success and status is completed → redirect to login with success message
4. If success but status pending → verify payment and create user if successful
5. If cancelled → update status and redirect to register with error message

## Data Storage

### Payment Session Data Structure
```php
array(
    'session_id' => 'lrw_unique_session_id',
    'user_data' => array(
        'first_name' => 'John',
        'last_name' => 'Doe',
        'username' => 'johndoe',
        'email' => 'john@example.com',
        'password' => 'hashed_password'
    ),
    'amount' => 25.00,
    'payment_data' => array(/* Rupantorpay response */),
    'status' => 'pending|completed|failed|cancelled|expired',
    'transaction_id' => 'TXN_123456789',
    'created_at' => '2024-01-01 12:00:00',
    'updated_at' => '2024-01-01 12:30:00'
);
```

### User Meta Data (After Registration)
- `lrw_registration_transaction_id` - Payment transaction ID
- `lrw_registration_amount` - Payment amount
- `lrw_registration_date` - Registration timestamp

## Error Handling

### Common Error Scenarios
1. **API Key Missing** - Show configuration error message
2. **Invalid Session** - Redirect with "Invalid payment session" error
3. **Payment Verification Failed** - Log error and update status to failed
4. **User Creation Failed** - Handle WordPress user creation errors
5. **Webhook Processing Errors** - Log errors but always return success to Rupantorpay

### Logging
All payment operations are logged using `error_log()` for debugging:
- API requests and responses
- Webhook processing
- Payment verification results
- User creation success/failure

## Security Considerations

### Data Protection
- User passwords are hashed before storage in payment sessions
- Payment session data is stored temporarily and cleaned up after 24 hours
- All form inputs are sanitized and validated
- Nonce verification for all form submissions

### API Security
- API key stored as WordPress option (not hardcoded)
- HTTPS required for all API communications
- Request logging with sensitive data masked

## Admin Features

### Payment Statistics
- Total payments, completed payments, pending payments
- Failed/cancelled payments, total revenue
- Recent payments (last 30 days)

### Admin Dashboard
- Payment overview in admin panel
- Recent payment records display
- Manual payment status updates if needed

## Implementation for Another Website

### Required Files
1. Copy all payment-related classes:
   - `class-lrw-payment-handler.php`
   - `class-lrw-payment-database.php`
   - `class-lrw-payment-webhook.php`

2. Modify form processing to integrate with your registration system

### Integration Steps

1. **Database Setup**
   ```php
   // Create payment table on plugin activation
   register_activation_hook(__FILE__, array('Your_Payment_Database', 'create_tables'));
   ```

2. **API Configuration**
   ```php
   // Add settings for API key, currency rate, etc.
   add_option('your_rupantorpay_api_key', '');
   add_option('your_rupantorpay_currency_rate', 110);
   ```

3. **Form Integration**
   ```php
   // Modify your registration form processing
   if ($payment_required) {
       $payment_handler = new Your_Payment_Handler();
       $payment_result = $payment_handler->create_registration_payment($user_data, $amount, $session_id);
       
       if ($payment_result['success']) {
           wp_redirect($payment_result['payment_url']);
           exit;
       }
   }
   ```

4. **Webhook Setup**
   ```php
   // Register webhook endpoint
   add_action('woocommerce_api_your_webhook', array('Your_Payment_Webhook', 'handle_webhook'));
   ```

5. **Return URL Handling**
   ```php
   // Handle success/cancel returns
   add_action('init', array('Your_Payment_Webhook', 'handle_payment_return'));
   ```

### Key Considerations for Porting

1. **WordPress Dependency** - This integration uses WordPress functions (`wp_remote_post`, `wp_create_user`, etc.)
2. **Database Structure** - Adapt table creation for your database system
3. **URL Structure** - Modify webhook and return URLs for your application
4. **User System** - Replace WordPress user functions with your user management system
5. **Session Management** - Implement session handling if not using WordPress
6. **Logging** - Replace `error_log()` with your logging system

### Minimal Integration Example

```php
// Basic payment creation
$payment_handler = new Rupantorpay_Handler($api_key);

$user_data = array(
    'first_name' => 'John',
    'last_name' => 'Doe',
    'email' => 'john@example.com'
);

$result = $payment_handler->create_payment($user_data, 25.00, 'session_123');

// Redirect to payment
if ($result['success']) {
    header('Location: ' . $result['payment_url']);
    exit;
}
```

This integration provides a robust, user-friendly payment system that handles edge cases like webhook failures and ensures reliable account creation after successful payments.
