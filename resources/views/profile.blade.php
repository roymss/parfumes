<x-layout>
    <x-slot:title>L'ESSENCE | My Account</x-slot:title>

    <div class="max-w-[1280px] mx-auto px-6 md:px-20 py-16 bg-[#FBF9F2] min-h-[75vh]">
        
        <!-- Header Page Title -->
        <div class="flex flex-col gap-2 mb-12">
            <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-gold uppercase">PRIVATE CLIENT</span>
            <h2 class="font-serif text-3xl md:text-5xl font-bold text-brand-charcoal uppercase tracking-wide">My Account</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Left Side: User Profile Summary (lg:col-span-4) -->
            <div class="lg:col-span-4 bg-brand-sand border border-brand-muted/15 p-8 flex flex-col items-center gap-6 shadow-sm rounded-[2px]">
                
                <!-- Large Golden Initials Avatar -->
                <div class="w-24 h-24 rounded-full border border-brand-gold flex items-center justify-center bg-[#FBF9F2] shadow-sm">
                    <span class="font-serif text-3xl font-bold text-brand-gold tracking-widest uppercase">
                        {{ substr(auth()->user()->name, 0, 1) }}{{ substr(strrchr(auth()->user()->name, ' '), 1, 1) }}
                    </span>
                </div>

                <!-- User Details -->
                <div class="text-center flex flex-col gap-1.5">
                    <h3 class="font-serif text-2xl font-bold text-brand-charcoal uppercase tracking-wide">
                        {{ auth()->user()->name }}
                    </h3>
                    <p class="text-xs text-brand-body tracking-wider uppercase">
                        {{ auth()->user()->email }}
                    </p>
                    <span class="text-[9px] font-semibold tracking-widest text-brand-gold bg-[#F0EEE7] border border-brand-gold/10 px-3 py-1 uppercase rounded-full inline-block mx-auto mt-2">
                        ELITE CLIENT &bull; CLASSIQUE
                    </span>
                </div>

                <!-- Meta Details -->
                <div class="w-full border-t border-brand-muted/10 pt-5 flex flex-col gap-3 text-[10px] font-semibold text-brand-muted tracking-widest uppercase">
                    <div class="flex justify-between">
                        <span>CLIENT SINCE</span>
                        <span class="text-brand-charcoal">{{ strtoupper(auth()->user()->created_at->format('F Y')) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>PREFFERED NOTE</span>
                        <span class="text-brand-gold">WOODY &bull; ORIENTAL</span>
                    </div>
                </div>

                <!-- Admin Dashboard Access -->
                @if(auth()->user()->email === 'admin@essence.com')
                <a href="{{ route('admin.dashboard') }}" 
                   class="w-full bg-brand-charcoal text-[#E9C349] hover:bg-brand-gold hover:text-white text-center font-semibold text-[10px] tracking-widest py-3 uppercase rounded-[2px] transition-all duration-300 mt-2 block">
                    OPEN ADMIN DASHBOARD
                </a>
                @endif

                <!-- Logout Trigger -->
                <form action="{{ route('logout') }}" method="POST" class="w-full mt-2">
                    @csrf
                    <button type="submit" 
                            class="w-full bg-transparent hover:bg-brand-charcoal border border-brand-charcoal text-brand-charcoal hover:text-[#E9C349] font-semibold text-[10px] tracking-widest py-3 uppercase rounded-[2px] transition-all duration-300">
                        SIGN OUT ACCOUNT
                    </button>
                </form>

            </div>

            <!-- Right Side: Order History & Details (lg:col-span-8) -->
            <div class="lg:col-span-8 flex flex-col gap-10">
                
                <!-- Order History Container -->
                <div class="bg-brand-sand border border-brand-muted/15 p-8 flex flex-col gap-6 shadow-sm rounded-[2px]">
                    <h4 class="font-serif text-xl font-bold text-brand-charcoal uppercase tracking-wide pb-4 border-b border-brand-muted/10">
                        Order History
                    </h4>

                    <!-- Orders List -->
                    <div class="flex flex-col gap-6">
                        
                        <!-- Order Item 1 -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-5 bg-[#FBF9F2] border border-brand-muted/10 rounded-[2px] transition-all hover:shadow-md">
                            <div class="flex flex-col gap-1">
                                <span class="text-[10px] font-semibold tracking-widest text-brand-gold uppercase">ORDER #LES-9821</span>
                                <h5 class="font-serif text-lg font-bold text-brand-charcoal uppercase tracking-wide">AMBER NUIT (50ML)</h5>
                                <p class="text-[10px] font-semibold text-brand-muted tracking-wider uppercase">PLACED ON MAY 14, 2024</p>
                            </div>
                            
                            <div class="flex items-center justify-between md:justify-end gap-6">
                                <div class="text-right">
                                    <span class="text-sm font-bold text-brand-charcoal tracking-widest block font-sans">$240.00</span>
                                    <span class="text-[9px] font-semibold text-brand-gold uppercase tracking-widest">SHIPPED &bull; DHL EXPRESS</span>
                                </div>
                                <a href="#" class="border border-brand-gold/30 hover:border-brand-gold text-brand-gold hover:text-brand-gold-active text-[10px] font-bold tracking-widest px-4 py-2 uppercase rounded-[2px] transition-colors">
                                    TRACK
                                </a>
                            </div>
                        </div>

                        <!-- Order Item 2 -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-5 bg-[#FBF9F2] border border-brand-muted/10 rounded-[2px] transition-all hover:shadow-md">
                            <div class="flex flex-col gap-1">
                                <span class="text-[10px] font-semibold tracking-widest text-brand-gold uppercase">ORDER #LES-9402</span>
                                <h5 class="font-serif text-lg font-bold text-brand-charcoal uppercase tracking-wide">SANDALWOOD SILK (50ML)</h5>
                                <p class="text-[10px] font-semibold text-brand-muted tracking-wider uppercase">PLACED ON MARCH 10, 2024</p>
                            </div>
                            
                            <div class="flex items-center justify-between md:justify-end gap-6">
                                <div class="text-right">
                                    <span class="text-sm font-bold text-brand-charcoal tracking-widest block font-sans">$195.00</span>
                                    <span class="text-[9px] font-semibold text-brand-muted uppercase tracking-widest">DELIVERED &bull; DHL EXPRESS</span>
                                </div>
                                <a href="#" class="border border-brand-gold/30 hover:border-brand-gold text-brand-gold hover:text-brand-gold-active text-[10px] font-bold tracking-widest px-4 py-2 uppercase rounded-[2px] transition-colors">
                                    INVOICE
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Addresses Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Billing Address Card -->
                    <div class="bg-brand-sand border border-brand-muted/15 p-6 flex flex-col gap-4 shadow-sm rounded-[2px]">
                        <h5 class="font-serif text-base font-bold text-brand-charcoal uppercase tracking-wide border-b border-brand-muted/10 pb-2">
                            Default Billing Address
                        </h5>
                        <div class="text-[11px] font-medium text-brand-body leading-relaxed uppercase tracking-wider">
                            <p class="font-bold text-brand-charcoal">Alexander Mercer</p>
                            <p>Suite 402, Elite Towers</p>
                            <p>Beverly Hills, CA 90210</p>
                            <p>United States</p>
                            <p class="mt-2 font-semibold">T: +1 (555) 019-2831</p>
                        </div>
                    </div>

                    <!-- Shipping Address Card -->
                    <div class="bg-brand-sand border border-brand-muted/15 p-6 flex flex-col gap-4 shadow-sm rounded-[2px]">
                        <h5 class="font-serif text-base font-bold text-brand-charcoal uppercase tracking-wide border-b border-brand-muted/10 pb-2">
                            Default Shipping Address
                        </h5>
                        <div class="text-[11px] font-medium text-brand-body leading-relaxed uppercase tracking-wider">
                            <p class="font-bold text-brand-charcoal">Alexander Mercer</p>
                            <p>Suite 402, Elite Towers</p>
                            <p>Beverly Hills, CA 90210</p>
                            <p>United States</p>
                            <p class="mt-2 font-semibold">T: +1 (555) 019-2831</p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</x-layout>
