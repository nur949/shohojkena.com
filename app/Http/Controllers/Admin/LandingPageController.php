<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LandingPageController extends Controller
{
 public function index()
 {
 $landingPages = LandingPage::with('product')->latest()->get();
 return view('admin.landing_pages.index', compact('landingPages'));
 }

 public function create()
 {
 $products = Product::active()->get();
 return view('admin.landing_pages.create', compact('products'));
 }

 public function store(Request $request)
 {
 $request->validate([
 'title' => 'required|string|max:255',
 'slug' => 'required|string|max:255|unique:landing_pages,slug',
 'product_id' => 'required|exists:products,id',
 'subtitle' => 'nullable|string|max:255',
 'description' => 'nullable|string',
 'video_url' => 'nullable|string',
 'theme_color' => 'required|string|max:7',
 'fb_pixel_id' => 'nullable|string|max:50',
 'tiktok_pixel_id' => 'nullable|string|max:50',
 'shipping_inside_charge' => 'nullable|numeric|min:0',
 'shipping_outside_charge' => 'nullable|numeric|min:0',
 'custom_price' => 'nullable|numeric|min:0',
 'custom_discount_price' => 'nullable|numeric|min:0',
 'alert_text' => 'nullable|string|max:255',
 'show_countdown' => 'boolean',
 'countdown_datetime' => 'nullable|required_if:show_countdown,1|date',
 'status' => 'boolean',
 'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
 'gallery_images' => 'nullable|array',
 'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
 ]);

 $data = $request->except(['banner', 'gallery_images', 'features', 'faqs', 'reviews', 'recent_purchases']);
 $data['slug'] = Str::slug($request->slug);
 $data['show_countdown'] = $request->has('show_countdown');
 $data['status'] = $request->has('status');

 // Handle Banner Upload
 if ($request->hasFile('banner')) {
 $path = optimizeAndUploadImage($request->file('banner'), 'landing_pages');
 $data['banner'] = '/storage/' . $path;
 }

 // Handle Gallery Uploads
 $gallery = [];
 if ($request->hasFile('gallery_images')) {
 foreach ($request->file('gallery_images') as $img) {
 if ($img->isValid()) {
 $path = optimizeAndUploadImage($img, 'landing_pages');
 $gallery[] = '/storage/' . $path;
 }
 }
 }
 $data['images'] = $gallery;

 // Process Features
 $features = [];
 if ($request->has('features')) {
 foreach ($request->input('features') as $index => $feature) {
 if (!empty($feature['title'])) {
 $featureImgPath = null;
 if ($request->hasFile("features.$index.image")) {
 $fImg = $request->file("features.$index.image");
 if ($fImg->isValid()) {
 $path = optimizeAndUploadImage($fImg, 'landing_pages/features');
 $featureImgPath = '/storage/' . $path;
 }
 }
 $features[] = [
 'title' => $feature['title'],
 'desc' => $feature['desc'] ?? '',
 'image' => $featureImgPath ?? ($feature['existing_image'] ?? null),
 ];
 }
 }
 }
 $data['features'] = $features;

 // Process FAQs
 $faqs = [];
 if ($request->has('faqs')) {
 foreach ($request->input('faqs') as $faq) {
 if (!empty($faq['q']) && !empty($faq['a'])) {
 $faqs[] = [
 'q' => $faq['q'],
 'a' => $faq['a'],
 ];
 }
 }
 }
 $data['faqs'] = $faqs;

 // Process Reviews
 $reviews = [];
 if ($request->has('reviews')) {
 foreach ($request->input('reviews') as $index => $review) {
 if (!empty($review['name'])) {
 $avatarPath = null;
 if ($request->hasFile("reviews.$index.avatar")) {
 $avatar = $request->file("reviews.$index.avatar");
 if ($avatar->isValid()) {
 $path = optimizeAndUploadImage($avatar, 'landing_pages/reviews');
 $avatarPath = '/storage/' . $path;
 }
 }
 $reviews[] = [
 'name' => $review['name'],
 'rating' => (int)($review['rating'] ?? 5),
 'comment' => $review['comment'] ?? '',
 'avatar' => $avatarPath ?? ($review['existing_avatar'] ?? null),
 ];
 }
 }
 }
 $data['reviews'] = $reviews;

 // Process Recent Purchases
 $recent = [];
 if ($request->has('recent_purchases')) {
 foreach ($request->input('recent_purchases') as $purchase) {
 if (!empty($purchase['name'])) {
 $recent[] = [
 'name' => $purchase['name'],
 'location' => $purchase['location'] ?? 'Dhaka',
 'time' => $purchase['time'] ?? '2 mins ago',
 ];
 }
 }
 }
 $data['recent_purchases'] = $recent;

 // SEO Meta defaults
 $data['meta_title'] = $request->meta_title ?? $request->title;
 $data['meta_description'] = $request->meta_description ?? Str::limit(strip_tags($request->description), 160);

 LandingPage::create($data);

 return redirect()->route('admin.landing_pages.index')->with('success', 'Landing page created successfully.');
 }

 public function edit(LandingPage $landingPage)
 {
 $products = Product::active()->get();
 return view('admin.landing_pages.edit', compact('landingPage', 'products'));
 }

 public function update(Request $request, LandingPage $landingPage)
 {
 $request->validate([
 'title' => 'required|string|max:255',
 'slug' => 'required|string|max:255|unique:landing_pages,slug,' . $landingPage->id,
 'product_id' => 'required|exists:products,id',
 'subtitle' => 'nullable|string|max:255',
 'description' => 'nullable|string',
 'video_url' => 'nullable|string',
 'theme_color' => 'required|string|max:7',
 'fb_pixel_id' => 'nullable|string|max:50',
 'tiktok_pixel_id' => 'nullable|string|max:50',
 'shipping_inside_charge' => 'nullable|numeric|min:0',
 'shipping_outside_charge' => 'nullable|numeric|min:0',
 'custom_price' => 'nullable|numeric|min:0',
 'custom_discount_price' => 'nullable|numeric|min:0',
 'alert_text' => 'nullable|string|max:255',
 'show_countdown' => 'boolean',
 'countdown_datetime' => 'nullable|required_if:show_countdown,1|date',
 'status' => 'boolean',
 'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
 'gallery_images' => 'nullable|array',
 'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
 ]);

 $data = $request->except(['banner', 'gallery_images', 'features', 'faqs', 'reviews', 'recent_purchases']);
 $data['slug'] = Str::slug($request->slug);
 $data['show_countdown'] = $request->has('show_countdown');
 $data['status'] = $request->has('status');

 // Handle Banner Upload
 if ($request->hasFile('banner')) {
 $path = optimizeAndUploadImage($request->file('banner'), 'landing_pages');
 $data['banner'] = '/storage/' . $path;
 }

 // Handle Gallery Uploads
 $gallery = $landingPage->images ?? [];
 if ($request->hasFile('gallery_images')) {
 foreach ($request->file('gallery_images') as $img) {
 if ($img->isValid()) {
 $path = optimizeAndUploadImage($img, 'landing_pages');
 $gallery[] = '/storage/' . $path;
 }
 }
 }
 $data['images'] = $gallery;

 // Process Features
 $features = [];
 if ($request->has('features')) {
 foreach ($request->input('features') as $index => $feature) {
 if (!empty($feature['title'])) {
 $featureImgPath = null;
 if ($request->hasFile("features.$index.image")) {
 $fImg = $request->file("features.$index.image");
 if ($fImg->isValid()) {
 $path = optimizeAndUploadImage($fImg, 'landing_pages/features');
 $featureImgPath = '/storage/' . $path;
 }
 }
 $features[] = [
 'title' => $feature['title'],
 'desc' => $feature['desc'] ?? '',
 'image' => $featureImgPath ?? ($feature['existing_image'] ?? null),
 ];
 }
 }
 }
 $data['features'] = $features;

 // Process FAQs
 $faqs = [];
 if ($request->has('faqs')) {
 foreach ($request->input('faqs') as $faq) {
 if (!empty($faq['q']) && !empty($faq['a'])) {
 $faqs[] = [
 'q' => $faq['q'],
 'a' => $faq['a'],
 ];
 }
 }
 }
 $data['faqs'] = $faqs;

 // Process Reviews
 $reviews = [];
 if ($request->has('reviews')) {
 foreach ($request->input('reviews') as $index => $review) {
 if (!empty($review['name'])) {
 $avatarPath = null;
 if ($request->hasFile("reviews.$index.avatar")) {
 $avatar = $request->file("reviews.$index.avatar");
 if ($avatar->isValid()) {
 $path = optimizeAndUploadImage($avatar, 'landing_pages/reviews');
 $avatarPath = '/storage/' . $path;
 }
 }
 $reviews[] = [
 'name' => $review['name'],
 'rating' => (int)($review['rating'] ?? 5),
 'comment' => $review['comment'] ?? '',
 'avatar' => $avatarPath ?? ($review['existing_avatar'] ?? null),
 ];
 }
 }
 }
 $data['reviews'] = $reviews;

 // Process Recent Purchases
 $recent = [];
 if ($request->has('recent_purchases')) {
 foreach ($request->input('recent_purchases') as $purchase) {
 if (!empty($purchase['name'])) {
 $recent[] = [
 'name' => $purchase['name'],
 'location' => $purchase['location'] ?? 'Dhaka',
 'time' => $purchase['time'] ?? '2 mins ago',
 ];
 }
 }
 }
 $data['recent_purchases'] = $recent;

 // SEO Meta defaults
 $data['meta_title'] = $request->meta_title ?? $request->title;
 $data['meta_description'] = $request->meta_description ?? Str::limit(strip_tags($request->description), 160);

 $landingPage->update($data);

 return redirect()->route('admin.landing_pages.index')->with('success', 'Landing page updated successfully.');
 }

 public function destroy(LandingPage $landingPage)
 {
 $landingPage->delete();
 return redirect()->route('admin.landing_pages.index')->with('success', 'Landing page deleted successfully.');
 }
}
