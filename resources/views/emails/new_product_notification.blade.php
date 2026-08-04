<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <title>New Collection - {{ getSetting('site_name', 'ShohojKena') }}</title>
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
 @if($product->discount_price && $product->discount_price > 0)
 <span style="background-color: #fff1f2; color: #e11d48; padding: 6px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; display: inline-block; margin-bottom: 12px;">
 Special Offer - {{ $product->discount_percentage }}% OFF!
 </span>
 <h2 style="font-size: 22px; font-weight: 800; color: #1c1917; margin: 0 0 16px 0; line-height: 1.3;">
 Special Discount on New Collection!
 </h2>
 @else
 <span style="background-color: #f0fdf4; color: #15803d; padding: 6px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; display: inline-block; margin-bottom: 12px;">
 New Arrival
 </span>
 <h2 style="font-size: 22px; font-weight: 800; color: #1c1917; margin: 0 0 16px 0; line-height: 1.3;">
 Our New Collection Has Arrived!
 </h2>
 @endif

 <p style="font-size: 14px; line-height: 1.6; color: #57534e; margin: 0 0 30px 0;">
 We are thrilled to announce that a new premium product has just been added to our store. Check out the product details and features below.
 </p>

 <!-- Product Display Card -->
 <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #faf8f7; border: 1px solid #e7e5e4; border-radius: 16px; overflow: hidden; margin-bottom: 30px;">
 <!-- Product Image -->
 <tr>
 <td align="center" style="padding: 30px 20px 10px 20px; background-color: #ffffff;">
 <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" style="max-width: 240px; height: auto; border-radius: 12px; display: block; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
 </td>
 </tr>
 <!-- Product Details -->
 <tr>
 <td style="padding: 20px 30px 30px 30px;">
 <h3 style="font-size: 18px; font-weight: 800; color: #1c1917; margin: 0 0 10px 0; line-height: 1.4;">
 {{ $product->name }}
 </h3>
 
 <!-- Pricing -->
 <div style="margin-bottom: 14px;">
 @if($product->discount_price && $product->discount_price > 0)
 <span style="font-size: 20px; font-weight: 800; color: #e11d48; margin-right: 10px;">
 Tk {{ number_format($product->discount_price, 0) }}
 </span>
 <span style="font-size: 15px; color: #78716c; text-decoration: line-through;">
 Tk {{ number_format($product->price, 0) }}
 </span>
 @else
 <span style="font-size: 20px; font-weight: 800; color: #1c1917;">
 Tk {{ number_format($product->price, 0) }}
 </span>
 @endif
 </div>

 @if($product->short_description)
 <p style="font-size: 13.5px; line-height: 1.5; color: #6b6661; margin: 0 0 20px 0;">
 {{ $product->short_description }}
 </p>
 @endif

 <!-- Call to Action -->
 <table border="0" cellpadding="0" cellspacing="0" width="100%">
 <tr>
 <td align="center" style="background-color: #f43f5e; border-radius: 12px; overflow: hidden;">
 <a href="{{ route('product.show', $product->slug) }}" target="_blank" style="font-size: 14px; font-weight: bold; color: #ffffff; text-decoration: none; padding: 14px 24px; display: block; text-align: center; letter-spacing: 0.02em;">
 Order This Item Now
 </a>
 </td>
 </tr>
 </table>
 </td>
 </tr>
 </table>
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
