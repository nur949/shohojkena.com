<div id="toast-container" class="fixed top-5 right-4 sm:right-5 z-[999999] flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<script>
if (typeof window.flash !== 'function') {
  window.flash = function(message, type) {
    type = type || 'success';
    if (!message) return;
    var container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      container.className = 'fixed top-5 right-4 sm:right-5 z-[999999] flex flex-col gap-2 max-w-sm w-full pointer-events-none';
      document.body.appendChild(container);
    }
    
    var toast = document.createElement('div');
    var typeConfig = {
      success: { bg: 'bg-emerald-600 text-white', icon: '✓' },
      error: { bg: 'bg-rose-600 text-white', icon: '✕' },
      warning: { bg: 'bg-amber-500 text-white', icon: '⚠' },
      info: { bg: 'bg-slate-800 text-white', icon: 'ℹ' }
    };
    
    var cfg = typeConfig[type] || typeConfig.success;
    
    toast.className = 'pointer-events-auto px-4 py-3 rounded-xl shadow-lg ' + cfg.bg + ' text-xs sm:text-sm font-semibold flex items-center justify-between gap-3 transition-all duration-300 transform -translate-y-4 opacity-0';
    
    toast.innerHTML = '<div class="flex items-center gap-2.5 min-w-0"><span class="font-bold text-sm sm:text-base shrink-0">' + cfg.icon + '</span><span class="leading-snug">' + message + '</span></div><button type="button" onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100 text-base leading-none shrink-0">&times;</button>';
    
    container.appendChild(toast);
    
    requestAnimationFrame(function() {
      toast.classList.remove('-translate-y-4', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');
    });
    
    setTimeout(function() {
      toast.classList.remove('translate-y-0', 'opacity-100');
      toast.classList.add('-translate-y-4', 'opacity-0');
      setTimeout(function() {
        if (toast.parentElement) toast.remove();
      }, 300);
    }, 3500);
  };
  window.showToast = window.flash;
}
</script>
