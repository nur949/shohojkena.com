<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
 public function index()
 {
 $items = Wishlist::where('user_id', auth()->id())
 ->with('product.images', 'product.brand', 'product.reviews')
 ->get();

 return view('customer.account.wishlist', compact('items'));
 }

 public function toggle(Request $request)
 {
 $request->validate(['product_id' => 'required|exists:products,id']);

 $wishlist = Wishlist::where('user_id', auth()->id())
 ->where('product_id', $request->product_id)
 ->first();

 if ($wishlist) {
 $wishlist->delete();
 return response()->json([
 'success' => true,
 'action' => 'removed',
 'message' => 'Removed from wishlist',
 'count' => wishlistCount(),
 ]);
 }

 Wishlist::create([
 'user_id' => auth()->id(),
 'product_id' => $request->product_id,
 ]);

 return response()->json([
 'success' => true,
 'action' => 'added',
 'message' => 'Added to wishlist',
 'count' => wishlistCount(),
 ]);
 }

 public function remove($id)
 {
 Wishlist::where('user_id', auth()->id())->where('id', $id)->delete();
 if (request()->expectsJson()) {
 return response()->json([
 'success' => true,
 'message' => 'Removed from wishlist.',
 'count' => wishlistCount(),
 ]);
 }
 return back()->with('success', 'Removed from wishlist.');
 }

 public function add($productId)
 {
 $product = Product::findOrFail($productId);

 Wishlist::firstOrCreate([
 'user_id' => auth()->id(),
 'product_id' => $product->id,
 ]);

 return redirect()->route('wishlist.index')->with('success', 'Item added to wishlist.');
 }
}
