<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
 public function index()
 {
 return view('admin.settings.index');
 }

 public function update(Request $request)
 {
 $settings = $request->except(['_token', 'site_logo', 'site_favicon']);
 foreach ($settings as $key => $value) {
 Setting::set($key, $value);
 }

 // Handle Site Logo
 if ($request->hasFile('site_logo')) {
 $request->validate([
 'site_logo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:2048',
 ]);

 // Delete old logo
 $oldLogo = Setting::get('site_logo');
 if ($oldLogo) {
 \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
 }

 $logoPath = optimizeAndUploadImage($request->file('site_logo'), 'settings');
 Setting::set('site_logo', $logoPath);
 }

 // Handle Site Favicon
 if ($request->hasFile('site_favicon')) {
 $request->validate([
 'site_favicon' => 'image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:1024',
 ]);

 // Delete old favicon
 $oldFavicon = Setting::get('site_favicon');
 if ($oldFavicon) {
 \Illuminate\Support\Facades\Storage::disk('public')->delete($oldFavicon);
 }

 $faviconPath = optimizeAndUploadImage($request->file('site_favicon'), 'settings');
 Setting::set('site_favicon', $faviconPath);
 }

 return redirect()->back()->with('success', 'Settings updated successfully.');
 }
}
