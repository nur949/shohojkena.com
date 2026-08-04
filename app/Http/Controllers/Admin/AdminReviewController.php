<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminReviewController extends Controller
{
    /**
     * Display a listing of customer reviews.
     */
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('review', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('product', function ($pq) use ($search) {
                      $pq->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status === 'active' || $request->status === '1');
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new review manually.
     */
    public function create()
    {
        $products = Product::active()->select('id', 'name')->orderBy('name')->get();
        $users = User::select('id', 'name', 'email')->orderBy('name')->take(100)->get();

        return view('admin.reviews.create', compact('products', 'users'));
    }

    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'avatar_url' => 'nullable|url',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:2000',
            'status' => 'nullable|boolean',
        ]);

        // Find or create customer user
        $email = $request->customer_email ?: 'reviewer_' . time() . '_' . rand(100, 999) . '@shohojkena.com';
        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $request->customer_name,
                'email' => $email,
                'password' => bcrypt('password123'),
                'role' => 'customer',
                'status' => true,
            ]);
        } else {
            $user->update(['name' => $request->customer_name]);
        }

        // Handle Avatar upload or URL
        if ($request->hasFile('avatar_file')) {
            $path = optimizeAndUploadImage($request->file('avatar_file'), 'reviews/avatars');
            $user->update(['avatar' => '/storage/' . $path]);
        } elseif ($request->filled('avatar_url')) {
            $user->update(['avatar' => $request->avatar_url]);
        }

        // Create Review
        Review::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => $request->has('status'),
        ]);

        Cache::forget('home_customer_reviews_db_v1');
        Cache::forget('home_customer_reviews_v7');
        Cache::forget('home_customer_reviews_v6');

        return redirect()->route('admin.reviews.index')->with('success', 'Customer Review created successfully.');
    }

    /**
     * Show the form for editing an existing review.
     */
    public function edit(Review $review)
    {
        $review->load(['user', 'product']);
        $products = Product::active()->select('id', 'name')->orderBy('name')->get();

        return view('admin.reviews.edit', compact('review', 'products'));
    }

    /**
     * Update the specified review in storage.
     */
    public function update(Request $request, Review $review)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'avatar_url' => 'nullable|url',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:2000',
            'status' => 'nullable|boolean',
        ]);

        // Update User info & Avatar
        if ($review->user) {
            $userUpdateData = ['name' => $request->customer_name];

            if ($request->hasFile('avatar_file')) {
                $path = optimizeAndUploadImage($request->file('avatar_file'), 'reviews/avatars');
                $userUpdateData['avatar'] = '/storage/' . $path;
            } elseif ($request->filled('avatar_url')) {
                $userUpdateData['avatar'] = $request->avatar_url;
            }

            $review->user->update($userUpdateData);
        }

        // Update Review Record
        $review->update([
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => $request->has('status'),
        ]);

        Cache::forget('home_customer_reviews_db_v1');
        Cache::forget('home_customer_reviews_v7');
        Cache::forget('home_customer_reviews_v6');

        return redirect()->route('admin.reviews.index')->with('success', 'Customer Review updated successfully.');
    }

    /**
     * Toggle status (approved / pending) of a review.
     */
    public function toggleStatus(Review $review)
    {
        $review->update(['status' => !$review->status]);

        Cache::forget('home_customer_reviews_db_v1');
        Cache::forget('home_customer_reviews_v7');
        Cache::forget('home_customer_reviews_v6');

        return redirect()->back()->with('success', 'Review status updated successfully.');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Review $review)
    {
        $review->delete();

        Cache::forget('home_customer_reviews_db_v1');
        Cache::forget('home_customer_reviews_v7');
        Cache::forget('home_customer_reviews_v6');

        return redirect()->route('admin.reviews.index')->with('success', 'Customer Review deleted successfully.');
    }
}
