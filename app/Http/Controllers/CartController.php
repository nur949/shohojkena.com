<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
 public function index()
 {
 if (auth()->check()) {
 $cartItems = Cart::where('user_id', auth()->id())->with('product.images', 'product.brand')->get();
 } else {
 $sessionCart = session('cart', []);
 $cartItems = collect();
 if (!empty($sessionCart)) {
 $products = Product::whereIn('id', array_keys($sessionCart))->with('images', 'brand')->get()->keyBy('id');
 foreach ($sessionCart as $productId => $quantity) {
 if (isset($products[$productId])) {
 $cartItem = new Cart([
 'product_id' => $productId,
 'quantity' => $quantity,
 ]);
 $cartItem->id = $productId;
 $cartItem->setRelation('product', $products[$productId]);
 $cartItems->push($cartItem);
 }
 }
 }
 }

 $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);

 $discount = 0;
 $appliedCoupon = session('coupon');
 if ($appliedCoupon) {
 $discount = $this->calculateDiscount($appliedCoupon, $subtotal);
 }

 $shipping = $this->calculateShipping($subtotal - $discount);
 $total = $subtotal - $discount + $shipping;

 return view('customer.cart.index', compact('cartItems', 'subtotal', 'discount', 'shipping', 'total'));
 }

 public function add(Request $request)
 {
 $request->validate([
 'product_id' => 'required|exists:products,id',
 'quantity' => 'nullable|integer|min:1',
 ]);

 $product = Product::findOrFail($request->product_id);

 if ($product->stock_quantity < 1) {
 return response()->json(['success' => false, 'message' => 'Product is out of stock.'], 400);
 }

 $requestedQty = $request->quantity ?? 1;

 if (auth()->check()) {
 $cart = Cart::where('user_id', auth()->id())
 ->where('product_id', $request->product_id)
 ->first();

 $currentQty = $cart?->quantity ?? 0;

 if (($currentQty + $requestedQty) > $product->stock_quantity) {
 return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
 }

 if ($cart) {
 $cart->increment('quantity', $requestedQty);
 } else {
 Cart::create([
 'user_id' => auth()->id(),
 'product_id' => $request->product_id,
 'quantity' => $requestedQty,
 ]);
 }
 } else {
 $cart = session('cart', []);
 $currentQty = $cart[$request->product_id] ?? 0;

 if (($currentQty + $requestedQty) > $product->stock_quantity) {
 return response()->json(['success' => false, 'message' => 'Cannot add more than available stock.'], 400);
 }

 $cart[$request->product_id] = $currentQty + $requestedQty;
 session(['cart' => $cart]);
 }

 return response()->json([
 'success' => true,
 'message' => 'Product added to cart!',
 'cart_count' => cartCount(),
 'drawer_html' => $this->renderDrawerHtml(),
 ]);
 }

    public function addCombo(Request $request)
    {
        $productIds = $request->input('product_ids', []);
        if (empty($productIds) && $request->has('product_id')) {
            $productIds = [$request->input('product_id')];
        }

        if (empty($productIds)) {
            return response()->json(['success' => false, 'message' => 'No products specified.'], 400);
        }

        $addedCount = 0;
        $outOfStockNames = [];

        if (auth()->check()) {
            $userId = auth()->id();
            foreach ($productIds as $productId) {
                $product = Product::find($productId);
                if (!$product || $product->stock_quantity < 1) {
                    if ($product) {
                        $outOfStockNames[] = $product->name;
                    }
                    continue;
                }

                $cart = Cart::where('user_id', $userId)->where('product_id', $productId)->first();
                $currentQty = $cart?->quantity ?? 0;

                if (($currentQty + 1) > $product->stock_quantity) {
                    $outOfStockNames[] = $product->name;
                    continue;
                }

                if ($cart) {
                    $cart->increment('quantity', 1);
                } else {
                    Cart::create([
                        'user_id' => $userId,
                        'product_id' => $productId,
                        'quantity' => 1,
                    ]);
                }
                $addedCount++;
            }
        } else {
            $cart = session('cart', []);
            foreach ($productIds as $productId) {
                $product = Product::find($productId);
                if (!$product || $product->stock_quantity < 1) {
                    if ($product) {
                        $outOfStockNames[] = $product->name;
                    }
                    continue;
                }

                $currentQty = $cart[$productId] ?? 0;
                if (($currentQty + 1) > $product->stock_quantity) {
                    $outOfStockNames[] = $product->name;
                    continue;
                }

                $cart[$productId] = $currentQty + 1;
                $addedCount++;
            }
            session(['cart' => $cart]);
        }

        if ($addedCount === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Selected combo items are currently out of stock.',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Combo offer added to your cart!',
            'cart_count' => cartCount(),
            'drawer_html' => $this->renderDrawerHtml(),
            'out_of_stock' => $outOfStockNames,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())
                ->where(function($q) use ($id) {
                    $q->where('id', $id)->orWhere('product_id', $id);
                })->first();

            if (!$cart) {
                return response()->json(['success' => false, 'message' => 'Item not found in cart.'], 404);
            }

            if ($request->quantity > $cart->product->stock_quantity) {
                return response()->json(['success' => false, 'message' => 'Exceeds available stock.'], 400);
            }
            $cart->update(['quantity' => $request->quantity]);
            $updatedItemPrice = $cart->product->display_price;
            $updatedQuantity = $request->quantity;
        } else {
            $product = Product::findOrFail($id);
            if ($request->quantity > $product->stock_quantity) {
                return response()->json(['success' => false, 'message' => 'Exceeds available stock.'], 400);
            }
            $cart = session('cart', []);
            $cart[$id] = $request->quantity;
            session(['cart' => $cart]);
            $updatedItemPrice = $product->display_price;
            $updatedQuantity = $request->quantity;
        }

        // Recalculate totals
        if (auth()->check()) {
            $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        } else {
            $sessionCart = session('cart', []);
            $cartItems = collect();
            if (!empty($sessionCart)) {
                $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
                foreach ($sessionCart as $productId => $quantity) {
                    if (isset($products[$productId])) {
                        $cartItem = new Cart([
                            'product_id' => $productId,
                            'quantity' => $quantity,
                        ]);
                        $cartItem->setRelation('product', $products[$productId]);
                        $cartItems->push($cartItem);
                    }
                }
            }
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);

        $discount = 0;
        $appliedCoupon = session('coupon');
        if ($appliedCoupon) {
            $discount = $this->calculateDiscount($appliedCoupon, $subtotal);
        }

        $shipping = $this->calculateShipping($subtotal - $discount);
        $total = $subtotal - $discount + $shipping;

        return response()->json([
            'success' => true,
            'cart_count' => cartCount(),
            'subtotal' => formatPrice($subtotal),
            'subtotal_raw' => (float)$subtotal,
            'discount' => $discount,
            'discount_raw' => (float)$discount,
            'discount_formatted' => formatPrice($discount),
            'shipping' => $shipping,
            'shipping_raw' => (float)$shipping,
            'shipping_formatted' => $shipping == 0 ? 'Free' : formatPrice($shipping),
            'total' => formatPrice($total),
            'total_raw' => (float)$total,
            'item_subtotal' => formatPrice($updatedItemPrice * $updatedQuantity),
            'item_subtotal_raw' => (float)($updatedItemPrice * $updatedQuantity),
            'drawer_html' => $this->renderDrawerHtml(),
        ]);
    }

    public function remove($id)
    {
        if (auth()->check()) {
            Cart::where('user_id', auth()->id())
                ->where(function($q) use ($id) {
                    $q->where('id', $id)->orWhere('product_id', $id);
                })->delete();
        } else {
            $cart = session('cart', []);
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session(['cart' => $cart]);
            }
        }

        if (request()->wantsJson() || request()->ajax()) {
            // Recalculate totals
            if (auth()->check()) {
                $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
            } else {
                $sessionCart = session('cart', []);
                $cartItems = collect();
                if (!empty($sessionCart)) {
                    $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
                    foreach ($sessionCart as $productId => $quantity) {
                        if (isset($products[$productId])) {
                            $cartItem = new Cart([
                                'product_id' => $productId,
                                'quantity' => $quantity,
                            ]);
                            $cartItem->setRelation('product', $products[$productId]);
                            $cartItems->push($cartItem);
                        }
                    }
                }
            }

            $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);

            $discount = 0;
            $appliedCoupon = session('coupon');
            if ($appliedCoupon) {
                if ($subtotal < $appliedCoupon->min_order_amount) {
                    session()->forget('coupon');
                    $appliedCoupon = null;
                } else {
                    $discount = $this->calculateDiscount($appliedCoupon, $subtotal);
                }
            }

            $shipping = $this->calculateShipping($subtotal - $discount);
            $total = $subtotal - $discount + $shipping;

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart_count' => cartCount(),
                'subtotal' => formatPrice($subtotal),
                'subtotal_raw' => (float)$subtotal,
                'discount' => $discount,
                'discount_raw' => (float)$discount,
                'discount_formatted' => formatPrice($discount),
                'shipping' => $shipping,
                'shipping_raw' => (float)$shipping,
                'shipping_formatted' => $shipping == 0 ? 'Free' : formatPrice($shipping),
                'total' => formatPrice($total),
                'total_raw' => (float)$total,
                'coupon_removed' => $appliedCoupon ? false : true,
                'drawer_html' => $this->renderDrawerHtml(),
            ]);
        }

        return redirect()->back()->with('success', 'Item removed from cart.');
    }

 public function drawer()
 {
 return $this->renderDrawerHtml();
 }

 private function renderDrawerHtml()
 {
 if (auth()->check()) {
 $cartItems = Cart::where('user_id', auth()->id())->with('product.images', 'product.brand')->get();
 } else {
 $sessionCart = session('cart', []);
 $cartItems = collect();
 if (!empty($sessionCart)) {
 $products = Product::whereIn('id', array_keys($sessionCart))->with('images', 'brand')->get()->keyBy('id');
 foreach ($sessionCart as $productId => $quantity) {
 if (isset($products[$productId])) {
 $cartItem = new Cart([
 'product_id' => $productId,
 'quantity' => $quantity,
 ]);
 $cartItem->id = $productId;
 $cartItem->setRelation('product', $products[$productId]);
 $cartItems->push($cartItem);
 }
 }
 }
 }

 $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);

 // Get recommended products excluding items already in the cart
 $cartProductIds = $cartItems->pluck('product_id')->toArray();
 $suggestions = Product::active()
 ->inStock()
 ->whereNotIn('id', $cartProductIds)
 ->with('images', 'brand')
 ->take(3)
 ->inRandomOrder()
 ->get();

 return view('customer.cart.drawer-content', compact('cartItems', 'subtotal', 'suggestions'))->render();
 }

 public function applyCoupon(Request $request)
 {
 $request->validate(['code' => 'required|string']);

 $coupon = Coupon::where('code', strtoupper($request->code))->first();

 if (!$coupon || !$coupon->isValid()) {
 if ($request->wantsJson() || $request->ajax()) {
 return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.'], 400);
 }
 return back()->with('error', 'Invalid or expired coupon code.');
 }

 if (auth()->check()) {
 $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
 } else {
 $sessionCart = session('cart', []);
 $cartItems = collect();
 if (!empty($sessionCart)) {
 $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
 foreach ($sessionCart as $productId => $quantity) {
 if (isset($products[$productId])) {
 $cartItem = new Cart([
 'product_id' => $productId,
 'quantity' => $quantity,
 ]);
 $cartItem->setRelation('product', $products[$productId]);
 $cartItems->push($cartItem);
 }
 }
 }
 }

 $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);

 if ($subtotal < $coupon->min_order_amount) {
 $msg = 'A minimum order of ' . formatPrice($coupon->min_order_amount) . ' is required for this coupon.';
 if ($request->wantsJson() || $request->ajax()) {
 return response()->json(['success' => false, 'message' => $msg], 400);
 }
 return back()->with('error', $msg);
 }

 session(['coupon' => $coupon]);

 if ($request->wantsJson() || $request->ajax()) {
 $discount = $this->calculateDiscount($coupon, $subtotal);
 $shipping = $this->calculateShipping($subtotal - $discount);
 $total = $subtotal - $discount + $shipping;

 return response()->json([
 'success' => true,
 'message' => 'Coupon applied successfully!',
 'subtotal' => formatPrice($subtotal),
 'discount' => $discount,
 'discount_formatted' => formatPrice($discount),
 'shipping' => $shipping,
 'shipping_formatted' => $shipping == 0 ? 'Free' : formatPrice($shipping),
 'total' => formatPrice($total),
 'coupon_code' => $coupon->code,
 ]);
 }

 return back()->with('success', 'Coupon applied successfully!');
 }

 public function removeCoupon()
 {
 session()->forget('coupon');

 if (request()->wantsJson() || request()->ajax()) {
 if (auth()->check()) {
 $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
 } else {
 $sessionCart = session('cart', []);
 $cartItems = collect();
 if (!empty($sessionCart)) {
 $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
 foreach ($sessionCart as $productId => $quantity) {
 if (isset($products[$productId])) {
 $cartItem = new Cart([
 'product_id' => $productId,
 'quantity' => $quantity,
 ]);
 $cartItem->setRelation('product', $products[$productId]);
 $cartItems->push($cartItem);
 }
 }
 }
 }

 $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);
 $shipping = $this->calculateShipping($subtotal);
 $total = $subtotal + $shipping;

 return response()->json([
 'success' => true,
 'message' => 'Coupon removed.',
 'subtotal' => formatPrice($subtotal),
 'discount' => 0,
 'discount_formatted' => formatPrice(0),
 'shipping' => $shipping,
 'shipping_formatted' => $shipping == 0 ? 'Free' : formatPrice($shipping),
 'total' => formatPrice($total),
 ]);
 }

 return back()->with('success', 'Coupon removed.');
 }

 private function calculateDiscount($coupon, $subtotal)
 {
 if ($coupon->type === 'percent') {
 return ($subtotal * $coupon->value) / 100;
 }
 return min($coupon->value, $subtotal);
 }

 private function calculateShipping($amount)
 {
 $freeShippingAbove = getSetting('free_shipping_above', 3000);
 if ($amount >= $freeShippingAbove) return 0;
 return getSetting('shipping_charge_inside', 60);
 }
}
