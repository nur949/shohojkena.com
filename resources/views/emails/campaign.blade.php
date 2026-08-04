<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <title>{{ $mailSubject }}</title>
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
 <td style="padding: 40px 50px; font-size: 14px; line-height: 1.6; color: #57534e;">
 {!! nl2br(e($messageBody)) !!}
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
