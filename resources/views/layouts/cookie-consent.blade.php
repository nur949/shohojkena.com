<!-- Cookie Consent Banner -->
<style>
 :root {
 --cc-bg: rgba(255, 255, 255, 0.95);
 --cc-text: #374151;
 --cc-title: #111827;
 --cc-border: rgba(229, 231, 235, 0.6);
 --cc-primary-gradient: linear-gradient(135deg, #4f46e5, #7c3aed);
 --cc-secondary: #f3f4f6;
 --cc-secondary-text: #4b5563;
 --cc-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
 }

 /* Dark mode styling support if active */
 @media (prefers-color-scheme: dark) {
 :root {
 --cc-bg: rgba(17, 24, 39, 0.98);
 --cc-text: #d1d5db;
 --cc-title: #f9fafb;
 --cc-border: rgba(55, 65, 81, 0.7);
 --cc-secondary: #374151;
 --cc-secondary-text: #e5e7eb;
 }
 }

 #cookie-consent-banner {
 position: fixed;
 bottom: 24px;
 right: 24px;
 max-width: 440px;
 width: calc(100% - 48px);
 z-index: 999999;
 font-family: inherit;
 transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
 opacity: 0;
 transform: translateY(50px) scale(0.95);
 pointer-events: none;
 }

 #cookie-consent-banner.cookie-consent-show {
 opacity: 1;
 transform: translateY(0) scale(1);
 pointer-events: auto;
 }

 #cookie-consent-banner.cookie-consent-hide-anim {
 opacity: 0;
 transform: translateY(50px) scale(0.95);
 pointer-events: none;
 }

 .cookie-consent-card {
 background: var(--cc-bg);
 backdrop-filter: blur(16px);
 -webkit-backdrop-filter: blur(16px);
 border: 1px solid var(--cc-border);
 border-radius: 16px;
 padding: 24px;
 box-shadow: var(--cc-shadow);
 display: flex;
 flex-direction: column;
 gap: 16px;
 }

 .cookie-consent-header {
 display: flex;
 align-items: center;
 gap: 12px;
 }

 .cookie-icon {
 width: 28px;
 height: 28px;
 color: #6366f1;
 animation: cookie-bounce 3s infinite ease-in-out;
 }

 @keyframes cookie-bounce {
 0%, 100% { transform: translateY(0) rotate(0deg); }
 50% { transform: translateY(-4px) rotate(8deg); }
 }

 .cookie-consent-header h3 {
 font-size: 18px;
 font-weight: 700;
 color: var(--cc-title);
 margin: 0;
 }

 .cookie-consent-text {
 font-size: 13.5px;
 line-height: 1.6;
 color: var(--cc-text);
 margin: 0;
 }

 /* Preferences Panel */
 .cookie-consent-preferences {
 display: none;
 flex-direction: column;
 gap: 14px;
 border-top: 1px dashed var(--cc-border);
 padding-top: 16px;
 margin-top: 4px;
 }

 .cookie-consent-preferences.show {
 display: flex;
 animation: slide-down 0.3s ease;
 }

 @keyframes slide-down {
 from { opacity: 0; transform: translateY(-10px); }
 to { opacity: 1; transform: translateY(0); }
 }

 .preference-item {
 display: flex;
 justify-content: space-between;
 align-items: center;
 gap: 16px;
 }

 .preference-info {
 display: flex;
 flex-direction: column;
 gap: 3px;
 flex: 1;
 }

 .preference-title {
 font-size: 13.5px;
 font-weight: 600;
 color: var(--cc-title);
 }

 .preference-desc {
 font-size: 11.5px;
 color: var(--cc-text);
 opacity: 0.85;
 line-height: 1.4;
 }

 /* Switch toggle styling */
 .toggle-switch-wrapper {
 position: relative;
 width: 44px;
 height: 24px;
 }

 .toggle-switch-wrapper input {
 opacity: 0;
 width: 0;
 height: 0;
 }

 .toggle-switch-label {
 position: absolute;
 cursor: pointer;
 top: 0; left: 0; right: 0; bottom: 0;
 background-color: #d1d5db;
 transition: .3s;
 border-radius: 24px;
 }

 @media (prefers-color-scheme: dark) {
 .toggle-switch-label {
 background-color: #4b5563;
 }
 }

 .toggle-switch-label:before {
 position: absolute;
 content: "";
 height: 18px;
 width: 18px;
 left: 3px;
 bottom: 3px;
 background-color: white;
 transition: .3s;
 border-radius: 50%;
 box-shadow: 0 1px 3px rgba(0,0,0,0.1);
 }

 .toggle-switch-wrapper input:checked + .toggle-switch-label {
 background-image: var(--cc-primary-gradient);
 }

 .toggle-switch-wrapper input:checked + .toggle-switch-label:before {
 transform: translateX(20px);
 }

 .toggle-switch-label.disabled {
 cursor: not-allowed;
 background-color: #9ca3af;
 opacity: 0.6;
 }

 /* Actions buttons */
 .cookie-consent-actions {
 display: flex;
 justify-content: space-between;
 align-items: center;
 gap: 12px;
 flex-wrap: wrap;
 margin-top: 4px;
 }

 .cookie-btn-group {
 display: flex;
 gap: 8px;
 flex-wrap: wrap;
 }

 .cookie-btn {
 border-radius: 8px;
 font-size: 13px;
 font-weight: 600;
 padding: 8px 16px;
 cursor: pointer;
 border: none;
 transition: transform 0.2s ease, opacity 0.2s ease, box-shadow 0.2s ease;
 display: inline-flex;
 align-items: center;
 justify-content: center;
 }

 .cookie-btn:active {
 transform: scale(0.97);
 }

 .btn-link {
 background: transparent;
 color: #4f46e5;
 padding: 8px 0;
 text-decoration: underline;
 }

 .btn-link:hover {
 color: #7c3aed;
 }

 @media (prefers-color-scheme: dark) {
 .btn-link {
 color: #a5b4fc;
 }
 .btn-link:hover {
 color: #c7d2fe;
 }
 }

 .btn-secondary {
 background: var(--cc-secondary);
 color: var(--cc-secondary-text);
 border: 1px solid var(--cc-border);
 }

 .btn-secondary:hover {
 background: rgba(0,0,0,0.05);
 }

 @media (prefers-color-scheme: dark) {
 .btn-secondary:hover {
 background: rgba(255,255,255,0.05);
 }
 }

 .btn-primary {
 background-image: var(--cc-primary-gradient);
 color: white;
 box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2), 0 2px 4px -1px rgba(79, 70, 229, 0.1);
 }

 .btn-primary:hover {
 box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3), 0 4px 6px -2px rgba(79, 70, 229, 0.15);
 opacity: 0.95;
 }

 .cookie-consent-hidden {
 display: none !important;
 }

 /* Mobile Responsive styling */
 @media (max-width: 480px) {
 #cookie-consent-banner {
 bottom: 12px;
 right: 12px;
 width: calc(100% - 24px);
 }
 .cookie-consent-card {
 padding: 16px;
 }
 .cookie-consent-actions {
 flex-direction: column;
 align-items: stretch;
 gap: 12px;
 }
 .cookie-btn-group {
 flex-direction: column;
 width: 100%;
 }
 .cookie-btn {
 width: 100%;
 }
 .btn-link {
 text-align: center;
 }
 }
</style>

<div id="cookie-consent-banner">
 <div class="cookie-consent-card">
 <div class="cookie-consent-header">
 <svg class="cookie-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
 <circle cx="12" cy="12" r="10" />
 <path d="M12 2a7 7 0 0 0-7 7c0 3.87 3.13 7 7 7a3 3 0 0 0 3-3c0-1.66 1.34-3 3-3a7 7 0 0 0-6-8z" />
 <circle cx="7.5" cy="11.5" r="1" fill="currentColor"/>
 <circle cx="11.5" cy="7.5" r="1.5" fill="currentColor"/>
 <circle cx="15.5" cy="13.5" r="1" fill="currentColor"/>
 <circle cx="10.5" cy="13.5" r="1" fill="currentColor"/>
 </svg>
 <h3>We Value Your Privacy</h3>
 </div>
 <p class="cookie-consent-text">
 We use cookies to enhance your shopping experience, analyze site traffic, and deliver personalized offers. You can accept all cookies or customize your preferences.
 </p>
 
 <div class="cookie-consent-preferences" id="cookie-preferences-panel">
 <div class="preference-item">
 <div class="preference-info">
 <span class="preference-title">Necessary Cookies</span>
 <span class="preference-desc">Essential for system functionality, cart sessions, and security. (Cannot be disabled)</span>
 </div>
 <div class="toggle-switch-wrapper">
 <input type="checkbox" id="cookie-pref-necessary" checked disabled>
 <label class="toggle-switch-label disabled" for="cookie-pref-necessary"></label>
 </div>
 </div>
 <div class="preference-item">
 <div class="preference-info">
 <span class="preference-title">Analytics Cookies</span>
 <span class="preference-desc">Used to evaluate site visitors and performance.</span>
 </div>
 <div class="toggle-switch-wrapper">
 <input type="checkbox" id="cookie-pref-analytics">
 <label class="toggle-switch-label" for="cookie-pref-analytics"></label>
 </div>
 </div>
 <div class="preference-item">
 <div class="preference-info">
 <span class="preference-title">Marketing Cookies</span>
 <span class="preference-desc">Helps display relevant ads and offers.</span>
 </div>
 <div class="toggle-switch-wrapper">
 <input type="checkbox" id="cookie-pref-marketing">
 <label class="toggle-switch-label" for="cookie-pref-marketing"></label>
 </div>
 </div>
 </div>

 <div class="cookie-consent-actions">
 <button class="cookie-btn btn-link" id="btn-cookie-manage">Manage Preferences</button>
 <div class="cookie-btn-group">
 <button class="cookie-btn btn-secondary" id="btn-cookie-reject">Decline All</button>
 <button class="cookie-btn btn-primary" id="btn-cookie-accept-all">Accept All</button>
 <button class="cookie-btn btn-primary cookie-consent-hidden" id="btn-cookie-save-prefs">Save Preferences</button>
 </div>
 </div>
 </div>
</div>

<script>
 (function() {
 const banner = document.getElementById('cookie-consent-banner');
 const manageBtn = document.getElementById('btn-cookie-manage');
 const rejectBtn = document.getElementById('btn-cookie-reject');
 const acceptAllBtn = document.getElementById('btn-cookie-accept-all');
 const savePrefsBtn = document.getElementById('btn-cookie-save-prefs');
 const preferencesPanel = document.getElementById('cookie-preferences-panel');

 const prefAnalytics = document.getElementById('cookie-pref-analytics');
 const prefMarketing = document.getElementById('cookie-pref-marketing');

 const CONSENT_COOKIE_NAME = 'shohojkena_cookie_consent';

 function getConsentCookie() {
 try {
 const matches = document.cookie.match(new RegExp(
 "(?:^|; )" + CONSENT_COOKIE_NAME.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
 ));
 return matches ? JSON.parse(decodeURIComponent(matches[1])) : null;
 } catch (e) {
 console.error('Error parsing cookie consent:', e);
 return null;
 }
 }

 function setConsentCookie(preferences) {
 const date = new Date();
 // Set cookie expiry for 365 days
 date.setTime(date.getTime() + (365 * 24 * 60 * 60 * 1000));
 const cookieValue = encodeURIComponent(JSON.stringify(preferences));
 document.cookie = `${CONSENT_COOKIE_NAME}=${cookieValue}; expires=${date.toUTCString()}; path=/; SameSite=Lax; Secure`;

 // Trigger custom event so page scripts can check for analytics or advertising approvals
 const event = new CustomEvent('cookieConsentChanged', { detail: preferences });
 window.dispatchEvent(event);

 // Execute third-party code load depending on choices
 applyConsentedScripts(preferences);
 }

 function applyConsentedScripts(preferences) {
 if (preferences.analytics) {
 console.log('Analytics cookies accepted. Enabling Google Analytics, etc.');
 // Add your analytics loading script here (e.g. window.dataLayer.push...)
 }
 if (preferences.marketing) {
 console.log('Marketing cookies accepted. Enabling marketing tracking scripts.');
 // Add your Facebook Pixel loading script here
 }
 }

 function hideBanner() {
 banner.classList.add('cookie-consent-hide-anim');
 setTimeout(() => {
 banner.classList.add('cookie-consent-hidden');
 banner.classList.remove('cookie-consent-show');
 banner.classList.remove('cookie-consent-hide-anim');
 }, 400);
 }

 function showBanner() {
 banner.classList.remove('cookie-consent-hidden');
 setTimeout(() => {
 banner.classList.add('cookie-consent-show');
 }, 1000); // 1-second delay for premium, smooth transition
 }

 // Initialize Banner
 const savedConsent = getConsentCookie();
 if (!savedConsent) {
 showBanner();
 } else {
 banner.classList.add('cookie-consent-hidden');
 applyConsentedScripts(savedConsent);
 }

 // Action Handlers
 acceptAllBtn.addEventListener('click', function() {
 const preferences = { necessary: true, analytics: true, marketing: true };
 setConsentCookie(preferences);
 hideBanner();
 });

 rejectBtn.addEventListener('click', function() {
 const preferences = { necessary: true, analytics: false, marketing: false };
 setConsentCookie(preferences);
 hideBanner();
 });

 manageBtn.addEventListener('click', function() {
 const isShowingPanel = preferencesPanel.classList.contains('show');
 
 if (isShowingPanel) {
 preferencesPanel.classList.remove('show');
 manageBtn.innerText = 'Manage Preferences';
 acceptAllBtn.classList.remove('cookie-consent-hidden');
 savePrefsBtn.classList.add('cookie-consent-hidden');
 } else {
 preferencesPanel.classList.add('show');
 manageBtn.innerText = 'Collapse Panel';
 acceptAllBtn.classList.add('cookie-consent-hidden');
 savePrefsBtn.classList.remove('cookie-consent-hidden');

 // Read values from current state
 const currentConsent = getConsentCookie() || { analytics: false, marketing: false };
 prefAnalytics.checked = !!currentConsent.analytics;
 prefMarketing.checked = !!currentConsent.marketing;
 }
 });

 savePrefsBtn.addEventListener('click', function() {
 const preferences = {
 necessary: true,
 analytics: prefAnalytics.checked,
 marketing: prefMarketing.checked
 };
 setConsentCookie(preferences);
 hideBanner();
 });
 })();
</script>
