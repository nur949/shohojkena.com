<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $siteName = getSetting('site_name', 'ShohojKena');
        $products = Product::active()->get();

        if ($products->isEmpty()) {
            $this->command->error('No active products found to associate reviews with.');
            return;
        }

        $rawReviews = [
            ['first' => 'Sanjida', 'last' => 'Toma', 'rating' => 5, 'text' => "I’m extremely satisfied with {$siteName}. They always provide 100% authentic products, and their delivery is impressively fast."],
            ['first' => 'Shilpi', 'last' => 'Akhter', 'rating' => 5, 'text' => "I've always received exceptional service from {$siteName} with the best prices, making it my top choice for all my beauty needs."],
            ['first' => 'Tawsia', 'last' => 'Ramy', 'rating' => 5, 'text' => "{$siteName} is my go-to for exclusive brands and 100% original products that never disappoint."],
            ['first' => 'Nusrat', 'last' => 'Jahan', 'rating' => 5, 'text' => 'Using the Cathy Doll cleansing foam for 2 weeks now and my skin feels so fresh and oil-free all day!'],
            ['first' => 'Farhana', 'last' => 'Ahmed', 'rating' => 5, 'text' => 'Amazing collagen toner! Keeps my skin super hydrated and glowing throughout the day.'],
            ['first' => 'Sharmin', 'last' => 'Sultana', 'rating' => 5, 'text' => '100% original product delivered within 2 days in Dhaka. Super happy with the quality!'],
            ['first' => 'Sabrina', 'last' => 'Haque', 'rating' => 5, 'text' => 'The 24K Gold Soothing Gel is incredible for calming irritated skin after a hot summer day.'],
            ['first' => 'Anika', 'last' => 'Rahman', 'rating' => 5, 'text' => 'Awesome experience shopping here! Authentic products and very friendly customer service.'],
            ['first' => 'Meherun', 'last' => 'Nesa', 'rating' => 5, 'text' => 'My hair fall reduced drastically after using the Zafran hair growth oil. Highly recommended!'],
            ['first' => 'Tanzina', 'last' => 'Chowdhury', 'rating' => 5, 'text' => 'Best sun cream ever! Leaves zero white cast and protects skin perfectly under harsh sunlight.'],
            ['first' => 'Rifa', 'last' => 'Sadia', 'rating' => 5, 'text' => 'The peeling gel removes dead skin so gently! My face feels instant softness after every wash.'],
            ['first' => 'Mitu', 'last' => 'Parveen', 'rating' => 5, 'text' => 'Ordered body cream and soap. Packing was super secure and products are 100% genuine.'],
            ['first' => 'Jannatul', 'last' => 'Ferdous', 'rating' => 5, 'text' => 'Very fast delivery outside Dhaka. Product quality is top notch as expected!'],
            ['first' => 'Samia', 'last' => 'Islam', 'rating' => 5, 'text' => 'The spot out night cream worked wonders for my acne marks. My skin tone looks much clearer now.'],
            ['first' => 'Taskina', 'last' => 'Binte', 'rating' => 5, 'text' => 'Affordable price and fast delivery. I will definitely order my skincare products from here again!'],
            ['first' => 'Rumana', 'last' => 'Yeasmin', 'rating' => 5, 'text' => 'The Kojic acid soap brightened my skin naturally without any harsh feeling.'],
            ['first' => 'Laila', 'last' => 'Arjumand', 'rating' => 5, 'text' => 'Dr. Alvin products are 100% authentic here. Glad I found this trusted store!'],
            ['first' => 'Sadia', 'last' => 'Afrin', 'rating' => 5, 'text' => 'Super soft skin after using the body lotion! Smells divine and moisturizes for long hours.'],
            ['first' => 'Nayeema', 'last' => 'Kabir', 'rating' => 5, 'text' => "Love the gentle facial foam! Cleanses deep without stripping skin's natural moisture."],
            ['first' => 'Fariha', 'last' => 'Tabassum', 'rating' => 5, 'text' => 'Great customer support and fast doorstep delivery. Best beauty shopping store in BD!'],
        ];

        foreach ($rawReviews as $idx => $item) {
            $fullName = $item['first'] . ' ' . $item['last'];
            $email = Str::slug($fullName, '.') . ($idx + 1) . '@shohojkena.com';
            $avatarPath = 'assets/images/testimonial/bd_girls/girl_' . ($idx + 1) . '.jpg';

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $fullName,
                    'password' => Hash::make('password123'),
                    'role' => 'customer',
                    'status' => true,
                    'avatar' => $avatarPath,
                ]
            );

            // Make sure avatar is updated if user existed
            if (empty($user->avatar)) {
                $user->update(['avatar' => $avatarPath]);
            }

            $product = $products[$idx % $products->count()];
            $createdAt = now()->subDays($idx + 1)->subHours(rand(1, 12));

            Review::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                ],
                [
                    'rating' => $item['rating'],
                    'review' => $item['text'],
                    'status' => true,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );
        }

        $this->command->info('20 Customer Reviews successfully seeded into DB!');
    }
}
