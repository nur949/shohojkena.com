<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:500',
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:100',
            'site_address' => 'nullable|string|max:1000',
            'footer_text' => 'nullable|string|max:500',
            'currency_symbol' => 'nullable|string|max:20',
            'free_shipping_above' => 'nullable|numeric|min:0',
            'shipping_charge_inside' => 'nullable|numeric|min:0',
            'shipping_charge_outside' => 'nullable|numeric|min:0',
            'enable_order_limit' => 'nullable|in:0,1',
            'facebook_url' => 'nullable|string|max:500',
            'instagram_url' => 'nullable|string|max:500',
            'twitter_url' => 'nullable|string|max:500',
            'youtube_url' => 'nullable|string|max:500',
            'whatsapp_number' => 'nullable|string|max:50',
            'messenger_url' => 'nullable|string|max:500',
            'google_site_verification' => 'nullable|string|max:500',
            'google_analytics_id' => 'nullable|string|max:100',
            'facebook_pixel_id' => 'nullable|string|max:100',
            'custom_head_tags' => 'nullable|string',
            'site_logo' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,bmp,avif,heic,heif|max:5120',
            'site_favicon' => 'nullable|file|mimes:ico,cur,png,jpg,jpeg,gif,svg,webp,avif|max:2048',
        ], [
            'site_logo.mimes' => 'Logo must be an image file (PNG, JPG, SVG, WebP, AVIF, GIF).',
            'site_logo.max' => 'Logo file size must not exceed 5MB.',
            'site_favicon.mimes' => 'Favicon must be an image or icon file (.ico, .png, .svg, .webp, .jpg).',
            'site_favicon.max' => 'Favicon file size must not exceed 2MB.',
        ]);

        $settings = $request->except(['_token', 'site_logo', 'site_favicon']);
        foreach ($settings as $key => $value) {
            Setting::set($key, is_string($value) ? trim($value) : $value);
        }

        // Handle Site Logo
        if ($request->hasFile('site_logo')) {
            $oldLogo = Setting::get('site_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $logoPath = optimizeAndUploadImage($request->file('site_logo'), 'settings');
            if (!empty($logoPath)) {
                Setting::set('site_logo', $logoPath);
            }
        }

        // Handle Site Favicon
        if ($request->hasFile('site_favicon')) {
            $oldFavicon = Setting::get('site_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }

            $file = $request->file('site_favicon');
            $extension = strtolower($file->getClientOriginalExtension());

            if (in_array($extension, ['ico', 'cur', 'svg'])) {
                $faviconPath = $file->store('settings', 'public');
            } else {
                $faviconPath = optimizeAndUploadImage($file, 'settings');
            }

            if (!empty($faviconPath)) {
                Setting::set('site_favicon', $faviconPath);
            }
        }

        // Clear all relevant caches so storefront and admin update immediately
        Setting::clearRuntimeCache();
        Cache::forget('all_settings_map_v1');
        Cache::forget('sitemap_xml');
        Cache::forget('sitemap_xml_v2');
        Cache::forget('sitemap_xml_v3');
        Cache::forget('sitemap_xml_v4');
        Cache::forget('global_active_categories_v2');
        Cache::forget('global_active_brands_v2');

        return redirect()->back()->with('success', 'Site settings updated and published successfully.');
    }
}
