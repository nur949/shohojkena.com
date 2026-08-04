<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <title>Email Verification Code - {{ getSetting('site_name', 'ShohojKena') }}</title>
</head>
<body style="font-family: 'Plus Jakarta Sans', Arial, sans-serif; background-color: #faf8f7; margin: 0; padding: 40px 0; color: #44403c;">
 <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e7e5e4; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
 <!-- Header -->
 <tr>
 <td align="center" style="background-color: #1c1917; padding: 40px 20px;">
 <h1 style="color: #ffffff; margin: 0; font-family: 'Playfair Display', Georgia, serif; font-size: 32px; font-weight: 800; letter-spacing: 0.05em;">
 {{ strtoupper(getSetting('site_name', 'SHOHOJKENA')) }}
 </h1>
 <p style="color: #a8a29e; margin: 8px 0 0 0; font-size: 11px; font-weight: bold; letter-spacing: 0.15em; text-transform: uppercase;">
 Your Trusted Online Store
 </p>
 </td>
 </tr>

 <!-- Content -->
 <tr>
 <td style="padding: 40px 50px;">
 <h2 style="font-size: 22px; font-weight: 800; color: #1c1917; margin: 0 0 16px 0; line-height: 1.3;">
 Verify Your Email
 </h2>
 <p style="font-size: 14px; line-height: 1.6; color: #57534e; margin: 0 0 24px 0;">
 To ensure the security of your order, please use the OTP verification code below to complete your checkout:
 </p>

 <!-- OTP Code Callout Card -->
 <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f5f3ff; border: 1px solid #ddd6fe; border-radius: 12px; margin-bottom: 24px;">
 <tr>
 <td align="center" style="padding: 24px 20px;">
 <span style="font-size: 11px; font-weight: 700; color: #6d28d9; letter-spacing: 0.1em; text-transform: uppercase; display: block; margin-bottom: 8px;">
 One-Time Password (OTP)
 </span>
 <strong style="font-size: 36px; font-weight: 800; color: #4f46e5; letter-spacing: 0.15em; display: block;">
 {{ $otp }}
 </strong>
 <span style="font-size: 11.5px; color: #6d28d9; display: block; margin-top: 8px; opacity: 0.85;">
 This code is valid for the next 10 minutes. For security reasons, do not share this code with anyone.
 </span>
 </td>
 </tr>
 </table>

 <p style="font-size: 13.5px; line-height: 1.6; color: #78716c; margin: 0 0 10px 0;">
 If you did not request this code, please ignore this email. Your order will not be processed until verification is completed.
 </p>
 </td>
 </tr>

 <!-- Footer -->
 <tr>
 <td align="center" style="background-color: #faf8f7; border-top: 1px solid #f5f5f4; padding: 30px 20px;">
 <p style="font-size: 12px; color: #78716c; margin: 0 0 10px 0;">
 For any inquiries, contact us at: <a href="mailto:{{ getSetting('site_email') }}" style="color: #f43f5e; text-decoration: none;">{{ getSetting('site_email') }}</a>
 </p>
 <p style="font-size: 11px; color: #a8a29e; margin: 0;">
 {{ getSetting('footer_text', '© ' . date('Y') . ' ' . getSetting('site_name') . '. All Rights Reserved.') }}
 </p>
 </td>
 </tr>
 </table>
</body>
</html>
