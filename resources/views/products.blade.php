<x-layout>
    <x-slot:title>L'ESSENCE | Haute Parfumerie</x-slot:title>

    <div class="max-w-[1280px] mx-auto px-6 md:px-20 py-16 bg-[#FBF9F2] min-h-[80vh]"
         x-data="{ 
             activeFamily: 'ALL', 
             search: '',
             products: {{ json_encode($products) }}
         }">
        
        <!-- Header Page Title -->
        <div class="flex flex-col items-center text-center gap-2 mb-12">
            <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-gold uppercase">THE COMPLETE COLLECTION</span>
            <h2 class="font-serif text-3xl md:text-5xl font-bold text-brand-charcoal uppercase tracking-wide">HAUTE PARFUMERIE</h2>
            <div class="w-16 h-[1px] bg-brand-gold mt-2"></div>
        </div>

        <!-- Filter Suite & Search Panel -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-12 pb-8 border-b border-brand-muted/10">
            
            <!-- Scent Family Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2.5">
                <template x-for="family in ['ALL', 'WOODY', 'FLORAL', 'ORIENTAL', 'FRESH']" :key="family">
                    <button @click="activeFamily = family"
                            :class="activeFamily === family 
                                ? 'bg-brand-gold text-[#FBF9F2] border-brand-gold' 
                                : 'bg-transparent text-brand-body border-brand-charcoal/20 hover:border-brand-gold hover:text-brand-gold-active'"
                            class="px-5 py-2 border text-[10px] font-semibold tracking-widest uppercase transition-all duration-300 rounded-[2px]"
                            x-text="family">
                    </button>
                </template>
            </div>

            <!-- Instant Search Bar -->
            <div class="relative w-full lg:max-w-xs">
                <input type="text" 
                       x-model="search" 
                       placeholder="SEARCH FRAGRANCES..." 
                       class="w-full bg-brand-sand border border-brand-charcoal/15 focus:border-brand-gold outline-none pl-4 pr-10 py-3 text-[10px] tracking-wider text-brand-charcoal uppercase rounded-[2px] transition-colors placeholder-brand-muted/50">
                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-brand-muted pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                    </svg>
                </div>
            </div>

        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
            
            <template x-for="prod in products" :key="prod.slug">
                <!-- Product Card (Matches active filter and search query) -->
                <div x-show="(activeFamily === 'ALL' || prod.family === activeFamily) && (prod.name.toLowerCase().includes(search.toLowerCase()) || prod.description.toLowerCase().includes(search.toLowerCase()))"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="group bg-brand-sand border border-brand-muted/10 p-6 flex flex-col justify-between hover:border-brand-gold/30 transition-all duration-300 hover:shadow-md rounded-[2px]">
                    
                    <div>
                        <!-- Product Image Area -->
                        <div class="w-full aspect-[4/5] bg-[#FBF9F2] border border-brand-muted/5 flex items-center justify-center p-6 overflow-hidden relative rounded-[1px]">
                            <img :src="prod.image" 
                                 :alt="prod.name" 
                                 class="w-4/5 h-4/5 object-contain transition-transform duration-700 group-hover:scale-105">
                            
                            <!-- Exclusifs Tag -->
                            <span class="absolute top-4 left-4 text-[8px] font-bold tracking-widest text-[#E9C349] bg-brand-charcoal px-2 py-1 uppercase rounded-[1px]">
                                LES EXCLUSIFS
                            </span>
                        </div>

                        <!-- Product Scent Family Info -->
                        <span class="text-[9px] font-bold text-brand-gold tracking-widest uppercase block mt-5" x-text="prod.note"></span>
                        
                        <!-- Scent Name -->
                        <h3 class="font-serif text-2xl font-bold text-brand-charcoal uppercase tracking-wide mt-1.5" x-text="prod.name"></h3>
                        
                        <!-- Description -->
                        <p class="text-[11px] text-brand-body leading-relaxed mt-3 uppercase tracking-wider font-medium line-clamp-2" x-text="prod.description"></p>
                    </div>

                    <!-- Actions Panel -->
                    <div class="flex flex-col gap-2.5 mt-6 pt-5 border-t border-brand-muted/10">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-[10px] font-semibold text-brand-muted tracking-widest uppercase">Base Bottle</span>
                            <span class="text-sm font-bold text-brand-charcoal tracking-wider font-sans" x-text="'$' + parseFloat(prod.price).toFixed(2)"></span>
                        </div>

                        <!-- Discover Scent CTA -->
                        <a :href="'/product/' + prod.slug" 
                           class="w-full bg-brand-charcoal text-[#E9C349] hover:bg-brand-gold hover:text-white text-center transition-all duration-300 font-semibold text-[10px] tracking-widest py-3 uppercase rounded-[2px] block">
                            DISCOVER SCENT
                        </a>

                        <!-- WhatsApp Order CTA -->
                        <a :href="'https://wa.me/6281234567890?text=Hello%20L\'ESSENCE%2C%20I%20would%20like%20to%20order%20the%20elite%20' + encodeURIComponent(prod.name) + '%20fragrance.'"
                           target="_blank"
                           class="w-full bg-transparent hover:bg-brand-charcoal border border-brand-charcoal text-brand-charcoal hover:text-[#E9C349] text-center transition-all duration-300 font-semibold text-[10px] tracking-widest py-3 uppercase rounded-[2px] block">
                            ORDER VIA WHATSAPP
                        </a>
                    </div>

                </div>
            </template>

        </div>

    </div>
</x-layout>
