<footer class="bg-stone-950 text-stone-300 mt-10 sm:mt-16 border-t border-stone-800">
  <!-- Newsletter Section -->
  <div class="border-b border-stone-800/80 bg-stone-900/50">
    <div class="container-app py-8 sm:py-10">
      <div class="max-w-2xl mx-auto text-center px-2">
        <span class="text-rose-500 font-extrabold text-xs uppercase tracking-widest block mb-1">Stay Connected</span>
        <h3 class="text-xl sm:text-2xl font-bold font-display text-white mb-2 leading-snug">Join the {{ getSetting('site_name', 'ShohojKena') }} Family</h3>
        <p class="text-xs sm:text-sm text-stone-400 mb-5 leading-relaxed max-w-lg mx-auto">Subscribe to receive special offers, new collection alerts, and exclusive discounts.</p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-2.5 max-w-md mx-auto">
          @csrf
          <input type="email" name="email" required placeholder="Enter your email address" class="flex-1 px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-full bg-stone-900 border border-stone-700/80 text-white placeholder-stone-400 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 text-xs sm:text-sm shadow-inner transition-all">
          <button type="submit" class="w-full sm:w-auto px-6 py-2.5 sm:py-3 rounded-xl sm:rounded-full font-bold text-xs sm:text-sm text-white bg-rose-600 hover:bg-rose-700 active:scale-95 transition-all shadow-md shrink-0">Subscribe</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Main Footer -->
  <div class="container-app py-8 sm:py-12">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-8 sm:gap-8 md:gap-10">
      
      <!-- Brand & Socials (Full width on mobile) -->
      <div class="col-span-2 md:col-span-1 text-center md:text-left border-b md:border-b-0 border-stone-800/60 pb-6 md:pb-0">
        <span class="text-2xl font-display font-black text-white tracking-tight">{{ getSetting('site_name', 'ShohojKena') }}</span>
        <p class="mt-2 text-xs text-stone-400 leading-relaxed max-w-sm mx-auto md:mx-0">Your trusted online shop for 100% authentic cosmetics, skincare & beauty essentials in Bangladesh.</p>
        
        <!-- Social Icons -->
        <div class="flex justify-center md:justify-start gap-2.5 mt-4">
          @if(getSetting('facebook_url') && getSetting('facebook_url') !== '#')
          <a href="{{ getSetting('facebook_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-stone-900 hover:bg-rose-600 border border-stone-800 text-stone-300 hover:text-white flex items-center justify-center transition-all hover:scale-110">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          @endif
          @if(getSetting('instagram_url') && getSetting('instagram_url') !== '#')
          <a href="{{ getSetting('instagram_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-stone-900 hover:bg-rose-600 border border-stone-800 text-stone-300 hover:text-white flex items-center justify-center transition-all hover:scale-110">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
          </a>
          @endif
          @if(getSetting('twitter_url') && getSetting('twitter_url') !== '#')
          <a href="{{ getSetting('twitter_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-stone-900 hover:bg-rose-600 border border-stone-800 text-stone-300 hover:text-white flex items-center justify-center transition-all hover:scale-110">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
          @endif
          @if(getSetting('youtube_url') && getSetting('youtube_url') !== '#')
          <a href="{{ getSetting('youtube_url') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-stone-900 hover:bg-rose-600 border border-stone-800 text-stone-300 hover:text-white flex items-center justify-center transition-all hover:scale-110">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          </a>
          @endif
        </div>
      </div>

      <!-- Categories Menu (1 col on mobile) -->
      <div class="col-span-1">
        <h4 class="text-white font-bold mb-3 sm:mb-4 text-xs sm:text-sm tracking-wider uppercase border-l-2 border-rose-500 pl-2">Categories</h4>
        <ul class="space-y-2 text-xs text-stone-400">
          @foreach(getCategories() as $category)
          <li><a href="{{ route('category.show', $category->slug) }}" class="hover:text-rose-400 transition-colors inline-block py-0.5">{{ $category->name }}</a></li>
          @endforeach
        </ul>
      </div>

      <!-- Quick Links Menu (1 col on mobile) -->
      <div class="col-span-1">
        <h4 class="text-white font-bold mb-3 sm:mb-4 text-xs sm:text-sm tracking-wider uppercase border-l-2 border-rose-500 pl-2">Quick Links</h4>
        <ul class="space-y-2 text-xs text-stone-400">
          <li><a href="{{ route('home') }}" class="hover:text-rose-400 transition-colors font-medium text-stone-300">Home</a></li>
          <li><a href="{{ route('products.index') }}" class="hover:text-rose-400 transition-colors font-medium text-stone-300">All Products</a></li>
          <li><a href="{{ route('cart.index') }}" class="hover:text-rose-400 transition-colors font-medium text-stone-300">Cart</a></li>
          <li><a href="{{ auth()->check() ? route('account.dashboard') : route('login') }}" class="hover:text-rose-400 transition-colors font-medium text-stone-300">Account</a></li>
          <li><a href="{{ route('page.about') }}" class="hover:text-rose-400 transition-colors">About Us</a></li>
          <li><a href="{{ route('page.contact') }}" class="hover:text-rose-400 transition-colors">Contact</a></li>
          <li><a href="{{ route('page.return-refund-policy') }}" class="hover:text-rose-400 transition-colors">Return & Refund</a></li>
          <li><a href="{{ route('page.privacy') }}" class="hover:text-rose-400 transition-colors">Privacy Policy</a></li>
          <li><a href="{{ route('page.terms') }}" class="hover:text-rose-400 transition-colors">Terms</a></li>
          @php $footerLandingPages = \App\Models\LandingPage::where('status', true)->get(); @endphp
          @foreach($footerLandingPages as $flp)
          <li><a href="{{ route('landing.show', $flp->slug) }}" class="text-rose-400 hover:text-rose-300 font-semibold transition-colors">🔥 {{ $flp->title }}</a></li>
          @endforeach
        </ul>
      </div>

      <!-- Contact Us (Full width on mobile) -->
      <div class="col-span-2 md:col-span-1 border-t md:border-t-0 border-stone-800/80 pt-6 md:pt-0">
        <h4 class="text-white font-bold mb-3 sm:mb-4 text-xs sm:text-sm tracking-wider uppercase border-l-2 border-rose-500 pl-2">Get in Touch</h4>
        <ul class="space-y-3 text-xs text-stone-400">
          @if(getSetting('site_address'))
          <li class="flex items-start gap-2.5">
            <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span class="leading-relaxed">{{ getSetting('site_address') }}</span>
          </li>
          @endif
          @if(getSetting('site_phone'))
          <li class="flex items-center gap-2.5">
            <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <a href="tel:{{ getSetting('site_phone') }}" class="hover:text-rose-400 font-semibold text-stone-300">{{ getSetting('site_phone') }}</a>
          </li>
          @endif
          @if(getSetting('site_email'))
          <li class="flex items-center gap-2.5">
            <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <a href="mailto:{{ getSetting('site_email') }}" class="hover:text-rose-400 break-all">{{ getSetting('site_email') }}</a>
          </li>
          @endif
        </ul>
      </div>

    </div>
  </div>

  <!-- Bottom Copyright Bar -->
  <div class="border-t border-stone-800/80 bg-stone-950">
    <div class="container-app py-4 text-center text-xs text-stone-500 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p>{!! getSetting('footer_text', '© ' . date('Y') . ' ' . getSetting('site_name', 'ShohojKena') . '. All rights reserved.') !!}</p>
      <p class="text-[11px] text-stone-600">100% Authentic Products • Cash on Delivery across BD</p>
    </div>
  </div>
</footer>
