<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php _e('Register', 'login-register-woo'); ?> - <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lrw-container {
            background: #ffffff;
            padding: 50px 20px;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            width: 100%;
            max-width: 600px;
            margin: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .lrw-logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .lrw-logo h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 8px 0;
            letter-spacing: -0.025em;
        }

        .lrw-logo .subtitle {
            font-size: 16px;
            color: #6b7280;
            margin: 0;
            font-weight: 400;
        }

        .lrw-form-title {
            text-align: center;
            margin-bottom: 32px;
        }

        .lrw-form-title h2 {
            font-size: 24px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 8px 0;
        }

        .lrw-form-title p {
            font-size: 14px;
            color: #6b7280;
            margin: 0;
        }

        .lrw-field-group {
            margin-bottom: 24px;
        }

        .lrw-field-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .lrw-field-group input[type="text"],
        .lrw-field-group input[type="email"],
        .lrw-field-group input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 400;
            color: #1f2937;
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .lrw-field-group input[type="text"]:focus,
        .lrw-field-group input[type="email"]:focus,
        .lrw-field-group input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: #fefefe;
        }

        .lrw-field-group input[type="submit"] {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.2s ease;
            margin-top: 8px;
        }

        .lrw-field-group input[type="submit"]:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .lrw-field-group input[type="submit"]:active {
            transform: translateY(0);
        }

        .lrw-field-group input[type="checkbox"] {
            margin-right: 10px;
            accent-color: #667eea;
        }

        .lrw-checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
            font-size: 14px;
            color: #6b7280;
        }

        .lrw-links {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e5e7eb;
        }

        .lrw-links a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin: 0 12px;
            transition: color 0.2s ease;
        }

        .lrw-links a:hover {
            color: #5a67d8;
            text-decoration: underline;
        }

        .lrw-separator {
            color: #9ca3af;
            margin: 0 8px;
            font-size: 14px;
        }

        .lrw-message {
            padding: 16px;
            margin-bottom: 24px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            border-left: 4px solid;
        }

        .lrw-message-success {
            background: #f0fdf4;
            color: #166534;
            border-left-color: #16a34a;
        }

        .lrw-message-error {
            background: #fef2f2;
            color: #dc2626;
            border-left-color: #dc2626;
        }

        .lrw-message-info {
            background: #eff6ff;
            color: #1d4ed8;
            border-left-color: #3b82f6;
        }

        .lrw-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        .lrw-form-grid .lrw-field-group {
            margin-bottom: 0;
        }

        @media (max-width: 640px) {
            .lrw-form-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }
    </style>
</head>
<body class="lrw-register-page">
    <div class="lrw-container">
        <div class="lrw-logo">
            <h1><?php bloginfo('name'); ?></h1>
        </div>
        
        <?php echo do_shortcode('[lrw_register_form]'); ?>
    </div>
    
    <?php wp_footer(); ?>
</body>
</html>