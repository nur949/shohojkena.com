<div x-data="{ 
 submitting: false, 
 formData: {
 name: '',
 email: '',
 phone: '',
 budget: '',
 role: 'customer',
 status: 1,
 newsletter: false
 },
 submitForm() {
 this.submitting = true;
 
 // Simulate AJAX or Livewire delay
 setTimeout(() => {
 this.submitting = false;
 
 // Dispatch event to toast component
 this.$dispatch('toast', { 
 message: 'User profile saved successfully!', 
 type: 'success' 
 });
 
 // Clear form inputs
 this.formData = {
 name: '',
 email: '',
 phone: '',
 budget: '',
 role: 'customer',
 status: 1,
 newsletter: false
 };
 }, 1000);
 }
 }" 
 class="w-full max-w-xl mx-auto bg-white rounded-3xl border border-stone-200/80 shadow-md p-6 sm:p-8">
 
 <div class="mb-6">
 <h3 class="text-xl font-bold text-stone-900">Add New User</h3>
 <p class="text-sm text-stone-500 mt-1">Mobile-optimized form with native input assistance.</p>
 </div>

 <!-- Heavily spaced stack structure (space-y-6) -->
 <form @submit.prevent="submitForm" class="space-y-6">
 
 <!-- 1. FULL NAME INPUT -->
 <!-- autocapitalize="words", autocomplete="name", text-base to prevent iOS zoom -->
 <div class="space-y-1.5">
 <label for="form-name" class="block text-sm font-bold text-stone-700">Full Name</label>
 <input type="text" 
 id="form-name"
 x-model="formData.name"
 required
 class="w-full px-4 py-3.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 bg-stone-50/50 hover:bg-stone-50 transition-all text-base text-stone-800 placeholder-stone-400 min-h-[48px]"
 placeholder="e.g. John Doe"
 autocapitalize="words" 
 autocorrect="off" 
 autocomplete="name">
 </div>

 <!-- 2. EMAIL ADDRESS INPUT -->
 <!-- type="email", inputmode="email", autocapitalize="none", autocorrect="off", autocomplete="email" -->
 <div class="space-y-1.5">
 <label for="form-email" class="block text-sm font-bold text-stone-700">Email Address</label>
 <input type="email" 
 id="form-email"
 x-model="formData.email"
 required
 class="w-full px-4 py-3.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 bg-stone-50/50 hover:bg-stone-50 transition-all text-base text-stone-800 placeholder-stone-400 min-h-[48px]"
 placeholder="e.g. john@example.com"
 inputmode="email"
 autocapitalize="none" 
 autocorrect="off" 
 autocomplete="email">
 </div>

 <!-- 3. TELEPHONE / PHONE NUMBER INPUT -->
 <!-- type="tel", inputmode="tel", autocomplete="tel" -->
 <div class="space-y-1.5">
 <label for="form-phone" class="block text-sm font-bold text-stone-700">Mobile Phone</label>
 <input type="tel" 
 id="form-phone"
 x-model="formData.phone"
 required
 class="w-full px-4 py-3.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 bg-stone-50/50 hover:bg-stone-50 transition-all text-base text-stone-800 placeholder-stone-400 min-h-[48px]"
 placeholder="e.g. +880 1712-345678"
 inputmode="tel"
 autocomplete="tel">
 </div>

 <!-- 4. MONTHLY BUDGET INPUT (Numeric Only) -->
 <!-- inputmode="decimal", pattern="[0-9]*" to bring up numeric keyboard on iOS/Android -->
 <div class="space-y-1.5">
 <label for="form-budget" class="block text-sm font-bold text-stone-700">Monthly Credit Limit (Tk )</label>
 <input type="text" 
 id="form-budget"
 x-model="formData.budget"
 class="w-full px-4 py-3.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 bg-stone-50/50 hover:bg-stone-50 transition-all text-base text-stone-800 placeholder-stone-400 min-h-[48px]"
 placeholder="e.g. 50000"
 inputmode="decimal"
 pattern="[0-9]*">
 </div>

 <!-- 5. SELECT MENU -->
 <!-- Full-width and min 48px height, custom down arrow for clean UI -->
 <div class="space-y-1.5">
 <label for="form-role" class="block text-sm font-bold text-stone-700">Account Role</label>
 <div class="relative">
 <select id="form-role" 
 x-model="formData.role"
 class="w-full px-4 py-3.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 bg-stone-50/50 hover:bg-stone-50 transition-all text-base text-stone-800 min-h-[48px] appearance-none cursor-pointer">
 <option value="super_admin">Super Admin</option>
 <option value="staff">Staff Member</option>
 <option value="customer">Standard Customer</option>
 </select>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-stone-500">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
 </svg>
 </div>
 </div>
 </div>

 <!-- 6. HIGH TOUCH-TARGET CHECKBOX (Custom Styled) -->
 <!-- Min 48x48px target compliance. Tapping the whole label toggles the state -->
 <label class="flex items-center gap-3.5 p-3 -mx-3 rounded-2xl hover:bg-stone-50 cursor-pointer min-h-[48px] transition-colors select-none">
 <!-- Hidden native checkbox, logic bound via Alpine -->
 <input type="checkbox" 
 x-model="formData.newsletter"
 class="sr-only">
 
 <!-- Custom Styled SVG Box -->
 <div class="w-7 h-7 rounded-lg border-2 flex items-center justify-center flex-shrink-0 transition-all duration-200"
 :class="formData.newsletter ? 'bg-rose-500 border-rose-500 text-white shadow-md shadow-rose-500/20' : 'border-stone-300 bg-white'">
 <svg x-show="formData.newsletter" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
 </svg>
 </div>
 
 <div class="flex flex-col">
 <span class="text-sm font-bold text-stone-850">Subscribe to updates</span>
 <span class="text-xs text-stone-400">Receive SMS notifications on status changes</span>
 </div>
 </label>

 <!-- SUBMIT BUTTON -->
 <!-- Full-width, 48px height, custom transitions and loading indicator -->
 <button type="submit" 
 :disabled="submitting"
 class="w-full flex items-center justify-center gap-2 px-6 py-4 rounded-xl font-bold text-base text-white bg-gradient-to-r from-rose-500 to-rose-600 hover:from-rose-600 hover:to-rose-700 active:scale-[0.98] transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 min-h-[48px] disabled:opacity-50 disabled:pointer-events-none shadow-md shadow-rose-500/10">
 
 <!-- Pulse loading spinner -->
 <svg x-show="submitting" class="animate-spin -ml-1 mr-2.5 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 
 <span x-text="submitting ? 'Saving User...' : 'Save User Details'"></span>
 </button>
 </form>
</div>
