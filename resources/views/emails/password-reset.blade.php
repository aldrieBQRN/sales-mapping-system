<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <style>
        body { background-color: #f8fafc; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #334155; padding: 40px 0; margin: 0; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
        .header { background: #0f172a; padding: 30px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 20px; font-weight: 600; letter-spacing: 0.5px; }
        .content { padding: 40px 40px; }
        .greeting { font-size: 18px; font-weight: 600; margin-bottom: 20px; color: #0f172a; }
        .text { line-height: 1.6; margin-bottom: 24px; font-size: 15px; color: #475569; }
        .btn-container { text-align: center; margin: 35px 0; }

        /* UPDATED BUTTON STYLE */
        .btn {
            display: inline-block;
            background-color: #0f172a;
            color: #ffffff !important; /* Forces text to be WHITE */
            padding: 14px 32px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
            transition: background 0.3s;
        }
        .btn:hover { background-color: #334155; color: #ffffff !important; }

        .footer { background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
        .expiry { font-size: 13px; color: #64748b; margin-top: 20px; font-style: italic; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SalesMapping System</h1>
        </div>

        <div class="content">
            <div class="greeting">Hello {{ $user->name }},</div>

            <p class="text">
                We received a request to reset the password for your account.
                If you made this request, please click the button below to securely set a new password.
            </p>

            <div class="btn-container">
                <a href="{{ $url }}" class="btn">Reset Password</a>
            </div>

            <p class="text">
                If you did not request a password reset, you can safely ignore this email. Your account remains secure.
            </p>

            <div class="expiry">
                This password reset link will expire in 60 minutes.
            </div>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Sales Mapping System. All rights reserved.
        </div>
    </div>
</body>
</html>