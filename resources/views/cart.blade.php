<x-layout>
    <x-slot:title>L'ESSENCE | Your Cart</x-slot:title>

    <div x-data="{
            cart: [],
            subtotal: 0,
            tax: 0,
            shipping: 15.00,
            total: 0,
            loading: false,
            success: false,
            
            init() {
                this.loadCart();
                // Listen for cross-tab updates or if something else modifies it
                window.addEventListener('storage', () => this.loadCart());
            },
            
            loadCart() {
                this.cart = JSON.parse(localStorage.getItem('lessence_cart') || '[]');
                this.calculateTotals();
            },
            
            calculateTotals() {
                this.subtotal = this.cart.reduce((acc, item) => acc + (item.price * item.qty), 0);
                this.tax = this.subtotal * 0.10; // 10% mock tax
                // Free shipping if subtotal > 300, else 15
                this.shipping = this.subtotal > 300 || this.subtotal === 0 ? 0 : 15.00;
                this.total = this.subtotal + this.tax + this.shipping;
                
                // Update global header counter
                window.dispatchEvent(new CustomEvent('cart-updated'));
            },
            
            removeItem(index) {
                this.cart.splice(index, 1);
                localStorage.setItem('lessence_cart', JSON.stringify(this.cart));
                this.calculateTotals();
                
                window.dispatchEvent(new CustomEvent('show-toast', { 
                    detail: { message: 'ITEM REMOVED FROM CART' } 
                }));
            },
            
            completeOrder() {
                if (this.cart.length === 0) return;
                this.loading = true;
                
                // Mock network request
                setTimeout(() => {
                    this.loading = false;
                    this.success = true;
                    
                    // Clear cart
                    this.cart = [];
                    localStorage.setItem('lessence_cart', JSON.stringify(this.cart));
                    this.calculateTotals();
                    
                    // Scroll to top
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }, 2000);
            }
         }" 
         class="min-h-screen bg-[#FBF9F2]">
         
        <!-- Header Section -->
        <div class="w-full bg-brand-cream border-b border-brand-muted/10 pt-16 pb-12">
            <div class="max-w-[1280px] mx-auto px-6 md:px-20">
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">SECURE CHECKOUT</span>
                    <h1 class="font-serif text-3xl md:text-5xl font-bold text-brand-charcoal uppercase tracking-wide">
                        Your Cart
                    </h1>
                </div>
            </div>
        </div>

        <div class="max-w-[1280px] mx-auto px-6 md:px-20 py-16">
            
            <!-- Empty Cart State -->
            <div x-show="cart.length === 0 && !success" 
                 x-cloak 
                 class="w-full py-20 flex flex-col items-center justify-center gap-6 text-center border border-brand-muted/10 bg-white shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-16 h-16 text-brand-muted/40">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                </svg>
                <div class="flex flex-col gap-2">
                    <h3 class="font-serif text-2xl font-bold text-brand-charcoal uppercase">Your Cart is Empty</h3>
                    <p class="text-sm text-brand-body font-sans tracking-wide">Discover our olfactory collections and find your signature scent.</p>
                </div>
                <a href="{{ url('/') }}" class="mt-4 bg-[#1B1C18] text-[#E9C349] hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-xs tracking-widest px-8 py-3.5 uppercase rounded-[2px] shadow-md">
                    Explore Collections
                </a>
            </div>

            <!-- Success State -->
            <div x-show="success" 
                 x-cloak 
                 class="w-full py-24 flex flex-col items-center justify-center gap-6 text-center border border-brand-gold/20 bg-brand-light-gold/30 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-brand-gold">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                </svg>
                <div class="flex flex-col gap-2">
                    <h3 class="font-serif text-3xl font-bold text-brand-charcoal uppercase tracking-wide">Thank You</h3>
                    <p class="text-sm text-brand-body font-sans tracking-wide">Your order has been successfully placed. A confirmation email is on its way.</p>
                </div>
                <a href="{{ url('/') }}" class="mt-4 border border-brand-gold text-brand-gold hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-xs tracking-widest px-8 py-3.5 uppercase rounded-[2px] shadow-sm">
                    Return to Homepage
                </a>
            </div>

            <!-- Cart Layout Grid -->
            <div x-show="cart.length > 0 && !success" class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start" x-cloak>
                
                <!-- Left Column: Order Summary (Items) -->
                <div class="lg:col-span-7 flex flex-col gap-8">
                    <h2 class="text-sm font-semibold tracking-widest text-brand-charcoal uppercase border-b border-brand-muted/10 pb-4">
                        Order Summary (<span x-text="cart.length"></span>)
                    </h2>

                    <!-- Cart Items Loop -->
                    <div class="flex flex-col gap-6">
                        <template x-for="(item, index) in cart" :key="item.id + '-' + index">
                            <div class="flex gap-6 items-start py-6 border-b border-brand-muted/10 bg-white p-4 shadow-sm group relative">
                                
                                <!-- Product Image -->
                                <div class="w-24 md:w-32 aspect-square bg-brand-sand overflow-hidden border border-brand-muted/10">
                                    <img :src="item.image" alt="Product Image" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                </div>

                                <!-- Product Details -->
                                <div class="flex-grow flex flex-col gap-2">
                                    <div class="flex justify-between items-start">
                                        <h3 class="font-serif text-xl font-bold text-brand-charcoal uppercase" x-text="item.name"></h3>
                                        <span class="text-sm font-bold text-brand-gold font-sans tracking-wide" x-text="'$' + (item.price * item.qty).toFixed(2)"></span>
                                    </div>
                                    <p class="text-xs font-semibold tracking-widest text-brand-muted uppercase" x-text="'Volume: ' + item.size"></p>
                                    <p class="text-xs font-semibold tracking-widest text-brand-muted uppercase" x-text="'Qty: ' + item.qty"></p>
                                    
                                    <!-- Remove Action -->
                                    <button @click="removeItem(index)" class="mt-auto text-[10px] text-brand-muted hover:text-red-500 font-semibold tracking-widest uppercase flex items-center gap-1 transition-colors self-start underline underline-offset-4">
                                        Remove
                                    </button>
                                </div>

                            </div>
                        </template>
                    </div>

                    <!-- Secure Shopping Notice -->
                    <div class="flex items-start gap-3 mt-4 bg-brand-sand/50 p-6 border border-brand-muted/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-brand-gold flex-shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <p class="text-xs text-brand-body font-sans tracking-wide leading-relaxed">
                            Your transaction is fully encrypted and secure. L'ESSENCE respects your privacy and ensures all data is handled with the utmost confidentiality.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Payment & Shipping Details -->
                <div class="lg:col-span-5 bg-brand-cream border border-brand-muted/10 p-8 shadow-md sticky top-28">
                    
                    <h2 class="text-sm font-semibold tracking-widest text-brand-charcoal uppercase mb-6">
                        Payment & Shipping
                    </h2>

                    <!-- Form Simulation -->
                    <form @submit.prevent="completeOrder()" class="flex flex-col gap-6">
                        
                        <!-- Shipping Section -->
                        <div class="flex flex-col gap-4">
                            <span class="text-[10px] font-bold tracking-widest text-brand-gold uppercase">Shipping Details</span>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" placeholder="First Name" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors">
                                <input type="text" placeholder="Last Name" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors">
                            </div>
                            
                            <input type="text" placeholder="Full Address" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" placeholder="City" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors">
                                <input type="text" placeholder="Postal Code" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors">
                            </div>
                        </div>

                        <div class="w-full h-[1px] bg-brand-muted/10 my-2"></div>

                        <!-- Payment Section -->
                        <div class="flex flex-col gap-4">
                            <span class="text-[10px] font-bold tracking-widest text-brand-gold uppercase">Payment Method</span>
                            
                            <!-- Card Mock -->
                            <div class="flex items-center gap-3 border border-brand-gold bg-brand-light-gold/20 p-4 rounded-[2px]">
                                <input type="radio" checked class="accent-brand-gold w-4 h-4">
                                <span class="text-xs font-semibold tracking-widest text-brand-charcoal uppercase">Credit / Debit Card</span>
                            </div>

                            <input type="text" placeholder="Card Number" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors" pattern="\d{16}" title="16 digit card number">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" placeholder="MM/YY" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors">
                                <input type="text" placeholder="CVC" required class="w-full bg-[#FBF9F2] border border-brand-muted/20 focus:border-brand-gold py-3 px-4 text-xs tracking-wider uppercase text-brand-charcoal outline-none placeholder-brand-muted/50 rounded-[2px] transition-colors">
                            </div>
                        </div>

                        <!-- Calculations -->
                        <div class="flex flex-col gap-3 bg-white p-6 border border-brand-muted/10 shadow-sm mt-2">
                            <div class="flex justify-between items-center text-xs tracking-widest font-semibold uppercase text-brand-muted">
                                <span>Subtotal</span>
                                <span x-text="'$' + subtotal.toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between items-center text-xs tracking-widest font-semibold uppercase text-brand-muted">
                                <span>Shipping <span class="lowercase normal-case font-normal">(Free over $300)</span></span>
                                <span x-text="shipping === 0 ? 'FREE' : '$' + shipping.toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between items-center text-xs tracking-widest font-semibold uppercase text-brand-muted pb-4 border-b border-brand-muted/10">
                                <span>Estimated Tax</span>
                                <span x-text="'$' + tax.toFixed(2)"></span>
                            </div>
                            
                            <div class="flex justify-between items-center text-sm tracking-widest font-bold uppercase text-brand-charcoal pt-2">
                                <span>Total</span>
                                <span class="text-brand-gold text-lg" x-text="'$' + total.toFixed(2)"></span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                :disabled="loading"
                                class="w-full mt-4 bg-[#1B1C18] text-[#FBF9F2] hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-sm tracking-widest py-5 uppercase text-center shadow-lg focus:outline-none cursor-pointer flex items-center justify-center gap-2 rounded-[2px] disabled:opacity-70 disabled:cursor-wait">
                            
                            <!-- Spinner (Alpine) -->
                            <svg x-show="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" x-cloak>
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            
                            <span x-text="loading ? 'Processing...' : 'Complete Order'"></span>
                        </button>
                        
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-layout>
