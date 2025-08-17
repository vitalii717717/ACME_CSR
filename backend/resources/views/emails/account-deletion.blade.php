<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Deletion Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #dc3545;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .reason-box {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Account Deletion Notification</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $userName }},</p>
        
        <p>We are writing to inform you that your account with <strong>{{ $companyName }}</strong> has been permanently deleted by an administrator.</p>
        
        <div class="reason-box">
            <h3>Reason for Deletion:</h3>
            <p>{{ $deletionReason }}</p>
        </div>
        
        <p><strong>What this means:</strong></p>
        <ul>
            <li>Your account and all associated data have been permanently removed</li>
            <li>You will no longer have access to the CSR platform</li>
            <li>All your previous contributions and activities have been recorded for our records</li>
        </ul>
        
        <p>If you believe this action was taken in error or if you have any questions about this decision, please contact our support team immediately.</p>
        
        <p>Thank you for your past participation in our Corporate Social Responsibility initiatives.</p>
        
        <p>Best regards,<br>
        <strong>{{ $companyName }} Team</strong><br>
        Action performed by: {{ $deletedBy }}</p>
    </div>
    
    <div class="footer">
        <p>If you need assistance, please contact us at: <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a></p>
        <p>This is an automated message. Please do not reply to this email.</p>
    </div>
</body>
</html>