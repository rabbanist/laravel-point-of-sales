<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset - Point of Sales System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 24px;
        }

        .content {
            margin-bottom: 30px;
        }

        .reset-button {
            display: inline-block;
            background-color: #3498db;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }

        .reset-button:hover {
            background-color: #2980b9;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
            text-align: center;
        }

        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .token-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Password Reset Request</h1>
            <p>Point of Sales System</p>
        </div>

        <div class="content">
            <p>Hello <strong>{{ $user->name }}</strong>,</p>

            <p>You have requested to reset your password for your Point of Sales System account. If you did not make
                this request, please ignore this email.</p>

            <p>To reset your password, click the button below:</p>

            <div style="text-align: center;">
                <a href="{{ $resetUrl }}" class="reset-button">
                    🔑 Reset My Password
                </a>
            </div>

            <div class="warning">
                <strong>⚠️ Security Notice:</strong><br>
                This link will expire in 60 minutes for your security.<br>
                Do not share this email with anyone.
            </div>

            <p>If the button doesn't work, you can copy and paste this link into your browser:</p>

            <div class="token-info">
                {{ $resetUrl }}
            </div>

            <p><strong>Or use this API endpoint:</strong></p>
            <div class="token-info">
                POST {{ url('/api/reset-password') }}<br>
                Content-Type: application/json<br><br>
                {<br>
                &nbsp;&nbsp;"email": "{{ $user->email }}",<br>
                &nbsp;&nbsp;"token": "{{ $token }}",<br>
                &nbsp;&nbsp;"password": "your_new_password",<br>
                &nbsp;&nbsp;"password_confirmation": "your_new_password"<br>
                }
            </div>

            <p>If you have any questions or need assistance, please contact our support team.</p>

            <p>Best regards,<br>
                <strong>Point of Sales System Team</strong>
            </p>
        </div>

        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Point of Sales System. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
