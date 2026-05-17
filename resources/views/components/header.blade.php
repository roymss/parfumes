<header x-data="{ mobileMenuOpen: false, searchOpen: false }" class="sticky top-0 z-40 w-full h-[81px] bg-brand-cream/95 backdrop-blur-md border-b border-brand-muted/10">
    <div class="max-w-[1280px] h-full mx-auto px-6 md:px-20 flex items-center justify-between relative">
        
        <!-- Left Side: Navigation Links (Desktop) -->
        <nav class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-xs font-semibold tracking-widest {{ request()->routeIs('home') ? 'text-brand-gold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[1px] after:bg-brand-gold' : 'text-brand-body' }} hover:text-brand-gold-active transition-colors duration-200 uppercase relative py-2">
                Collections
            </a>
            <a href="{{ route('products') }}" class="text-xs font-semibold tracking-widest {{ request()->routeIs('products') ? 'text-brand-gold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[1px] after:bg-brand-gold' : 'text-brand-body' }} hover:text-brand-gold-active transition-colors duration-200 uppercase relative py-2">
                Products
            </a>
            <a href="{{ route('journal') }}" class="text-xs font-semibold tracking-widest {{ request()->routeIs('journal') ? 'text-brand-gold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[1px] after:bg-brand-gold' : 'text-brand-body' }} hover:text-brand-gold-active transition-colors duration-200 uppercase relative py-2">
                Journal
            </a>
        </nav>

        <!-- Mobile Menu Toggle Button -->
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-brand-charcoal focus:outline-none p-1" aria-label="Toggle menu">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
            </svg>
        </button>

        <!-- Center: Brand Logo -->
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
            <a href="{{ route('home') }}" class="font-serif text-3xl md:text-[40px] font-semibold text-brand-gold uppercase tracking-wider select-none hover:opacity-90 transition-opacity">
                L'essence
            </a>
        </div>

        <!-- Right Side: Action Icons -->
        <div class="flex items-center gap-4 md:gap-6">
            <!-- Search Trigger -->
            <button @click="searchOpen = !searchOpen" class="text-brand-body hover:text-brand-gold-active transition-colors p-1" aria-label="Search">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[20px] h-[20px]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                </svg>
            </button>

            <!-- Profile (Desktop Only) -->
            <a href="{{ route('profile') }}" class="hidden md:block {{ request()->routeIs('profile') || request()->routeIs('login') ? 'text-brand-gold' : 'text-brand-body' }} hover:text-brand-gold-active transition-colors p-1" aria-label="Account">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[20px] h-[20px]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
            </a>

            <!-- Cart Trigger with Dynamic Alpine counter -->
            <a href="/cart"
               x-data="{ 
                        count: 0, 
                        init() {
                            this.updateCount();
                        },
                        updateCount() {
                            let cart = JSON.parse(localStorage.getItem('lessence_cart') || '[]');
                            this.count = cart.reduce((acc, item) => acc + item.qty, 0);
                        },
                        handleAddToCart(e) {
                            let cart = JSON.parse(localStorage.getItem('lessence_cart') || '[]');
                            let item = e.detail;
                            let existing = cart.find(i => i.id === item.id);
                            if(existing) {
                                existing.qty += item.qty;
                            } else {
                                cart.push(item);
                            }
                            localStorage.setItem('lessence_cart', JSON.stringify(cart));
                            this.updateCount();
                        }
                    }" 
                    @add-to-cart.window="handleAddToCart($event)"
                    @cart-updated.window="updateCount()"
                    class="text-brand-body hover:text-brand-gold-active transition-colors p-1 relative" 
                    aria-label="Cart">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[20px] h-[20px]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                </svg>
                <!-- Badge -->
                <span x-show="count > 0" 
                      x-text="count" 
                      class="absolute -top-1.5 -right-1.5 bg-brand-gold text-[#FBF9F2] text-[9px] font-bold w-4.5 h-4.5 rounded-full flex items-center justify-center border border-[#FBF9F2] shadow-sm transform scale-100 transition-all duration-300"
                      x-transition:enter="ease-out duration-300 scale-0"
                      x-transition:enter-end="scale-100"
                      x-cloak>
                </span>
            </a>
        </div>
    </div>

    <!-- Search Overlay -->
    <div x-show="searchOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="searchOpen = false" 
         class="absolute top-[81px] left-0 w-full bg-brand-cream border-b border-brand-muted/10 py-6 px-6 md:px-20 z-50 shadow-md"
         x-cloak>
        <div class="max-w-2xl mx-auto flex items-center gap-4">
            <input type="text" placeholder="SEARCH EXCLUSIF PERFUMES..." class="flex-grow border-b border-brand-muted/30 focus:border-brand-gold py-2 px-1 text-xs tracking-widest uppercase text-brand-charcoal outline-none bg-transparent placeholder-brand-muted/60" autofocus>
            <button @click="searchOpen = false" class="text-brand-muted hover:text-brand-charcoal text-xs tracking-wider uppercase font-semibold">CLOSE</button>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <template x-teleport="body">
        <div x-show="mobileMenuOpen" class="fixed inset-0 md:hidden" style="z-index: 9999;" x-cloak>
        <!-- Overlay -->
        <div class="fixed inset-0 backdrop-blur-sm" style="background-color: rgba(27, 28, 24, 0.3); z-index: 10000;" @click="mobileMenuOpen = false"></div>
        
        <!-- Drawer Panel -->
        <div class="fixed top-0 left-0 bottom-0 w-4/5 max-w-xs shadow-2xl p-6 flex flex-col justify-between border-r border-brand-muted/15"
             style="background-color: #FBF9F2; z-index: 10001;"
             x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full">
            <div>
                <!-- Drawer Header -->
                <div class="flex items-center justify-between pb-8 border-b border-brand-muted/10">
                    <span class="font-serif text-xl font-bold text-brand-gold uppercase tracking-wider">L'essence</span>
                    <button @click="mobileMenuOpen = false" class="text-brand-muted hover:text-brand-charcoal" aria-label="Close menu">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="flex flex-col gap-6 py-8">
                    <a href="{{ route('home') }}" class="text-sm font-semibold tracking-widest {{ request()->routeIs('home') ? 'text-brand-gold' : 'text-brand-body' }} uppercase hover:opacity-85">Collections</a>
                    <a href="{{ route('products') }}" class="text-sm font-semibold tracking-widest {{ request()->routeIs('products') ? 'text-brand-gold' : 'text-brand-body' }} uppercase hover:opacity-85">Products</a>
                    <a href="{{ route('journal') }}" class="text-sm font-semibold tracking-widest {{ request()->routeIs('journal') ? 'text-brand-gold' : 'text-brand-body' }} uppercase hover:opacity-85">Journal</a>
                    <a href="{{ route('profile') }}" class="text-sm font-semibold tracking-widest {{ request()->routeIs('profile') ? 'text-brand-gold' : 'text-brand-body' }} uppercase hover:opacity-85">My Account</a>
                </nav>
            </div>

            <!-- Drawer Footer -->
            <div class="pt-6 border-t border-brand-muted/10 text-[10px] text-brand-muted font-semibold tracking-wider">
                © 2024 L'ESSENCE PERFUMES
            </div>
        </div>
        </div>
    </template>
</header>
