<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class PageController extends Controller
{
    public function about()
    {
        return view('customer.pages.about');
    }

    public function contact()
    {
        return view('customer.pages.contact');
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Thank you for reaching out to us! Your message has been sent successfully. We will get back to you shortly.');
    }

    public function privacy()
    {
        return view('customer.pages.privacy');
    }

    public function terms()
    {
        return view('customer.pages.terms');
    }

    public function returnRefundPolicy()
    {
        return view('customer.pages.return-refund-policy');
    }

    public function htmlSitemap()
    {
        $categories = \App\Models\Category::where('status', true)->with(['products' => function($q) {
            $q->where('status', true)->with('primaryImage');
        }])->get();
        
        $brands = \App\Models\Brand::where('status', true)->withCount(['products' => fn($q) => $q->where('status', true)])->get();
        $allProducts = \App\Models\Product::active()->with(['primaryImage', 'category', 'brand'])->orderBy('name')->get();

        return view('customer.pages.sitemap', compact('categories', 'brands', 'allProducts'));
    }
}
