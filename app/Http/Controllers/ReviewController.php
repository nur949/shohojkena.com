<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
 public function store(Request $request)
 {
 $request->validate([
 'product_id' => 'required|exists:products,id',
 'rating' => 'required|integer|min:1|max:5',
 'review' => 'nullable|string|max:1000',
 ]);

 $product = Product::findOrFail($request->product_id);

 // Prevent duplicate reviews
 $existing = Review::where('user_id', auth()->id())->where('product_id', $request->product_id)->first();
 if ($existing) {
 return back()->with('error', 'You have already reviewed this product.');
 }

 Review::create([
 'user_id' => auth()->id(),
 'product_id' => $request->product_id,
 'rating' => $request->rating,
 'review' => $request->review,
 'status' => true,
 ]);

 return back()->with('success', 'Thank you for your valuable review!');
 }
}
