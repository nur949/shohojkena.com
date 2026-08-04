<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <title>Welcome to {{ getSetting('site_name', 'ShohojKena') }}</title>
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
 Welcome to Our Family!
 </h2>
 <p style="font-size: 14px; line-height: 1.6; color: #57534e; margin: 0 0 24px 0;">
 Thank you for subscribing to our newsletter. From now on, you will be the first to receive updates on our best offers, new arrivals, and VIP customer discounts!
 </p>
 <p style="font-size: 14px; line-height: 1.6; color: #57534e; margin: 0 0 24px 0;">
 As a welcome gift, here is a <strong>10% special discount</strong> coupon code for your first order. Use it at checkout!
 </p>

 <!-- Coupon Box -->
 <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fff1f2; border: 2px dashed #f43f5e; border-radius: 12px; margin-bottom: 24px;">
 <tr>
 <td align="center" style="padding: 24px 20px;">
 <span style="font-size: 12px; font-weight: 700; color: #f43f5e; letter-spacing: 0.1em; text-transform: uppercase; display: block; margin-bottom: 8px;">
 Use Coupon Code
 </span>
 <strong style="font-size: 28px; font-weight: 800; color: #e11d48; letter-spacing: 0.05em; display: block;">
 {{ $coupon->code }}
 </strong>
 <span style="font-size: 11px; color: #9f1239; display: block; margin-top: 8px;">
 Minimum order amount Tk {{ number_format($coupon->min_order_amount, 0) }}. Valid for 3 months.
 </span>
 </td>
 </tr>
 </table>

 <!-- Call to Action -->
 <table align="center" border="0" cellpadding="0" cellspacing="0">
 <tr>
 <td align="center" style="background-color: #f43f5e; border-radius: 9999px;">
 <a href="{{ url('/') }}" target="_blank" style="font-size: 14px; font-weight: bold; color: #ffffff; text-decoration: none; padding: 14px 36px; display: inline-block; letter-spacing: 0.02em;">
 Shop Now
 </a>
 </td>
 </tr>
 </table>
 </td>
 </tr>

 <!-- Footer -->
 <tr>
 <td align="center" style="background-color: #faf8f7; border-top: 1px solid #f5f5f4; padding: 30px 20px;">
 <p style="font-size: 12px; color: #78716c; margin: 0 0 10px 0;">
 For any inquiries, email us at: <a href="mailto:{{ getSetting('site_email') }}" style="color: #f43f5e; text-decoration: none;">{{ getSetting('site_email') }}</a>
 </p>
 <p style="font-size: 11px; color: #a8a29e; margin: 0;">
 {{ getSetting('footer_text', '© ' . date('Y') . ' ' . getSetting('site_name') . '. All Rights Reserved.') }}
 </p>
 </td>
 </tr>
 </table>
</body>
</html>
