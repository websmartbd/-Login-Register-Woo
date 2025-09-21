<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php _e('Forgot Password', 'login-register-woo'); ?> - <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            background: #f1f1f1;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .lrw-container {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.13);
            width: 100%;
            max-width: 400px;
            margin: 20px;
        }
        
        .lrw-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .lrw-logo h1 {
            font-size: 24px;
            color: #333;
            margin: 0;
        }
        
        .lrw-description {
            text-align: center;
            margin-bottom: 30px;
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .lrw-field-group {
            margin-bottom: 20px;
        }
        
        .lrw-field-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .lrw-field-group input[type="text"],
        .lrw-field-group input[type="email"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        
        .lrw-field-group input[type="text"]:focus,
        .lrw-field-group input[type="email"]:focus {
            outline: none;
            border-color: #0073aa;
            box-shadow: 0 0 0 1px #0073aa;
        }
        
        .lrw-field-group input[type="submit"] {
            width: 100%;
            background: #0073aa;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .lrw-field-group input[type="submit"]:hover {
            background: #005a87;
        }
        
        .lrw-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .lrw-links a {
            color: #0073aa;
            text-decoration: none;
            font-size: 14px;
        }
        
        .lrw-links a:hover {
            text-decoration: underline;
        }
        
        .lrw-separator {
            color: #999;
            margin: 0 10px;
        }
        
        .lrw-message {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: 600;
        }
        
        .lrw-message-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .lrw-message-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .lrw-message-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
    </style>
</head>
<body class="lrw-forgot-password-page">
    <div class="lrw-container">
        <div class="lrw-logo">
            <h1><?php bloginfo('name'); ?></h1>
        </div>
        
        <div class="lrw-description">
            <?php _e('Enter your email address and we\'ll send you a link to reset your password.', 'login-register-woo'); ?>
        </div>
        
        <?php echo do_shortcode('[lrw_forgot_password_form]'); ?>
    </div>
    
    <?php wp_footer(); ?>
</body>
</html>