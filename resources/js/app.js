import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Pure JS Toast Notification Helper
window.flash = function(message, type = 'success') {
    if (!message) return;
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      container.className = 'fixed top-6 right-4 sm:right-6 z-[999999] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none';
      document.body.appendChild(container);
    }
    
    const toast = document.createElement('div');
    const typeConfig = {
      success: { bg: 'bg-stone-900 border-emerald-500 text-white shadow-emerald-500/10', iconBg: 'bg-emerald-500 text-white', icon: '✓' },
      error: { bg: 'bg-stone-900 border-rose-500 text-white shadow-rose-500/10', iconBg: 'bg-rose-500 text-white', icon: '✕' },
      warning: { bg: 'bg-stone-900 border-amber-500 text-white shadow-amber-500/10', iconBg: 'bg-amber-500 text-white', icon: '⚠' },
      info: { bg: 'bg-stone-900 border-blue-500 text-white shadow-blue-500/10', iconBg: 'bg-blue-500 text-white', icon: 'ℹ' }
    };
    
    const cfg = typeConfig[type] || typeConfig.success;
    
    toast.className = `pointer-events-auto w-full px-4 py-3.5 rounded-2xl border-2 shadow-2xl ${cfg.bg} text-xs sm:text-sm font-extrabold flex items-center justify-between gap-3 transition-all duration-300 transform -translate-y-6 opacity-0`;
    
    toast.innerHTML = `
      <div class="flex items-center gap-3 min-w-0 flex-1">
        <span class="w-7 h-7 rounded-xl ${cfg.iconBg} flex items-center justify-center font-black text-xs shrink-0 shadow-sm">${cfg.icon}</span>
        <span class="leading-snug truncate">${message}</span>
      </div>
      <button type="button" onclick="this.parentElement.remove()" class="text-stone-400 hover:text-white p-1 shrink-0 text-base leading-none focus:outline-none">&times;</button>
    `;
    
    container.appendChild(toast);
    
    requestAnimationFrame(() => {
      toast.classList.remove('-translate-y-6', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');
    });
    
    setTimeout(() => {
      toast.classList.remove('translate-y-0', 'opacity-100');
      toast.classList.add('-translate-y-6', 'opacity-0');
      setTimeout(() => {
        if (toast.parentElement) toast.remove();
      }, 300);
    }, 4000);
};
window.showToast = window.flash;

// Instant Link Prefetching for Zero-Delay Page Transitions
const prefetchedUrls = new Set();
function prefetchPage(url) {
  if (!url || prefetchedUrls.has(url) || url.includes('#') || url.includes('javascript:')) return;
  if (!url.startsWith(window.location.origin) && !url.startsWith('/')) return;
  
  prefetchedUrls.add(url);
  const link = document.createElement('link');
  link.rel = 'prefetch';
  link.href = url;
  document.head.appendChild(link);
}

document.addEventListener('mouseover', (e) => {
  const anchor = e.target && e.target.closest ? e.target.closest('a[href]') : null;
  if (anchor && anchor.href) {
    prefetchPage(anchor.href);
  }
}, { passive: true });

document.addEventListener('touchstart', (e) => {
  const anchor = e.target && e.target.closest ? e.target.closest('a[href]') : null;
  if (anchor && anchor.href) {
    prefetchPage(anchor.href);
  }
}, { passive: true });

// Get base URL for ajax routing
const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';

// Helper to update cart badge count globally and create/remove badge elements dynamically
window.updateCartBadge = function(count) {
 if (count === undefined || count === null) return;
 const cartBadges = document.querySelectorAll('a[href*="cart"] span.absolute');
 if (cartBadges.length > 0) {
 cartBadges.forEach(badge => {
 if (count > 0) {
 badge.textContent = count;
 badge.style.display = 'flex';
 } else {
 badge.remove();
 }
 });
 } else if (count > 0) {
 const cartLinks = document.querySelectorAll('a[href*="cart"]');
 cartLinks.forEach(link => {
 const newBadge = document.createElement('span');
 newBadge.className = 'absolute -top-0.5 -right-0.5 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center';
 newBadge.textContent = count;
 link.appendChild(newBadge);
 });
 }
};

// Global formatPrice helper
window.formatPrice = function(price) {
  return 'Tk ' + Math.round(Number(price) || 0).toLocaleString();
};

// Register Alpine Cart Drawer component
Alpine.data('cartDrawer', () => ({
  isOpen: false,
  loading: false,
  htmlContent: '',
  updatingItemIds: [],
  removingItemIds: [],
  subtotal: 0,
  isFetched: false,

  formatPrice(price) {
    return window.formatPrice(price);
  },

  init() {
    window.cartDrawerInstance = this;
    
    window.addEventListener('open-cart', (e) => {
      const isAdding = e && e.detail && e.detail.isAdding;
      this.openDrawer(isAdding);
    });

    window.addEventListener('close-cart', () => {
      this.closeDrawer();
    });

    // Prefetch cart on page load
    setTimeout(() => {
      this.loadCart(true);
    }, 150);

    const triggerPrefetch = (e) => {
      if (e.target && e.target.closest('a[href*="cart"], button[onclick*="Cart"], button[onclick*="cart"], .product-card')) {
        if (!this.isFetched) {
          this.loadCart(true);
        }
      }
    };
    document.addEventListener('mouseover', triggerPrefetch, { passive: true });
    document.addEventListener('touchstart', triggerPrefetch, { passive: true });
  },

  prefetchCart() {
    if (this.isFetched || this.loading) return;
    this.loadCart(true);
  },

  openDrawer(isAdding = false) {
    this.isOpen = true;
    if (!this.isFetched || !this.htmlContent) {
      this.loadCart(isAdding);
    }
  },

  closeDrawer() {
    this.isOpen = false;
  },

  updateDrawerHtml(html) {
    const container = document.getElementById('cart-drawer-items-container');
    if (!container || !html) return;

    this.htmlContent = html;
    this.isFetched = true;
    this.loading = false;
    container.innerHTML = html;

    if (window.Alpine && typeof window.Alpine.initTree === 'function') {
      try {
        window.Alpine.initTree(container);
      } catch (err) {
        console.warn('Alpine tree initialization error:', err);
      }
    }
  },

  loadCart(silent = false) {
    if (!silent || !this.htmlContent) {
      this.loading = true;
    }

    return fetch(baseUrl + '/cart/drawer', {
      headers: {
        'Accept': 'text/html',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(res => {
      if (!res.ok) throw new Error('Failed to fetch cart drawer');
      return res.text();
    })
    .then(html => {
      this.updateDrawerHtml(html);
      this.updatingItemIds = [];
      this.removingItemIds = [];
    })
    .catch(err => {
      console.error('Error loading cart drawer:', err);
      this.loading = false;
      this.updatingItemIds = [];
      this.removingItemIds = [];
    });
  },

  updateQty(itemId, qty, diff = 0, price = 0) {
    if (qty < 1) return;
    if (typeof window.clearPageCache === 'function') window.clearPageCache();
    
    // 1. Optimistic subtotal update
    if (diff !== 0 && price !== 0) {
      this.subtotal = Math.max(0, this.subtotal + (diff * price));
    }

    // 2. Optimistic badge update
    const currentBadge = document.querySelector('a[href*="cart"] span.absolute');
    let currentCount = currentBadge ? (parseInt(currentBadge.textContent) || 0) : 0;
    if (diff !== 0) {
      window.updateCartBadge(Math.max(0, currentCount + diff));
    }

    if (!this.updatingItemIds.includes(itemId)) {
      this.updatingItemIds.push(itemId);
    }

    fetch(baseUrl + '/cart/' + itemId, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        'X-HTTP-Method-Override': 'PUT',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ quantity: qty })
    })
    .then(res => res.json())
    .then(data => {
      this.updatingItemIds = this.updatingItemIds.filter(id => id !== itemId);
      if (data.success) {
        if (data.drawer_html) {
          this.updateDrawerHtml(data.drawer_html);
        }
        window.updateCartBadge(data.cart_count);
      } else {
        if (diff !== 0 && price !== 0) {
          this.subtotal -= (diff * price);
        }
        window.flash(data.message || 'Error updating quantity', 'error');
        this.loadCart(true);
      }
    })
    .catch(() => {
      if (diff !== 0 && price !== 0) {
        this.subtotal -= (diff * price);
      }
      this.updatingItemIds = this.updatingItemIds.filter(id => id !== itemId);
      window.flash('Error updating quantity', 'error');
      this.loadCart(true);
    });
  },

  removeItem(itemId, itemTotal = 0) {
    if (typeof window.clearPageCache === 'function') window.clearPageCache();

    // 1. Optimistic removal from UI
    if (itemTotal > 0) {
      this.subtotal = Math.max(0, this.subtotal - itemTotal);
    }
    if (!this.removingItemIds.includes(itemId)) {
      this.removingItemIds.push(itemId);
    }

    fetch(baseUrl + '/cart/remove/' + itemId, {
      method: 'GET',
      headers: {
        'Accept': 'application/json'
      }
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        if (data.drawer_html) {
          this.updateDrawerHtml(data.drawer_html);
        } else {
          this.loadCart(true);
        }
        window.updateCartBadge(data.cart_count);
      } else {
        if (itemTotal > 0) {
          this.subtotal += itemTotal;
        }
        this.removingItemIds = this.removingItemIds.filter(id => id !== itemId);
        window.flash(data.message || 'Error removing item', 'error');
      }
    })
    .catch(() => {
      if (itemTotal > 0) {
        this.subtotal += itemTotal;
      }
      this.removingItemIds = this.removingItemIds.filter(id => id !== itemId);
      window.flash('Error removing item', 'error');
    });
  },

  addToCartFromDrawer(productId) {
    if (typeof window.clearPageCache === 'function') window.clearPageCache();

    // Optimistic badge & toast update
    const currentBadge = document.querySelector('a[href*="cart"] span.absolute');
    let currentCount = currentBadge ? (parseInt(currentBadge.textContent) || 0) : 0;
    window.updateCartBadge(currentCount + 1);

    fetch(baseUrl + '/cart/add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        'Accept': 'application/json',
      },
      body: JSON.stringify({ product_id: productId, quantity: 1 }),
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        window.flash(data.message, 'success');
        if (data.drawer_html) {
          this.updateDrawerHtml(data.drawer_html);
        } else {
          this.loadCart(true);
        }
        
        if (typeof fbq !== 'undefined') {
          fbq('track', 'AddToCart', {
            content_ids: [productId],
            content_type: 'product'
          });
        }

        window.updateCartBadge(data.cart_count);
      } else {
        window.updateCartBadge(currentCount);
        window.flash(data.message || 'Error adding to cart', 'error');
      }
    })
    .catch(() => {
      window.updateCartBadge(currentCount);
      window.flash('Error adding item to cart. Please try again.', 'error');
    });
  }
}));

Alpine.start();

// ===== Ultra-Fast Add To Cart (0ms Perceived Latency) =====
window.addToCart = function(productId, quantity = 1, btn = null) {
  if (typeof window.clearPageCache === 'function') window.clearPageCache();

  let targetBtn = btn;
  if (!targetBtn && window.event && window.event.target) {
    targetBtn = window.event.target.closest('button');
  }

  // 1. Instant Button Feedback (Zero Wait!)
  if (targetBtn) {
    const origHtml = targetBtn.innerHTML;
    targetBtn.classList.add('scale-95');
    targetBtn.innerHTML = `
      <svg class="w-4 h-4 inline-block text-emerald-400" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
      <span class="text-emerald-400 font-bold">Added!</span>
    `;
    setTimeout(() => {
      targetBtn.classList.remove('scale-95');
      targetBtn.innerHTML = origHtml;
    }, 1000);
  }

  // 2. Instant Cart Badge Count Increment
  const currentBadge = document.querySelector('a[href*="cart"] span.absolute');
  let currentCount = currentBadge ? (parseInt(currentBadge.textContent) || 0) : 0;
  window.updateCartBadge(currentCount + quantity);

  // 3. Instant Drawer Slide Open & Toast Notification
  window.flash('Product added to cart!', 'success');
  if (window.cartDrawerInstance) {
    window.cartDrawerInstance.openDrawer(true);
  }

  // 4. Background Server Sync (Non-blocking)
  fetch(baseUrl + '/cart/add', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json',
    },
    body: JSON.stringify({ product_id: productId, quantity: quantity }),
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      window.updateCartBadge(data.cart_count);

      if (window.cartDrawerInstance) {
        if (data.drawer_html) {
          window.cartDrawerInstance.updateDrawerHtml(data.drawer_html);
        } else {
          window.cartDrawerInstance.loadCart(true);
        }
      }

      if (typeof fbq !== 'undefined') {
        fbq('track', 'AddToCart', {
          content_ids: [productId],
          content_type: 'product'
        });
      }
    } else {
      window.updateCartBadge(currentCount);
      window.flash(data.message || 'Error adding to cart', 'error');
      if (window.cartDrawerInstance) {
        window.cartDrawerInstance.loading = false;
      }
    }
  })
  .catch(() => {
    window.updateCartBadge(currentCount);
    window.flash('Error adding item to cart. Please try again.', 'error');
    if (window.cartDrawerInstance) {
      window.cartDrawerInstance.loading = false;
    }
  });
};

// ===== Add Combo To Cart (Multiple Products) =====
window.addComboToCart = function(productIds, btn = null) {
  if (!Array.isArray(productIds) || productIds.length === 0) return;
  if (typeof window.clearPageCache === 'function') window.clearPageCache();

  let targetBtn = btn;
  if (!targetBtn && window.event && window.event.target) {
    targetBtn = window.event.target.closest('button');
  }

  if (targetBtn) {
    const origHtml = targetBtn.innerHTML;
    targetBtn.disabled = true;
    targetBtn.innerHTML = `
      <svg class="animate-spin h-3.5 w-3.5 text-current inline-block mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span>Adding...</span>
    `;
    setTimeout(() => {
      targetBtn.disabled = false;
      targetBtn.innerHTML = origHtml;
    }, 1200);
  }

  window.flash('Combo offer added to your cart!', 'success');
  if (window.cartDrawerInstance) {
    window.cartDrawerInstance.openDrawer(true);
    window.cartDrawerInstance.loading = true;
  }

  fetch(baseUrl + '/cart/add-combo', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json',
    },
    body: JSON.stringify({ product_ids: productIds }),
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      window.updateCartBadge(data.cart_count);
      if (window.cartDrawerInstance) {
        if (data.drawer_html) {
          window.cartDrawerInstance.updateDrawerHtml(data.drawer_html);
        } else {
          window.cartDrawerInstance.loadCart(true);
        }
        window.cartDrawerInstance.loading = false;
      }
    } else {
      window.flash(data.message || 'Error adding combo to cart', 'error');
      if (window.cartDrawerInstance) {
        window.cartDrawerInstance.loading = false;
      }
    }
  })
  .catch(() => {
    window.flash('Error adding combo to cart. Please try again.', 'error');
    if (window.cartDrawerInstance) {
      window.cartDrawerInstance.loading = false;
    }
  });
};

// ===== Direct Order Now (Instant Checkout Redirect) =====
window.orderNow = function(productId, quantity = 1, btn = null) {
  if (typeof window.clearPageCache === 'function') window.clearPageCache();

  let targetBtn = btn;
  if (!targetBtn && window.event && window.event.target) {
    targetBtn = window.event.target.closest('button');
  }

  if (targetBtn) {
    targetBtn.disabled = true;
    targetBtn.innerHTML = `
      <svg class="animate-spin h-3.5 w-3.5 text-current inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span>Redirecting...</span>
    `;
  }

  fetch(baseUrl + '/cart/add', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json',
    },
    body: JSON.stringify({ product_id: productId, quantity: quantity }),
  })
  .then(() => {
    window.location.href = baseUrl + '/checkout';
  })
  .catch(() => {
    window.location.href = baseUrl + '/checkout';
  });
};

// ===== Direct Buy Combo Now (Instant Checkout Redirect) =====
window.buyComboNow = function(productIds, btn = null) {
  if (!Array.isArray(productIds) || productIds.length === 0) return;
  if (typeof window.clearPageCache === 'function') window.clearPageCache();

  let targetBtn = btn;
  if (!targetBtn && window.event && window.event.target) {
    targetBtn = window.event.target.closest('button');
  }

  if (targetBtn) {
    targetBtn.disabled = true;
    targetBtn.innerHTML = `
      <svg class="animate-spin h-3.5 w-3.5 text-current inline-block mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span>Redirecting...</span>
    `;
  }

  fetch(baseUrl + '/buy-combo', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json',
    },
    body: JSON.stringify({ product_ids: productIds }),
  })
  .then(r => r.json())
  .then(data => {
    if (data.redirect) {
      window.location.href = data.redirect;
    } else {
      window.location.href = baseUrl + '/checkout';
    }
  })
  .catch(() => {
    window.location.href = baseUrl + '/checkout';
  });
};

window.toggleWishlist = function(productId, btn) {
 if (!window.isAuthenticated) {
 window.flash('Please sign in to use wishlist.', 'error');
 setTimeout(() => {
 window.location.href = baseUrl + '/wishlist/add/' + productId;
 }, 1000);
 return;
 }

 const isAdded = btn.classList.contains('text-rose-500') || btn.classList.contains('text-pink-500');
 
 // 1. Optimistic Update: Update heart icon classes immediately
 if (isAdded) {
 btn.classList.remove('text-rose-500', 'text-pink-500', 'border-rose-400');
 btn.classList.add('text-stone-400', 'border-stone-300');
 } else {
 btn.classList.remove('text-stone-400', 'border-stone-300');
 btn.classList.add('text-rose-500', 'border-rose-400');
 }

 // 2. Optimistic Update: Update global wishlist count badges immediately
 const wishlistLinks = document.querySelectorAll('a[href*="wishlist"]');
 wishlistLinks.forEach(link => {
 let badge = link.querySelector('span.absolute');
 if (badge) {
 let currentCount = parseInt(badge.textContent) || 0;
 let newCount = isAdded ? Math.max(0, currentCount - 1) : currentCount + 1;
 badge.textContent = newCount;
 badge.style.display = newCount > 0 ? 'flex' : 'none';
 }
 });

 fetch(baseUrl + '/wishlist/toggle', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
 'Accept': 'application/json',
 },
 body: JSON.stringify({ product_id: productId }),
 })
 .then(r => r.json())
 .then(data => {
 if (data.success) {
 window.flash(data.message, 'success');
 
 // Re-sync with actual server response
 if (data.action === 'added') {
 btn.classList.remove('text-stone-400', 'border-stone-300');
 btn.classList.add('text-rose-500', 'border-rose-400');
 } else {
 btn.classList.remove('text-rose-500', 'text-pink-500', 'border-rose-400');
 btn.classList.add('text-stone-400', 'border-stone-300');
 }

 wishlistLinks.forEach(link => {
 let badge = link.querySelector('span.absolute');
 if (badge) {
 badge.textContent = data.count;
 badge.style.display = data.count > 0 ? 'flex' : 'none';
 }
 });
 } else {
 rollback();
 window.flash(data.message || 'Error updating wishlist', 'error');
 }
 })
 .catch(() => {
 rollback();
 window.flash('Please sign in to use wishlist.', 'error');
 });

 function rollback() {
 if (isAdded) {
 btn.classList.remove('text-stone-400', 'border-stone-300');
 btn.classList.add('text-rose-500', 'border-rose-400');
 } else {
 btn.classList.remove('text-rose-500', 'text-pink-500', 'border-rose-400');
 btn.classList.add('text-stone-400', 'border-stone-300');
 }

 wishlistLinks.forEach(link => {
 let badge = link.querySelector('span.absolute');
 if (badge) {
 let currentCount = parseInt(badge.textContent) || 0;
 let newCount = isAdded ? currentCount : Math.max(0, currentCount - 1);
 badge.textContent = newCount;
 badge.style.display = newCount > 0 ? 'flex' : 'none';
 }
 });
 }

  // Trigger Heart Pop Animation without forced reflow
  btn.classList.remove('animate-heart-pop');
  requestAnimationFrame(() => {
    btn.classList.add('animate-heart-pop');
  });
  setTimeout(() => btn.classList.remove('animate-heart-pop'), 500);
};

// ==========================================================================
// High Quality Aesthetic Animation & Scroll Reveal Engine (Zero Forced Reflow)
// ==========================================================================
document.addEventListener('DOMContentLoaded', () => {
  // Shared IntersectionObserver instance
  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting || entry.intersectionRatio > 0) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.02,
    rootMargin: '0px 0px 50px 0px'
  });

  // 1. Staggered Scroll Reveal System
  const initScrollReveal = () => {
    // Auto stagger grids
    document.querySelectorAll('[data-reveal-grid]').forEach(grid => {
      const children = Array.from(grid.children);
      const baseDelay = parseInt(grid.dataset.revealDelay || '0');
      const stepDelay = parseInt(grid.dataset.revealStep || '60');
      
      children.forEach((child, index) => {
        if (!child.hasAttribute('data-reveal')) {
          child.setAttribute('data-reveal', grid.dataset.revealGrid || 'fade-up');
        }
        child.style.setProperty('--reveal-delay', `${baseDelay + (index * stepDelay)}ms`);
      });
    });

    // Observe all reveal targets
    document.querySelectorAll('[data-reveal]:not(.is-visible)').forEach(el => {
      revealObserver.observe(el);
    });
  };

  initScrollReveal();

  // 2. MutationObserver to handle dynamic elements
  let mutationTimeout;
  const bodyMutationObserver = new MutationObserver(() => {
    if (mutationTimeout) clearTimeout(mutationTimeout);
    mutationTimeout = setTimeout(initScrollReveal, 50);
  });
  bodyMutationObserver.observe(document.body, { childList: true, subtree: true });

  // 3. Scroll Progress Bar & Sticky Header & Back to Top Controller
  const progressBar = document.getElementById('scroll-progress-bar');
  const backToTopBtn = document.getElementById('back-to-top-btn');
  const headerElement = document.querySelector('header');
  const topProgressCircle = document.getElementById('back-to-top-progress');

  let cachedClientHeight = document.documentElement.clientHeight || window.innerHeight;
  let cachedScrollHeight = document.documentElement.scrollHeight - cachedClientHeight;

  window.addEventListener('resize', () => {
    cachedClientHeight = document.documentElement.clientHeight || window.innerHeight;
    cachedScrollHeight = document.documentElement.scrollHeight - cachedClientHeight;
  }, { passive: true });

  let isTicking = false;

  const handleScroll = () => {
    if (isTicking) return;
    isTicking = true;

    requestAnimationFrame(() => {
      const scrollTop = window.scrollY || document.documentElement.scrollTop;
      const scrollPercentage = cachedScrollHeight > 0 ? (scrollTop / cachedScrollHeight) * 100 : 0;

      // Update top scroll progress line
      if (progressBar) {
        progressBar.style.width = `${scrollPercentage}%`;
      }

      // Sticky Header shrink / blur shift
      if (headerElement) {
        if (scrollTop > 40) {
          headerElement.classList.add('is-scrolled');
        } else {
          headerElement.classList.remove('is-scrolled');
        }
      }

      // Back to top button visibility and circular progress ring
      if (backToTopBtn) {
        if (scrollTop > 300) {
          backToTopBtn.classList.add('is-active');
        } else {
          backToTopBtn.classList.remove('is-active');
        }

        if (topProgressCircle) {
          const strokeDashoffset = 100 - scrollPercentage;
          topProgressCircle.style.strokeDashoffset = strokeDashoffset;
        }
      }

      isTicking = false;
    });
  };

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll(); // Initial check

  // 4. Back to Top Click Smooth Scroll
  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }
});


