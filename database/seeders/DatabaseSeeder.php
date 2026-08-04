<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\Setting;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
 $this->call([
 AdminUserSeeder::class,
 ]);

 // ============ CATEGORIES ============
 $categories = [
 ['name' => 'Skincare', 'desc' => 'Nourishing cleansers, toners, serums, and sunscreens for healthy, glowing skin.'],
 ['name' => 'Makeup', 'desc' => 'Premium cosmetics for lips, eyes, face, and nails to express your unique beauty.'],
 ['name' => 'Hair Care', 'desc' => 'Revitalizing shampoos, conditioners, and tonics for strong, shiny hair.'],
 ['name' => 'Body Care', 'desc' => 'Exfoliating soaps, moisturizing body lotions, and soothing gels.'],
 ['name' => 'Wellness', 'desc' => 'Natural supplements and health formulations to feel your best.'],
 ];

 $categoryIds = [];
 foreach ($categories as $cat) {
 $category = Category::create([
 'name' => $cat['name'],
 'slug' => Str::slug($cat['name']),
 'description' => $cat['desc'],
 'status' => true,
 ]);
 $categoryIds[$cat['name']] = $category->id;
 }

 // ============ SUB CATEGORIES ============
 $subCategories = [
 'Skincare' => ['Cleansers', 'Toners', 'Serums', 'Moisturizers', 'Sunscreens'],
 'Makeup' => ['Lips', 'Eyes', 'Face', 'Nails'],
 'Hair Care' => ['Shampoo', 'Conditioner', 'Hair Tonic', 'Treatments'],
 'Body Care' => ['Soaps & Scrubs', 'Body Lotions', 'Soothing Gels'],
 'Wellness' => ['Health Supplements', 'Weight Loss'],
 ];

 $subCatIds = [];
 foreach ($subCategories as $catName => $subs) {
 foreach ($subs as $subName) {
 $sub = SubCategory::create([
 'name' => $subName,
 'slug' => Str::slug($subName),
 'category_id' => $categoryIds[$catName],
 'status' => true,
 ]);
 $subCatIds[$catName][$subName] = $sub->id;
 }
 }

 // ============ BRANDS ============
 $brands = [
 'Yannameiji', 'Cathy Doll', 'OSUFI', 'Christian Dean', 'FAIRY',
 'Dr. Alvin', 'LEGEND', 'ORIKO', 'Dr. Biswas', 'DRMEINAIER',
 'HOODIA', 'Baby Bright', 'L\'Oréal', 'MAC', 'CeraVe', 'The Ordinary'
 ];
 $brandIds = [];
 foreach ($brands as $brandName) {
 $brand = Brand::create([
 'name' => $brandName,
 'slug' => Str::slug($brandName),
 'description' => 'Premium beauty products by ' . $brandName,
 'status' => true,
 ]);
 $brandIds[$brandName] = $brand->id;
 }

 // ============ PRODUCTS ============
 $products = [
 [
 'name' => 'Yannameiji Pomegranate Peeling Gel (250g)',
 'brand' => 'Yannameiji',
 'category' => 'Skincare',
 'sub_category' => 'Cleansers',
 'price' => 450,
 'discount' => 380,
 'featured' => true, 'new' => true, 'best' => false,
 'short_desc' => 'Gentle brightening exfoliating gel enriched with pomegranate extract. Removes dead skin cells, controls sebum, and shrinks pores.',
 'full_desc' => 'Yannameiji Pomegranate Peeling Gel is a highly effective, gentle facial exfoliator designed to restore your skin\'s natural radiance. Infused with natural pomegranate extract rich in antioxidants, it works to lift away dead skin cells, control excess sebum, and target stubborn blackheads. Perfect for regular use, this gel helps minimize the appearance of pores, brightens uneven skin tone, and leaves the skin feeling clean, smooth, and refreshed.',
 'ingredients' => 'Aqua, Glycerin, Pomegranate Fruit Extract, Hyaluronic Acid, Carbomer, Propylene Glycol, Centella Asiatica Extract, Salicylic Acid, Phenoxyethanol.',
 'usage' => 'Apply a small amount to clean, dry skin. Gently massage in circular motions for 1-2 minutes until small particles appear, then rinse thoroughly with warm water. Use 2-3 times a week.',
 'images' => ['yannameiji-pomegranate-peeling-gel.jpeg']
 ],
 [
 'name' => 'Cathy Doll Acne Oil Control Cleansing Foam (150ml)',
 'brand' => 'Cathy Doll',
 'category' => 'Skincare',
 'sub_category' => 'Cleansers',
 'price' => 490,
 'discount' => 420,
 'featured' => false, 'new' => true, 'best' => true,
 'short_desc' => 'SLS & Paraben-free cleansing foam infused with Tea Tree, Witch Hazel, and Cica. Controls oil, prevents acne, and tightens pores.',
 'full_desc' => 'Cathy Doll Acne Oil Control Cleansing Foam is a dermatologically tested, gentle face wash formulated specifically for oily, acne-prone skin. It is 100% free from SLS and parabens, ensuring a deep cleanse without stripping the skin\'s natural moisture. Powered by Tea Tree Oil, Witch Hazel, and Cica (Centella Asiatica), it effectively controls excess sebum production, prevents future breakouts, soothes irritation, and tightens dilated pores for a smooth, matte finish.',
 'ingredients' => 'Water, Glycerin, Stearic Acid, Myristic Acid, Tea Tree Leaf Oil, Witch Hazel Extract, Centella Asiatica (Cica) Extract, Salicylic Acid, Potassium Hydroxide, Lauric Acid.',
 'usage' => 'Squeeze a small amount of foam onto wet palms, rub to create a lather, gently massage over wet face, and rinse thoroughly with water. Use daily, morning and evening.',
 'images' => ['cathy-doll-acne-foam.jpeg']
 ],
 [
 'name' => 'OSUFI Collagen Moisturizing Brightening Firming Essence Toner',
 'brand' => 'OSUFI',
 'category' => 'Skincare',
 'sub_category' => 'Toners',
 'price' => 750,
 'discount' => 650,
 'featured' => true, 'new' => true, 'best' => true,
 'short_desc' => 'Premium firming and hydrating essence toner enriched with active collagen to improve elasticity and brighten the skin.',
 'full_desc' => 'OSUFI Collagen Moisturizing Brightening Firming Essence Toner is a luxurious skincare treatment that acts as both an essence and a toner. Enriched with high-concentration hydrolyzed collagen, it penetrates deep into the skin layers to restore elasticity, firm sagging skin, and lock in moisture. It also contains brightening active ingredients that fade dark spots, even out complexion, and leave your skin feeling plump, hydrated, and youthful.',
 'ingredients' => 'Hydrolyzed Collagen, Glycerin, Niacinamide, Hyaluronic Acid, Butylene Glycol, Allantoin, Panthenol, Licorice Root Extract, Ethylhexylglycerin.',
 'usage' => 'After cleansing, pour an appropriate amount onto a cotton pad or directly onto your palms. Gently pat onto your face and neck until fully absorbed. Use daily.',
 'images' => ['osufi-collagen-toner.jpeg']
 ],
 [
 'name' => 'Christian Dean Secret Tone-up Sun Cream (70ml)',
 'brand' => 'Christian Dean',
 'category' => 'Skincare',
 'sub_category' => 'Sunscreens',
 'price' => 680,
 'discount' => 580,
 'featured' => false, 'new' => true, 'best' => false,
 'short_desc' => 'Dual-action sunscreen offering SPF 50+ / PA+++ protection with an instant natural tone-up and makeup base effect.',
 'full_desc' => 'Christian Dean Secret Tone-up Sun Cream is a multi-functional daily sunscreen that protects your skin from harmful UVA and UVB rays while enhancing your complexion. With high-level SPF 50+ / PA+++ protection, it prevents sunburn and premature aging. The lightweight, non-greasy formula provides an instant, natural tone-up effect, brightening dull skin and acting as a perfect primer/makeup base.',
 'ingredients' => 'Water, Ethylhexyl Methoxycinnamate, Zinc Oxide, Titanium Dioxide, Niacinamide, Adenosine, Aloe Barbadensis Leaf Extract, Centella Asiatica Extract, Tocopheryl Acetate.',
 'usage' => 'Apply evenly onto face, neck, and exposed skin as the final step of your morning skincare routine. Reapply every 2 hours during prolonged sun exposure.',
 'images' => ['christian-dean-tone-up-sun-cream.jpeg']
 ],
 [
 'name' => 'FAIRY Coffee Greentea Coconut Oil Scrub Gluta Soap',
 'brand' => 'FAIRY',
 'category' => 'Body Care',
 'sub_category' => 'Soaps & Scrubs',
 'price' => 180,
 'discount' => 140,
 'featured' => false, 'new' => true, 'best' => true,
 'short_desc' => 'Natural exfoliating scrub soap made with organic coffee grounds, green tea, coconut oil, and glutathione to brighten skin.',
 'full_desc' => 'FAIRY Coffee Greentea Coconut Oil Scrub Gluta Soap is a premium body care soap formulated to exfoliate and brighten your skin naturally. It combines the detoxifying power of coffee grounds and green tea with the deep hydration of coconut oil and the skin-lightening benefits of glutathione. It gently buffs away dead skin cells, reduces body acne, smooths out rough skin (like elbows and knees), and leaves your skin soft, bright, and smelling like fresh coffee.',
 'ingredients' => 'Coconut Oil, Coffee Arabica Seed Powder, Green Tea Leaf Extract, Glutathione, Vitamin C, Vitamin E, Glycerin, Sodium Hydroxide, Fragrance.',
 'usage' => 'Wet the soap to create a lather, gently massage the soap bar directly onto your body, focusing on rough areas, then rinse off thoroughly with water.',
 'images' => ['fairy-coffee-scrub-soap.jpeg']
 ],
 [
 'name' => 'Dr. Alvin Kojic Acid Soap',
 'brand' => 'Dr. Alvin',
 'category' => 'Body Care',
 'sub_category' => 'Soaps & Scrubs',
 'price' => 290,
 'discount' => 240,
 'featured' => true, 'new' => true, 'best' => true,
 'short_desc' => 'Professional skin whitening soap that gently exfoliates, fades dark spots, and brightens skin in as early as 3 days.',
 'full_desc' => 'Dr. Alvin Kojic Acid Soap is a professional-grade skin care formula widely acclaimed for its powerful skin-lightening capabilities. Infused with pure Kojic Acid, it gently exfoliates the skin, unclogs pores, and fades dark spots, hyperpigmentation, sun damage, and acne scars. It helps even out skin tone and reveals a brighter, younger-looking complexion with visible results in as early as 3 days of regular use.',
 'ingredients' => 'Cocos Nucifera (Coconut) Oil, Water, Sodium Hydroxide, Kojic Acid, Glycerin, Sodium Lactate, Fragrance, Tetrasodium EDTA, Orange Color CI 15510.',
 'usage' => 'Lather the soap and apply to wet skin. Gently massage for 30 seconds to 1 minute (start with less time for sensitive skin), then rinse thoroughly. Use twice daily.',
 'images' => ['dr-alvin-kojic-acid-soap.jpeg']
 ],
 [
 'name' => 'LEGEND Hair Tonic Extra',
 'brand' => 'LEGEND',
 'category' => 'Hair Care',
 'sub_category' => 'Hair Tonic',
 'price' => 450,
 'discount' => 390,
 'featured' => false, 'new' => true, 'best' => false,
 'short_desc' => 'Extra-strength hair tonic formulated to reduce hair fall, nourish hair roots, and promote healthy new hair growth.',
 'full_desc' => 'LEGEND Hair Tonic Extra is an intensive hair care treatment designed to combat hair thinning and hair fall. Formulated with natural botanical extracts and hair-strengthening vitamins, it penetrates deep into the scalp to nourish hair follicles, reinforce hair roots, and stimulate healthy new hair growth. Regular application revitalizes the scalp, prevents dandruff, and makes your hair thicker, stronger, and more resilient.',
 'ingredients' => 'Water, Alcohol Denat., Ginseng Extract, Panthenol (Vitamin B5), Biotin, Salicylic Acid, Menthol, PEG-40 Hydrogenated Castor Oil, Fragrance.',
 'usage' => 'Spray an adequate amount of tonic directly onto a clean scalp after washing. Massage gently with your fingertips for 1-2 minutes to aid absorption. Do not rinse out.',
 'images' => ['legend-hair-tonic-extra.jpeg']
 ],
 [
 'name' => 'ORIKO Gluta Collagen Whitening & Moisturizing Body Cream',
 'brand' => 'ORIKO',
 'category' => 'Body Care',
 'sub_category' => 'Body Lotions',
 'price' => 580,
 'discount' => 490,
 'featured' => true, 'new' => true, 'best' => true,
 'short_desc' => 'Advanced active whitening formula with Gluta and Collagen. Brightens skin up to 10x and provides 24-hour hydration.',
 'full_desc' => 'ORIKO Gluta Collagen Whitening & Moisturizing Body Cream is a premium body cream designed for intensive skin brightening and hydration. Packed with an active whitening formula containing Glutathione and Collagen, it helps tone up the skin, fade dark spots, and repair dry skin. The X10 Bright Up formula delivers visible fairness, boosts skin elasticity, and provides 24-hour moisture lock, giving you a smooth, soft, and radiant body complexion.',
 'ingredients' => 'Aqua, Glutathione, Hydrolyzed Collagen, Niacinamide, Glycerin, Mineral Oil, Shea Butter, Glyceryl Stearate, Vitamin E, Fragrance.',
 'usage' => 'Smooth an ample amount of cream all over your body, focusing on dry and dark areas (elbows, knees, neck). Use twice daily, best applied after bath.',
 'images' => [
 'oriko-gluta-collagen-1.jpeg',
 'oriko-gluta-collagen-2.jpeg',
 'oriko-gluta-collagen-3.jpeg',
 'oriko-gluta-collagen-4.jpeg'
 ]
 ],
 [
 'name' => 'Dr. Biswas Good Health Capsules (50 Capsules)',
 'brand' => 'Dr. Biswas',
 'category' => 'Wellness',
 'sub_category' => 'Health Supplements',
 'price' => 250,
 'discount' => 190,
 'featured' => false, 'new' => true, 'best' => true,
 'short_desc' => 'Famous safe Ayurvedic medicine to boost appetite, build muscles, improve liver health, and aid in healthy weight gain.',
 'full_desc' => 'Dr. Biswas Good Health Capsules are a highly popular, safe Ayurvedic medicine formulated to support overall health, strength, and physical development. Made from 100% natural herbs, these capsules stimulate appetite, improve digestion, and enhance nutrient absorption, helping you gain healthy weight naturally. It also detoxifies the liver, boosts immunity, and increases energy levels, making it ideal for individuals looking to overcome weakness and gain mass safely.',
 'ingredients' => 'Ashwagandha, Anantamul, Draksha, Brahmi, Satavari, Yashtimadhu, Sankhapuspi, Gokshura, Amalaki, Haritaki.',
 'usage' => 'Take 1 capsule twice daily after meals, or as directed by a healthcare professional.',
 'images' => ['dr-biswas-good-health-capsules.jpeg']
 ],
 [
 'name' => 'DRMEINAIER 24K Gold 99% Soothing Gel (300ml)',
 'brand' => 'DRMEINAIER',
 'category' => 'Body Care',
 'sub_category' => 'Soothing Gels',
 'price' => 380,
 'discount' => 320,
 'featured' => true, 'new' => true, 'best' => true,
 'short_desc' => 'Multi-purpose soothing gel infused with 24K gold and 6 peptides. Rejuvenates skin, fights wrinkles, and provides deep hydration.',
 'full_desc' => 'DRMEINAIER 24K Gold 99% Soothing Gel is a versatile, lightweight gel that delivers instant hydration and anti-aging benefits. Infused with natural 24K gold flakes and 6 powerful peptides, it stimulates collagen production, improves skin elasticity, and reduces fine lines. Perfect as a face moisturizer, body lotion, after-shave gel, hair treatment, makeup primer, or hydrating sleeping mask. Absorbs quickly without any sticky residue.',
 'ingredients' => 'Water, Glycerin, Gold (24K), Oligopeptide-1, Oligopeptide-2, Hexapeptide-11, Acetyl Hexapeptide-8, Sodium Hyaluronate, Carbomer, Phenoxyethanol.',
 'usage' => 'Apply a generous amount to clean face, body, or hair. Massage gently until absorbed. For an extra cooling effect, store the tub in the refrigerator.',
 'images' => [
 'drmeinaier-24k-gold-soothing-gel-1.jpeg',
 'drmeinaier-24k-gold-soothing-gel-2.jpeg'
 ]
 ],
 [
 'name' => 'HOODIA SLIM Weight Loss Formula',
 'brand' => 'HOODIA',
 'category' => 'Wellness',
 'sub_category' => 'Weight Loss',
 'price' => 950,
 'discount' => 850,
 'featured' => false, 'new' => true, 'best' => false,
 'short_desc' => 'Natural dietary supplement containing Hoodia Gordonii (P57) extract to suppress appetite, boost metabolism, and aid weight loss.',
 'full_desc' => 'HOODIA SLIM Weight Loss Formula is a premium, natural dietary supplement engineered to support your weight loss journey. Powered by pure Hoodia Gordonii extract (containing the active molecule P57), it naturally suppresses appetite and curbs cravings. It boosts your metabolism, increases calorie burning, and raises energy levels without jittery side effects, helping you achieve a slim and healthy body safely.',
 'ingredients' => 'Hoodia Gordonii (Cactus) Extract (P57), Green Tea Extract, Garcinia Cambogia, L-Carnitine, Gelatin Capsule.',
 'usage' => 'Take 1 capsule daily, 30 minutes before breakfast or lunch, with a full glass of water. Drink plenty of water throughout the day.',
 'images' => ['hoodia-slim-weight-loss.jpeg']
 ],
 [
 'name' => 'Baby Bright AHA & Gluta Whitening Facial Foam (120g)',
 'brand' => 'Baby Bright',
 'category' => 'Skincare',
 'sub_category' => 'Cleansers',
 'price' => 450,
 'discount' => 380,
 'featured' => true, 'new' => true, 'best' => false,
 'short_desc' => 'Gentle exfoliating facial foam enriched with Pearl Extract, AHA, Glutathione, Niacinamide, and Vitamin C for glowing skin.',
 'full_desc' => 'Baby Bright AHA & Gluta Whitening Facial Foam is a gentle, deep-cleansing face wash formulated to exfoliate and illuminate dull skin. It is enriched with Pearl Extract, Alpha Hydroxy Acids (AHA), Glutathione, Niacinamide, and Vitamin C. This powerful combination washes away impurities, gently dissolves dead skin cells, fades dark spots, controls sebum, and restores your skin\'s natural, radiant glow.',
 'ingredients' => 'Water, Glycerin, Stearic Acid, AHA (Glycolic Acid), Pearl Extract, Glutathione, Niacinamide (Vitamin B3), Tranexamic Acid, Vitamin C, Lauric Acid.',
 'usage' => 'Squeeze a suitable amount of foam, lather with water, gently massage over wet face in circles, and rinse off thoroughly. Use daily, morning and evening.',
 'images' => ['baby-bright-aha-gluta-foam.jpeg']
 ]
 ];

 foreach ($products as $index => $p) {
 $product = Product::create([
 'name' => $p['name'],
 'slug' => Str::slug($p['name']),
 'sku' => 'SHK' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
 'product_code' => 'P' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
 'brand_id' => $brandIds[$p['brand']],
 'category_id' => $categoryIds[$p['category']],
 'sub_category_id' => $subCatIds[$p['category']][$p['sub_category']],
 'price' => $p['price'],
 'discount_price' => $p['discount'],
 'stock_quantity' => rand(30, 80),
 'short_description' => $p['short_desc'],
 'full_description' => $p['full_desc'],
 'ingredients' => $p['ingredients'],
 'usage_instructions' => $p['usage'],
 'video_url' => null,
 'is_featured' => $p['featured'],
 'is_new_arrival' => $p['new'],
 'is_best_selling' => $p['best'],
 'status' => true,
 'seo_title' => $p['name'] . ' - Buy Online | ShohojKena',
 'meta_description' => 'Purchase original ' . $p['name'] . ' online in Bangladesh at the best price. Fast delivery, 100% authentic products guaranteed.',
 ]);

 // Scan directory for matching images dynamically (finds up to 4 images)
 $slug = Str::slug($p['name']);
 $imageFiles = glob(storage_path('app/public/products/' . $slug . '-*.*'));
 
 if (!empty($imageFiles)) {
 // Sort them alphabetically so -1 is primary
 sort($imageFiles);
 foreach ($imageFiles as $imgIndex => $fullPath) {
 $filename = basename($fullPath);
 ProductImage::create([
 'product_id' => $product->id,
 'image_path' => '/storage/products/' . $filename,
 'is_primary' => $imgIndex === 0,
 ]);
 }
 } else {
 // Fallback to placeholder if none found
 ProductImage::create([
 'product_id' => $product->id,
 'image_path' => '/storage/products/' . $slug . '-1.webp',
 'is_primary' => true,
 ]);
 }
 }

 // ============ REVIEWS ============
 $sampleReviews = [
 ['Absolutely love this! The quality is amazing.', 5],
 ['Best purchase I\'ve made this year!', 5],
 ['Great product, highly recommend.', 4],
 ['Good quality but a bit pricey.', 4],
 ['Works wonders, will buy again.', 5],
 ];
 $customerUser = User::where('is_admin', false)->first();
 $customerId = $customerUser ? $customerUser->id : 2;

 $allProducts = Product::all();
 foreach ($allProducts as $product) {
 $reviewCount = rand(1, 3);
 for ($i = 0; $i < $reviewCount; $i++) {
 $review = $sampleReviews[array_rand($sampleReviews)];
 Review::create([
 'user_id' => $customerId,
 'product_id' => $product->id,
 'rating' => $review[1],
 'review' => $review[0],
 'status' => true,
 ]);
 }
 }

 // ============ COUPONS ============
 Coupon::create([
 'code' => 'WELCOME10', 'type' => 'percent', 'value' => 10,
 'min_order_amount' => 1000, 'max_uses' => 100, 'used_count' => 0,
 'expires_at' => now()->addMonths(3), 'status' => true,
 ]);
 Coupon::create([
 'code' => 'BEAUTY15', 'type' => 'percent', 'value' => 15,
 'min_order_amount' => 1500, 'max_uses' => 50, 'used_count' => 0,
 'expires_at' => now()->addMonths(2), 'status' => true,
 ]);

 // ============ BANNERS ============
 Banner::create([
 'title' => 'Glowing Skin Campaigns', 'image' => 'https://picsum.photos/seed/beautybanner1/1600/500',
 'link' => '/category/skincare', 'position' => 'hero', 'sort_order' => 1, 'status' => true,
 ]);
 Banner::create([
 'title' => 'Premium Makeup Collection', 'image' => 'https://picsum.photos/seed/beautybanner2/1600/500',
 'link' => '/category/makeup', 'position' => 'hero', 'sort_order' => 2, 'status' => true,
 ]);
 Banner::create([
 'title' => 'Intensive Hair Care Solutions', 'image' => 'https://picsum.photos/seed/beautybanner3/1600/500',
 'link' => '/category/hair-care', 'position' => 'hero', 'sort_order' => 3, 'status' => true,
 ]);

 // ============ SETTINGS ============
 $settings = [
 'site_name' => 'ShohojKena', 'site_tagline' => 'Your Ultimate Beauty & Skincare Destination',
 'site_email' => 'hello@shohojkena.com', 'site_phone' => '+8801739391331',
 'site_address' => 'Road no 13, Bank town, Savar, Dhaka, Bangladesh',
 'facebook_url' => 'https://facebook.com', 'instagram_url' => 'https://instagram.com',
 'twitter_url' => 'https://twitter.com', 'youtube_url' => 'https://youtube.com',
 'whatsapp_number' => '8801739391331', 'messenger_url' => 'https://m.me/shohojkena',
 'shipping_charge_inside' => '60', 'shipping_charge_outside' => '120',
 'free_shipping_above' => '3000', 'currency_symbol' => 'Tk ',
 'footer_text' => '© 2026 ShohojKena. All rights reserved.',
 ];
 foreach ($settings as $key => $value) {
 Setting::create(['key' => $key, 'value' => $value]);
 }
 }
}
