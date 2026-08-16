@extends('layouts.app')

@php
    $siteName = getSetting('site_name', 'ShohojKena');
    $seoTitle = $product->seo_title ?: $product->name . ' Price in Bangladesh — 100% Original | ' . $siteName;
    $cleanDesc = trim(strip_tags($product->short_description ?: $product->description));
    $seoDescription = $product->meta_description ?: ($cleanDesc ? \Illuminate\Support\Str::limit($cleanDesc, 155) : 'Buy 100% original ' . $product->name . ' in Bangladesh at Tk ' . number_format($product->display_price, 0) . '. Genuine ' . ($product->brand?->name ?? 'authentic') . ' product with fast nationwide delivery & cash on delivery from ShohojKena.');
    $primaryImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
    $primaryImageSrc = $primaryImage?->image_path ?? 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?q=80&w=800&fit=crop';
    $waNum = preg_replace('/[^0-9]/', '', getSetting('whatsapp_number', '8801739391331'));
    if (str_starts_with($waNum, '0')) { $waNum = '88' . $waNum; }
    $productImages = $product->images->map(fn($img) => $img->image_path)->toArray();
    if (empty($productImages)) { $productImages = [$primaryImageSrc]; }
    $canonicalUrl = route('product.show', $product->slug);
    $ratingVal = '4.9';
    $reviewCount = (string)max(1, $product->reviews_count ?? $product->reviews->count());

    $breadcrumbItems = [
        [
            "@type" => "ListItem",
            "position" => 1,
            "name" => "Home",
            "item" => url('/'),
        ]
    ];
    if ($product->category) {
        $breadcrumbItems[] = [
            "@type" => "ListItem",
            "position" => 2,
            "name" => $product->category->name,
            "item" => route('category.show', $product->category->slug),
        ];
        $breadcrumbItems[] = [
            "@type" => "ListItem",
            "position" => 3,
            "name" => $product->name,
            "item" => $canonicalUrl,
        ];
    } else {
        $breadcrumbItems[] = [
            "@type" => "ListItem",
            "position" => 2,
            "name" => $product->name,
            "item" => $canonicalUrl,
        ];
    }

    $productSchema = [
        "@context" => "https://schema.org/",
        "@type" => "Product",
        "name" => $product->name,
        "image" => $productImages,
        "description" => $seoDescription,
        "sku" => $product->sku ?? ('SKU-' . $product->id),
        "mpn" => "SKU-" . $product->id,
        "brand" => [
            "@type" => "Brand",
            "name" => $product->brand?->name ?? $siteName,
        ],
        "offers" => [
            "@type" => "Offer",
            "url" => $canonicalUrl,
            "priceCurrency" => "BDT",
            "price" => (string)$product->display_price,
            "priceValidUntil" => "2027-12-31",
            "itemCondition" => "https://schema.org/NewCondition",
            "availability" => $product->stock_quantity > 0 ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
            "seller" => [
                "@type" => "Organization",
                "name" => $siteName,
                "url" => url('/'),
            ],
            "shippingDetails" => [
                "@type" => "OfferShippingDetails",
                "shippingRate" => [
                    "@type" => "MonetaryAmount",
                    "value" => "60",
                    "currency" => "BDT"
                ],
                "shippingDestination" => [
                    "@type" => "DefinedRegion",
                    "addressCountry" => "BD"
                ],
                "deliveryTime" => [
                    "@type" => "ShippingDeliveryTime",
                    "handlingTime" => [
                        "@type" => "QuantitativeValue",
                        "minValue" => 0,
                        "maxValue" => 1,
                        "unitCode" => "DAY"
                    ],
                    "transitTime" => [
                        "@type" => "QuantitativeValue",
                        "minValue" => 1,
                        "maxValue" => 3,
                        "unitCode" => "DAY"
                    ]
                ]
            ],
            "hasMerchantReturnPolicy" => [
                "@type" => "MerchantReturnPolicy",
                "applicableCountry" => "BD",
                "returnPolicyCategory" => "https://schema.org/MerchantReturnFiniteReturnWindow",
                "merchantReturnDays" => 7,
                "returnMethod" => "https://schema.org/ReturnByMail",
                "returnFees" => "https://schema.org/FreeReturn",
                "merchantReturnLink" => route('page.return-refund-policy')
            ]
        ],
        "aggregateRating" => [
            "@type" => "AggregateRating",
            "ratingValue" => $ratingVal,
            "reviewCount" => $reviewCount,
            "bestRating" => "5",
            "worstRating" => "1",
        ],
    ];

    if ($product->reviews && $product->reviews->count() > 0) {
        $reviewsList = [];
        foreach ($product->reviews as $rev) {
            $reviewsList[] = [
                "@type" => "Review",
                "author" => [
                    "@type" => "Person",
                    "name" => $rev->user?->name ?? "Customer",
                ],
                "datePublished" => $rev->created_at ? $rev->created_at->format('Y-m-d') : date('Y-m-d'),
                "description" => strip_tags($rev->review ?? "Verified Purchase"),
                "reviewRating" => [
                    "@type" => "Rating",
                    "bestRating" => "5",
                    "ratingValue" => (string)$rev->rating,
                    "worstRating" => "1",
                ],
            ];
        }
        $productSchema["review"] = $reviewsList;
    }

    $breadcrumbSchema = [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => $breadcrumbItems,
    ];

    $faqSchema = [
        "@context" => "https://schema.org",
        "@type" => "FAQPage",
        "mainEntity" => [
            [
                "@type" => "Question",
                "name" => "Is {$product->name} 100% authentic and original?",
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => "Yes, all beauty & cosmetic products including {$product->name} on {$siteName} are 100% genuine, certified, and sourced directly from authentic authorized distributors."
                ]
            ],
            [
                "@type" => "Question",
                "name" => "What is the price of {$product->name} in Bangladesh?",
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => "The latest price of {$product->name} in Bangladesh is Tk " . number_format($product->display_price, 0) . " at {$siteName} with fast home delivery and cash on delivery option."
                ]
            ],
            [
                "@type" => "Question",
                "name" => "How can I order {$product->name} with Cash on Delivery in Bangladesh?",
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => "You can place your order online in 1 click at {$siteName} with Cash on Delivery (COD). Delivery takes 24-48 hours inside Dhaka and 2-3 days across all districts in Bangladesh."
                ]
            ]
        ]
    ];
@endphp

@section('title', $seoTitle)
@section('meta_description', $seoDescription)
@section('meta_image', $primaryImageSrc)

@push('head')
<!-- Product Open Graph & SEO Tags -->
<meta property="og:type" content="og:product">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:image" content="{{ $primaryImageSrc }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="product:price:amount" content="{{ $product->display_price }}">
<meta property="product:price:currency" content="BDT">
<meta property="product:availability" content="{{ $product->stock_quantity > 0 ? 'instock' : 'oos' }}">

<!-- JSON-LD Product, Breadcrumb & FAQ Schemas -->
<script type="application/ld+json">
{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')

<script>
function productPageData() {
    return {
        mainImage: @json($primaryImageSrc),
        lightboxOpen: false,
        lightboxImage: @json($primaryImageSrc),
        activeTab: 'desc',
        qty: 1,
        max: {{ max(1, $product->stock_quantity) }},
        isAddingToCart: false,
        copied: false,
        isZoomed: false,
        zoomX: 50,
        zoomY: 50,
        zoomRect: null,

        init() {
            // Preload all product images for instant flicker-free switching
            const images = @json($productImages);
            if (Array.isArray(images)) {
                images.forEach(src => {
                    if (src) {
                        const img = new Image();
                        img.src = src;
                    }
                });
            }
        },

        selectImage(src) {
            if (this.mainImage === src) return;
            this.isZoomed = false;
            this.zoomRect = null;
            this.mainImage = src;
        },
        openLightbox(src) {
            this.lightboxImage = src || this.mainImage;
            this.lightboxOpen = true;
            document.body.style.overflow = 'hidden';
        },
        closeLightbox() {
            this.lightboxOpen = false;
            document.body.style.overflow = '';
        },
        increaseQty() {
            if (this.qty < this.max) this.qty++;
        },
        decreaseQty() {
            if (this.qty > 1) this.qty--;
        },
        addToCart() {
            if (this.isAddingToCart) return;
            this.isAddingToCart = true;
            if (typeof window.addToCart === 'function') {
                window.addToCart({{ $product->id }}, this.qty);
            }
            setTimeout(() => { this.isAddingToCart = false; }, 800);
        },
        buyNow() {
            window.location.href = @json(route('checkout.buyNow', $product->id)) + '?qty=' + this.qty;
        },
        orderWhatsApp() {
            const prodName = @json($product->name);
            const msg = 'Hello, I want to order this product on WhatsApp:\n\n*Products:* ' + prodName + '\n*Quantity:* ' + this.qty + ' \n*Price:* Tk {{ formatPrice($product->display_price) }}\n*Link:* ' + window.location.href;
            window.open('https://wa.me/{{ $waNum }}?text=' + encodeURIComponent(msg), '_blank');
        },
        shareLink() {
            const prodName = @json($product->name);
            if (navigator.share) {
                navigator.share({
                    title: prodName,
                    text: prodName + ' Check out on ShohojKena!',
                    url: @json(request()->fullUrl())
                }).catch(() => {});
            } else {
                navigator.clipboard.writeText(@json(request()->fullUrl()));
                this.copied = true;
                setTimeout(() => this.copied = false, 2500);
            }
        },
        scrollToReviews() {
            this.activeTab = 'reviews';
            const el = document.getElementById('tabs-section');
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        },
        initZoom(e) {
            this.zoomRect = e.currentTarget.getBoundingClientRect();
        },
        handleZoom(e) {
            if (window.innerWidth >= 1024) {
                if (!this.zoomRect) {
                    this.zoomRect = e.currentTarget.getBoundingClientRect();
                }
                const rect = this.zoomRect;
                if (rect && rect.width > 0 && rect.height > 0) {
                    this.zoomX = Math.min(100, Math.max(0, ((e.clientX - rect.left) / rect.width) * 100));
                    this.zoomY = Math.min(100, Math.max(0, ((e.clientY - rect.top) / rect.height) * 100));
                }
            }
        },
        resetZoom() {
            this.zoomRect = null;
            this.isZoomed = false;
        }
    };
}
</script>

<div class="container-app py-4 sm:py-6 md:py-10 pb-24 md:pb-12" 
     x-data="productPageData()"
     @keydown.escape.window="closeLightbox()">

 <!-- Fullscreen Lightbox Modal -->
 <template x-teleport="body">
 <div x-show="lightboxOpen" 
 x-transition:enter="transition ease-out duration-250"
 x-transition:enter-start="opacity-0 scale-95"
 x-transition:enter-end="opacity-100 scale-100"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 scale-100"
 x-transition:leave-end="opacity-0 scale-95"
 class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 backdrop-blur-md p-3 sm:p-6"
 x-cloak
 @click.self="closeLightbox()">
 
 <button @click="closeLightbox()" class="absolute top-4 right-4 sm:top-6 sm:right-6 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 hover:bg-white/40 text-white flex items-center justify-center transition-all z-10 cursor-pointer shadow-lg active:scale-90">
 <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>

 <div class="max-w-4xl max-h-[85vh] w-full h-full flex items-center justify-center p-2">
 <img :src="lightboxImage" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl">
 </div>
 </div>
 </template>

 <!-- Breadcrumbs -->
 <nav class="text-[10px] sm:text-xs font-bold tracking-wider text-stone-400 uppercase mb-4 sm:mb-6 flex items-center gap-1.5 flex-wrap overflow-x-auto scrollbar-none whitespace-nowrap py-1">
 <a href="{{ route('home') }}" class="hover:text-rose-600 transition-colors">Home</a>
 <span class="text-stone-300">/</span>
 <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-rose-600 transition-colors">{{ $product->category->name }}</a>
 <span class="text-stone-300">/</span>
 <span class="text-stone-700 truncate max-w-[140px] sm:max-w-[240px] md:max-w-none">{{ $product->name }}</span>
 </nav>

 <!-- Main Detail Grid -->
 <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-12 xl:gap-16 items-start">
 
 <!-- Left: Image Gallery (Col 1-5 or 1-6) -->
 <div class="lg:col-span-6 xl:col-span-5 space-y-3 sm:space-y-4">
 <div class="aspect-square relative overflow-hidden bg-stone-50 rounded-2xl border border-stone-200/80 shadow-xs group cursor-pointer lg:cursor-crosshair"
 @mousemove="handleZoom($event)"
 @mouseenter="if (window.innerWidth >= 1024) { isZoomed = true; initZoom($event); }"
 @mouseleave="resetZoom()"
 @click="if (window.innerWidth < 1024) openLightbox(mainImage)">
  @php
    $detailAlt = e($product->name . ($product->brand ? ' by ' . $product->brand->name : '') . ' - 100% Genuine Beauty Product in Bangladesh');
  @endphp
  <div class="w-full h-full relative overflow-hidden">
    @foreach($productImages as $index => $imgSrc)
    <img src="{{ $imgSrc }}" 
         alt="{{ $detailAlt }} - Photo {{ $index + 1 }}" 
         title="{{ $detailAlt }}" 
         width="800" height="800"
         x-show="mainImage === '{{ $imgSrc }}'"
         x-transition:enter="transition opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition opacity ease-in duration-100 absolute inset-0"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="w-full h-full object-cover select-none pointer-events-none"
         style="{{ $index === 0 ? '' : 'display: none;' }} will-change: transform;"
         loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
         fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
         :style="isZoomed && window.innerWidth >= 1024 && mainImage === '{{ $imgSrc }}' ? { transform: 'scale(2.2)', transformOrigin: `${zoomX}% ${zoomY}%`, transition: 'transform 0.15s ease-out' } : { transform: 'scale(1)', transformOrigin: 'center', transition: 'transform 0.2s ease-out' }">
    @endforeach
  </div>

 <!-- Expand Lightbox Button -->
 <button @click.stop="openLightbox(mainImage)" 
 class="absolute top-3 right-3 z-10 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur-md shadow-md text-stone-700 hover:text-rose-600 flex items-center justify-center transition-all cursor-pointer hover:scale-105 active:scale-95"
 title="View larger photo">
 <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
 </button>

 <!-- Badges -->
 <div class="absolute top-3 left-3 flex flex-col gap-1.5 z-10 max-w-[70%] pointer-events-none">
 @if($product->discount_percentage > 0)
 <span class="bg-gradient-to-r from-rose-600 to-pink-600 text-white text-[9px] sm:text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm tracking-tight w-fit">
 -{{ $product->discount_percentage }}% OFF
 </span>
 @endif
 @if($product->is_new_arrival)
 <span class="bg-amber-500 text-white text-[9px] sm:text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm tracking-tight w-fit">
 NEW
 </span>
 @endif
 </div>
 </div>
 
 <!-- Thumbnails List -->
 @if($product->images->count() > 1)
 <div class="flex gap-2.5 sm:gap-3 overflow-x-auto pb-1.5 scrollbar-none snap-x snap-mandatory pt-0.5">
 @foreach($product->images as $imgIndex => $image)
 <button @click="selectImage('{{ $image->image_path }}')" 
 class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden aspect-square border-2 transition-all shrink-0 bg-white snap-start cursor-pointer relative"
 :class="mainImage === '{{ $image->image_path }}' ? 'border-rose-600 ring-2 ring-rose-600/20 shadow-sm opacity-100 scale-102' : 'border-stone-200 hover:border-stone-400 opacity-75 hover:opacity-100'">
 <img src="{{ $image->image_path }}" alt="{{ $detailAlt }} - Photo {{ $imgIndex + 1 }}" title="{{ $detailAlt }} - View {{ $imgIndex + 1 }}" width="150" height="150" class="w-full h-full object-cover" loading="lazy">
 </button>
 @endforeach
 </div>
 @endif
 </div>

 <!-- Right: Info Panel (Col 7-12) -->
 <div class="lg:col-span-6 xl:col-span-7 space-y-4 sm:space-y-5 lg:sticky lg:top-24">
 
 <!-- Header Category & Brand -->
 <div class="space-y-1.5 sm:space-y-2">
 <div class="flex items-center gap-2 flex-wrap">
 @if($product->brand)
 <a href="{{ route('products.index', ['category' => $product->category->slug, 'brand' => $product->brand->slug]) }}" 
 class="text-[10px] font-extrabold text-rose-600 uppercase tracking-widest hover:underline block bg-rose-50 px-2.5 py-0.5 rounded-md border border-rose-200/50">
 {{ $product->brand->name }}
 </a>
 @endif
 <a href="{{ route('category.show', $product->category->slug) }}" class="text-[10px] font-bold text-stone-500 uppercase tracking-wider hover:text-stone-800">
 {{ $product->category->name }}
 </a>
 </div>

 <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-stone-900 tracking-tight leading-snug sm:leading-tight break-words">
 {{ $product->name }}
 </h1>
 
 <!-- Ratings Link -->
 <div class="flex items-center gap-2 pt-0.5">
 <button @click="scrollToReviews()" 
 class="flex items-center gap-1.5 hover:opacity-80 transition-opacity cursor-pointer text-left">
 <div class="flex gap-0.5">
 @for($i = 1; $i <= 5; $i++)
 <svg width="14" height="14" fill="{{ $i <= round($product->average_rating) ? '#f59e0b' : '#e7e5e4' }}" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
 @endfor
 </div>
 <span class="text-xs font-semibold text-stone-600">({{ $product->reviews->count() }} reviews)</span>
 </button>
 </div>
 </div>

 <!-- Price Box -->
 <div class="flex flex-wrap items-baseline gap-2.5 sm:gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-stone-50/90 border border-stone-200/70">
 <span class="text-2xl sm:text-3xl lg:text-4xl font-black text-rose-600 font-sans tracking-tight">{{ formatPrice($product->display_price) }}</span>
 @if($product->discount_price)
 <span class="text-xs sm:text-sm text-stone-400 line-through font-semibold">{{ formatPrice($product->price) }}</span>
 <span class="text-[10px] sm:text-xs font-black px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 uppercase tracking-wider border border-rose-200/80">{{ $product->discount_percentage }}% Save</span>
 @endif
 </div>

 <!-- Short Description -->
 @if($product->short_description)
 <p class="text-stone-600 text-xs sm:text-sm leading-relaxed">{{ $product->short_description }}</p>
 @endif

 <!-- Stock status & SKU -->
 <div class="flex flex-wrap items-center gap-3 text-xs font-semibold py-1 border-y border-stone-200/60">
 @if($product->stock_quantity > 0)
 <span class="inline-flex items-center gap-1.5 text-emerald-700 font-bold">
 <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
 In Stock ({{ $product->stock_quantity }} available)
 </span>
 @else
 <span class="inline-flex items-center gap-1.5 text-rose-600 font-bold">
 <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
 Out of Stock
 </span>
 @endif
 @if($product->sku)
 <span class="text-stone-300">|</span>
 <span class="text-stone-400">SKU: <strong class="text-stone-700 font-medium">{{ $product->sku }}</strong></span>
 @endif
 </div>

 <!-- Purchase Actions Panel -->
 @if($product->stock_quantity > 0)
 <div class="space-y-4 pt-1">
 
 @if($product->activeLandingPage)
 <div class="bg-gradient-to-r from-rose-600 via-pink-600 to-rose-700 rounded-2xl p-4 text-white shadow-md flex items-center justify-between gap-3 transform hover:scale-[1.01] transition-all">
    <div class="flex items-center gap-3 min-w-0">
      <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center shrink-0">
        <svg class="w-6 h-6 text-white animate-bounce" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
      </div>
      <div class="min-w-0">
        <span class="text-[10px] font-black tracking-widest uppercase bg-white/20 text-white px-2 py-0.5 rounded-full inline-block mb-0.5">Special Landing Page Offer</span>
        <h4 class="text-xs sm:text-sm font-extrabold truncate">{{ $product->activeLandingPage->title }}</h4>
      </div>
    </div>
    <a href="{{ route('landing.show', $product->activeLandingPage->slug) }}" class="bg-white text-rose-600 hover:bg-stone-100 font-extrabold px-4 py-2 rounded-xl text-xs whitespace-nowrap shadow-xs transition-all hover:scale-105 shrink-0">
      View Offer →
    </a>
  </div>
  @endif

  <!-- Quantity selection with Alpine.js -->
 <div class="flex items-center gap-3">
 <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">Quantity:</span>
 <div class="flex items-center border border-stone-300 rounded-xl h-10 overflow-hidden bg-white shadow-2xs px-1">
 <button @click="decreaseQty()" 
 :disabled="qty <= 1"
 :class="qty <= 1 ? 'opacity-40 cursor-not-allowed' : 'hover:text-stone-900 active:bg-stone-100 cursor-pointer'"
 class="w-9 h-9 text-stone-500 select-none flex items-center justify-center font-bold text-lg rounded-lg transition-colors">−</button>
 
 <span x-text="qty" class="w-10 text-center select-none font-extrabold text-stone-900 text-sm"></span>
 
 <button @click="increaseQty()" 
 :disabled="qty >= max"
 :class="qty >= max ? 'opacity-40 cursor-not-allowed' : 'hover:text-stone-900 active:bg-stone-100 cursor-pointer'"
 class="w-9 h-9 text-stone-500 select-none flex items-center justify-center font-bold text-lg rounded-lg transition-colors">+</button>
 </div>
 </div>

 <!-- Action buttons -->
 <div class="space-y-2.5">
 <div class="flex gap-2.5">
 <!-- Add to Cart -->
 <button @click="addToCart()" 
 :disabled="isAddingToCart"
 class="bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-extrabold h-12 sm:h-13 px-4 sm:px-6 rounded-xl flex items-center justify-center gap-2 transition-all flex-1 text-sm sm:text-base shadow-sm active:scale-[0.99] cursor-pointer tracking-wide btn-shimmer disabled:opacity-75">
 <template x-if="!isAddingToCart">
 <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
 </template>
 <template x-if="isAddingToCart">
 <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
 </template>
 <span x-text="isAddingToCart ? 'Adding...' : 'Add to Cart'"></span>
 </button>

 <!-- Wishlist -->
 <button type="button" @click.prevent.stop="window.toggleWishlist({{ $product->id }}, $el)" 
 class="w-12 h-12 sm:w-13 sm:h-13 rounded-xl border border-stone-300 flex items-center justify-center shrink-0 hover:bg-stone-50 transition-colors {{ auth()->check() && \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists() ? 'text-rose-500 border-rose-400 bg-rose-50/50' : 'text-stone-400' }}" 
 title="Add to Wishlist">
 <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
 </button>
 </div>
 
 <!-- Buy Now & WhatsApp -->
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
 <button type="button" @click.prevent="buyNow()" 
 class="bg-stone-950 hover:bg-black active:scale-[0.99] text-white font-extrabold h-12 sm:h-13 px-4 rounded-xl flex items-center justify-center gap-2 transition-all w-full text-sm sm:text-base shadow-sm select-none tracking-wide cursor-pointer">
 <span>Buy Now</span>
 </button>

 <button type="button" @click.prevent="orderWhatsApp()" 
 class="bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-extrabold h-12 sm:h-13 px-4 rounded-xl flex items-center justify-center gap-2 transition-all w-full text-sm sm:text-base shadow-sm select-none tracking-wide cursor-pointer">
 <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.739-1.446L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.449 5.549 0 10.061-4.512 10.063-10.062.001-2.69-1.047-5.216-2.951-7.121C16.48 1.517 13.958.468 11.268.468c-5.551 0-10.065 4.513-10.068 10.064-.001 1.848.493 3.64 1.429 5.223L1.616 22l6.43-1.686zM17.51 14.94c-.29-.145-1.713-.845-1.979-.942-.266-.097-.459-.145-.653.145-.193.29-.75.942-.919 1.134-.168.19-.338.212-.627.067-.29-.145-1.223-.45-2.33-1.439-.861-.767-1.443-1.715-1.612-2.005-.169-.29-.018-.447.127-.591.13-.13.29-.338.435-.507.145-.168.193-.29.29-.483.097-.193.048-.361-.024-.507-.072-.145-.653-1.573-.895-2.152-.236-.569-.475-.492-.653-.502-.17-.008-.363-.01-.556-.01-.193 0-.507.072-.773.361-.266.29-1.014.99-1.014 2.415 0 1.425 1.038 2.802 1.182 2.996.145.193 2.04 3.114 4.944 4.369.69.298 1.23.476 1.65.61.694.22 1.326.19 1.825.115.556-.083 1.713-.699 1.953-1.374.24-.675.24-1.253.169-1.374-.072-.121-.266-.19-.556-.335z"/></svg>
 <span>Order on WhatsApp</span>
 </button>
 </div>
 </div>
 </div>
 @endif

 <!-- Trust Features Bar -->
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-4 border-t border-stone-200/60">
 <div class="flex items-center gap-2 p-2 sm:p-2.5 rounded-xl bg-stone-50/80 border border-stone-200/50">
 <span class="text-base sm:text-lg"></span>
 <div>
 <p class="text-[11px] font-extrabold text-stone-800 leading-tight">Fast Delivery</p>
 <p class="text-[9px] text-stone-500 font-medium">Nationwide Delivery</p>
 </div>
 </div>
 <div class="flex items-center gap-2 p-2 sm:p-2.5 rounded-xl bg-stone-50/80 border border-stone-200/50">
 <span class="text-base sm:text-lg">️</span>
 <div>
 <p class="text-[11px] font-extrabold text-stone-800 leading-tight">100% Original</p>
 <p class="text-[9px] text-stone-500 font-medium">Original Product</p>
 </div>
 </div>
 <div class="flex items-center gap-2 p-2 sm:p-2.5 rounded-xl bg-stone-50/80 border border-stone-200/50">
 <span class="text-base sm:text-lg"></span>
 <div>
 <p class="text-[11px] font-extrabold text-stone-800 leading-tight">Cash on Delivery</p>
 <p class="text-[9px] text-stone-500 font-medium">Pay Cash on Delivery</p>
 </div>
 </div>
  <a href="{{ route('page.return-refund-policy') }}" class="flex items-center gap-2 p-2 sm:p-2.5 rounded-xl bg-stone-50/80 hover:bg-rose-50/80 border border-stone-200/50 hover:border-rose-200 transition-colors group" title="View 7-day Return & Refund Policy">
  <span class="text-base sm:text-lg group-hover:scale-110 transition-transform">🔄</span>
  <div>
  <p class="text-[11px] font-extrabold text-stone-800 group-hover:text-rose-600 leading-tight transition-colors">Easy Returns</p>
  <p class="text-[9px] text-stone-500 font-medium">7-Day Guarantee</p>
  </div>
  </a>
 </div>

 <!-- Share Product -->
 <div class="flex flex-wrap items-center gap-2.5 pt-3 border-t border-stone-200/60">
 <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider">Share:</span>
 
 <button @click="shareLink()" 
 class="inline-flex items-center gap-1.5 px-3 h-8 text-[11px] font-bold rounded-lg border border-stone-300 hover:border-rose-600 hover:text-rose-600 bg-white transition-all select-none shadow-2xs cursor-pointer active:scale-95">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186l5.302-3.182m-5.302 3.182l5.302 3.182m0 0a2.25 2.25 0 102.244-2.077 2.25 2.25 0 00-2.244 2.077zM14.763 7.217a2.25 2.25 0 11-2.244-2.077 2.25 2.25 0 012.244 2.077z"/></svg>
 <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
 </button>

 <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-indigo-600 hover:text-white flex items-center justify-center transition-colors text-stone-500" title="Share on Facebook">
 <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
 </a>
 <a href="https://wa.me/?text={{ urlencode($product->name . ' ' . request()->fullUrl()) }}" target="_blank" class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-emerald-600 hover:text-white flex items-center justify-center transition-colors text-stone-500" title="Share on WhatsApp">
 <svg width="13" height="13" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326z"/></svg>
 </a>
 </div>
 </div>
 </div>

 <!-- Sticky Bottom Action Bar for Mobile Screens (< 768px) -->
 @if($product->stock_quantity > 0)
 <div class="fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-stone-200/90 shadow-[0_-4px_20px_rgba(0,0,0,0.1)] p-2.5 sm:p-3 md:hidden flex items-center justify-between gap-2.5">
 <div class="flex items-center gap-2 min-w-0">
 <img :src="mainImage" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover border border-stone-200 shrink-0">
 <div class="min-w-0">
 <p class="text-xs font-bold text-stone-900 truncate leading-tight">{{ $product->name }}</p>
 <p class="text-sm font-extrabold text-rose-600 leading-tight font-sans">{{ formatPrice($product->display_price) }}</p>
 </div>
 </div>
 <div class="flex items-center gap-2 shrink-0">
 <button @click="addToCart()" 
 :disabled="isAddingToCart"
 class="bg-rose-600 hover:bg-rose-700 active:scale-95 text-white font-extrabold px-3.5 py-2.5 rounded-xl text-xs flex items-center gap-1.5 shadow-sm cursor-pointer whitespace-nowrap">
 <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
 <span x-text="isAddingToCart ? 'Adding...' : 'Place Order'"></span>
 </button>
 <button type="button" @click.prevent="buyNow()" 
 class="bg-stone-950 active:scale-95 text-white font-extrabold px-3.5 py-2.5 rounded-xl text-xs flex items-center gap-1 shadow-sm cursor-pointer whitespace-nowrap">
 <span>Buy Now</span>
 </button>
 </div>
 </div>
 @endif

 <!-- Tabs Block (Description, Specifications, How to Use, Reviews) -->
 <div id="tabs-section" class="mt-12 sm:mt-16 border-t border-stone-250/60 pt-8 sm:pt-10">
 <!-- Tab Bar -->
 <div class="flex gap-2 sm:gap-6 border-b border-stone-200/80 pb-px overflow-x-auto scrollbar-none snap-x whitespace-nowrap">
 <button @click="activeTab = 'desc'" 
 :class="activeTab === 'desc' ? 'text-rose-600 border-rose-600 font-extrabold' : 'text-stone-500 border-transparent hover:text-stone-800'" 
 class="pb-3 sm:pb-4 px-3 sm:px-4 text-xs sm:text-sm font-semibold border-b-2 -mb-px transition-all snap-start cursor-pointer">
 Description
 </button>
 
 @if($product->ingredients)
 <button @click="activeTab = 'ingredients'" 
 :class="activeTab === 'ingredients' ? 'text-rose-600 border-rose-600 font-extrabold' : 'text-stone-500 border-transparent hover:text-stone-800'" 
 class="pb-3 sm:pb-4 px-3 sm:px-4 text-xs sm:text-sm font-semibold border-b-2 -mb-px transition-all snap-start cursor-pointer">
 {{ $product->category->name === 'Cosmetics' ? 'Ingredients' : 'Specifications' }}
 </button>
 @endif

 @if($product->usage_instructions)
 <button @click="activeTab = 'usage'" 
 :class="activeTab === 'usage' ? 'text-rose-600 border-rose-600 font-extrabold' : 'text-stone-500 border-transparent hover:text-stone-800'" 
 class="pb-3 sm:pb-4 px-3 sm:px-4 text-xs sm:text-sm font-semibold border-b-2 -mb-px transition-all snap-start cursor-pointer">
 How to Use
 </button>
 @endif

 <button @click="activeTab = 'reviews'" 
 :class="activeTab === 'reviews' ? 'text-rose-600 border-rose-600 font-extrabold' : 'text-stone-500 border-transparent hover:text-stone-800'" 
 class="pb-3 sm:pb-4 px-3 sm:px-4 text-xs sm:text-sm font-semibold border-b-2 -mb-px transition-all snap-start cursor-pointer">
 Reviews ({{ $product->reviews->count() }})
 </button>
 </div>

 <!-- Tab 1: Description -->
 <div x-show="activeTab === 'desc'" class="tab-content pt-6 sm:pt-8" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0">
 <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed [&_img]:max-w-full [&_img]:h-auto [&_img]:rounded-xl [&_table]:w-full [&_table]:overflow-x-auto [&_iframe]:w-full">
 {!! nl2br(e($product->full_description)) !!}
 </div>
 </div>

 <!-- Tab 2: Ingredients / Specs -->
 @if($product->ingredients)
 <div x-show="activeTab === 'ingredients'" class="tab-content pt-6 sm:pt-8" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0">
 <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed">
 {!! nl2br(e($product->ingredients)) !!}
 </div>
 </div>
 @endif

 <!-- Tab 3: How to Use -->
 @if($product->usage_instructions)
 <div x-show="activeTab === 'usage'" class="tab-content pt-6 sm:pt-8" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0">
 <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed">
 {!! nl2br(e($product->usage_instructions)) !!}
 </div>
 </div>
 @endif

 <!-- Tab 4: Reviews (Ohsogo Layout) -->
 <div x-show="activeTab === 'reviews'" class="tab-content pt-6 sm:pt-8" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-data="{ showReviewForm: false, currentRating: 5 }">
 
   <!-- Product Review Summary & Review List Grid -->
   <div class="grid grid-cols-1 md:grid-cols-12 gap-6 sm:gap-8 items-start mb-10">
     <!-- Left: Overall Ratings Summary (Ohsogo style) -->
     <div class="md:col-span-4 lg:col-span-3 bg-stone-50 border border-stone-200/80 rounded-2xl p-5 text-left">
       <h2 class="text-lg sm:text-xl font-extrabold text-stone-900 mb-2">Customer Reviews</h2>
       <div class="flex items-center gap-1 my-1.5 text-amber-400">
         @php
           $avgRatingVal = round($product->average_rating ?: 5, 1);
         @endphp
         @for($i = 1; $i <= 5; $i++)
           <svg width="18" height="18" fill="{{ $i <= round($avgRatingVal) ? '#f59e0b' : '#e7e5e4' }}" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
         @endfor
       </div>
       <p class="text-stone-800 font-extrabold text-sm mb-0.5">{{ number_format($avgRatingVal, 2) }} out of 5</p>
       <p class="text-stone-500 text-xs">Based on {{ $product->reviews->count() }} {{ Str::plural('review', $product->reviews->count()) }}</p>
     </div>

     <!-- Right: Customer Review Comments List -->
     <div class="md:col-span-8 lg:col-span-9 space-y-4">
       @if($product->reviews->where('status', true)->count() > 0)
         @foreach($product->reviews->where('status', true) as $review)
         <div class="border-b border-stone-200/80 pb-4 mb-4 last:border-b-0 last:pb-0 last:mb-0">
           <div class="grid grid-cols-12 gap-3 sm:gap-4 items-start">
             <!-- User Rating Info -->
             <div class="col-span-5 sm:col-span-4 md:col-span-3 space-y-1">
               <div class="flex gap-0.5 text-amber-400">
                 @for($i = 1; $i <= 5; $i++)
                   <svg width="13" height="13" fill="{{ $i <= $review->rating ? '#f59e0b' : '#e7e5e4' }}" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                 @endfor
               </div>
               <p class="text-[10px] text-stone-400 font-medium">{{ $review->created_at->format('m/d/Y') }}</p>
               <div class="flex items-center gap-2 pt-1">
                 @if($review->user && $review->user->avatar)
                   <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}" class="w-7 h-7 rounded-full object-cover border border-stone-200 shrink-0">
                 @else
                   <div class="w-7 h-7 rounded-full bg-stone-100 border border-stone-200 text-stone-600 font-extrabold flex items-center justify-center text-[10px] shrink-0">
                     <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                   </div>
                 @endif
                 <p class="text-xs font-extrabold text-stone-800 truncate">{{ $review->user?->name ?? 'Customer' }}</p>
               </div>
             </div>

             <!-- User Comment -->
             <div class="col-span-7 sm:col-span-8 md:col-span-9">
               <p class="text-stone-700 text-xs sm:text-sm leading-relaxed">{{ $review->review }}</p>
             </div>
           </div>
         </div>
         @endforeach
       @else
         <div class="bg-stone-50 border border-stone-200/80 rounded-2xl p-6 text-center text-stone-500 text-xs sm:text-sm">
           No reviews yet for this product. Be the first to write a review!
         </div>
       @endif
     </div>
   </div>

   <!-- Write Review Section (Ohsogo write-review accordion section) -->
   <div class="border-t border-stone-200/80 pt-8 mt-6">
     <div class="text-center mb-6">
       <button type="button" 
               @click="showReviewForm = !showReviewForm" 
               class="bg-white hover:bg-stone-900 hover:text-white text-stone-900 font-extrabold uppercase text-xs tracking-wider px-8 py-3 rounded-full border-2 border-stone-900 transition-all shadow-2xs active:scale-95 cursor-pointer">
         <span x-text="showReviewForm ? 'CANCEL REVIEW' : 'WRITE A REVIEW'"></span>
       </button>
     </div>

     <!-- Toggleable Write Review Form -->
     <div x-show="showReviewForm" 
          x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0 -translate-y-4"
          x-transition:enter-end="opacity-100 translate-y-0"
          class="max-w-xl mx-auto bg-stone-50/80 border border-stone-200/90 rounded-2xl p-6 sm:p-8 shadow-xs"
          x-cloak>
       @auth
         <form action="{{ route('review.store') }}" method="POST" class="space-y-4">
           @csrf
           <input type="hidden" name="product_id" value="{{ $product->id }}">
           <input type="hidden" name="rating" :value="currentRating">

           <h3 class="text-base sm:text-lg font-extrabold text-stone-900 text-center mb-4">Write Review</h3>

           <!-- Rating -->
           <div class="text-center space-y-1.5 mb-4">
             <label class="text-xs font-bold text-stone-700 uppercase tracking-wider block">Rating</label>
             <div class="flex items-center justify-center gap-2">
               @for($i = 1; $i <= 5; $i++)
               <button type="button" @click="currentRating = {{ $i }}" class="hover:scale-110 transition-transform active:scale-125 cursor-pointer p-1" :class="currentRating >= {{ $i }} ? 'text-amber-400' : 'text-stone-300'">
                 <svg width="28" height="28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
               </button>
               @endfor
             </div>
           </div>

           <!-- Review Content -->
           <div>
             <label class="text-xs font-bold text-stone-700 mb-1 block">Review Content</label>
             <textarea name="review" rows="4" required class="w-full bg-white border border-stone-300 rounded-xl p-3 text-xs sm:text-sm text-stone-800 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all" placeholder="Start writing here..."></textarea>
           </div>

           <!-- Display Name -->
           <div>
             <label class="text-xs font-bold text-stone-700 mb-1 block">Display Name</label>
             <input type="text" value="{{ auth()->user()->name }}" readonly class="w-full bg-stone-100 border border-stone-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-stone-700 cursor-not-allowed">
           </div>

           <!-- Email -->
           <div>
             <label class="text-xs font-bold text-stone-700 mb-1 block">Email Address</label>
             <input type="email" value="{{ auth()->user()->email }}" readonly class="w-full bg-stone-100 border border-stone-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-stone-700 cursor-not-allowed">
           </div>

           <!-- Policy Text -->
           <p class="text-[11px] text-stone-500 text-center leading-relaxed px-4 pt-1">
             How we use your data: We'll only contact you about the review you left, and only if necessary.
           </p>

           <!-- Buttons -->
           <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
             <button type="button" @click="showReviewForm = false" class="w-full sm:w-auto px-6 py-2.5 rounded-xl border border-stone-300 text-stone-700 font-extrabold text-xs hover:bg-stone-200 transition-colors cursor-pointer">
               Cancel Review
             </button>
             <button type="submit" class="w-full sm:w-auto bg-stone-900 hover:bg-black text-white font-extrabold text-xs px-8 py-2.5 rounded-xl transition-all shadow-xs cursor-pointer">
               Submit Review
             </button>
           </div>
         </form>
       @else
         <div class="text-center py-4 space-y-3">
           <p class="text-stone-700 text-xs sm:text-sm font-semibold">Please log in to submit your review.</p>
           <a href="{{ route('login') }}" class="inline-flex bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs px-6 py-2.5 rounded-xl transition-colors shadow-xs">
             Log In to Write Review
           </a>
         </div>
       @endauth
     </div>
   </div>
 </div>

 </div>

 <!-- Related products -->
 @if($relatedProducts->count() > 0)
 <div class="mt-14 sm:mt-16 md:mt-20 border-t border-stone-200/80 pt-10">
 <h2 class="text-lg sm:text-xl md:text-2xl font-extrabold font-display mb-6 text-stone-900">You May Also Like</h2>
 <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
 @foreach($relatedProducts as $rel)
 <x-product-card :product="$rel" />
 @endforeach
 </div>
 </div>
 @endif
</div>

@push('scripts')
@if(getSetting('facebook_pixel_id'))
<script>
  if (typeof fbq !== 'undefined') {
    fbq('track', 'ViewContent', {
      content_name: '{{ addslashes($product->name) }}',
      content_category: '{{ addslashes($product->category?->name ?? "General") }}',
      content_ids: ['{{ $product->id }}'],
      content_type: 'product',
      value: {{ (float) $product->display_price }},
      currency: 'BDT'
    });
  }
</script>
@endif
@endpush
@endsection
