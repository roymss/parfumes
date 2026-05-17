<x-layout>
    <x-slot:title>L'ESSENCE | Timeless Elegance in Every Note</x-slot:title>

    <!-- Top Luxury Hero Section -->
    <div class="relative w-full min-h-[90vh] md:min-h-screen bg-brand-sand flex flex-col justify-center items-center overflow-hidden">
        <!-- Hero Background Image (Retrieved from Figma 1:383) -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/luxury-perfume-hero.png') }}" 
                 alt="Luxury Perfume Hero" 
                 class="w-full h-full object-cover object-center transform scale-100 transition-transform duration-10000 ease-out hover:scale-105">
            <!-- Warm sand glassmorphic backdrop overlay (Figma 1:384) -->
            <div class="absolute inset-0 bg-gradient-to-b from-brand-cream/30 via-brand-sand/15 to-[#FBF9F2]"></div>
        </div>

        <!-- Centered Branding Frame (Figma 1:385) -->
        <div class="relative z-10 max-w-[90%] md:max-w-2xl text-center flex flex-col gap-6 md:gap-8 items-center px-6 py-12 md:py-16 bg-[#FBF9F2]/85 border border-brand-muted/10 shadow-xl rounded-[2px]"
             x-data="{ visible: false }" x-init="setTimeout(() => visible = true, 200)">
            
            <div class="flex flex-col gap-3"
                 x-show="visible" 
                 x-transition:enter="transition ease-out duration-1000"
                 x-transition:enter-start="opacity-0 transform translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0">
                <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-gold uppercase">
                    ESTABLISHED 2024
                </span>
                <!-- Playfair Display Premium Logo (Figma 1:387) -->
                <h1 class="font-serif text-5xl md:text-7xl font-bold text-brand-charcoal tracking-[0.1em] uppercase leading-none select-none">
                    L'ESSENCE
                </h1>
            </div>

            <!-- Tagline Description (Figma 1:389) -->
            <p class="text-sm md:text-lg text-brand-body font-sans tracking-wide leading-relaxed"
               x-show="visible"
               x-transition:enter="transition ease-out duration-1000 delay-300"
               x-transition:enter-start="opacity-0 transform translate-y-4"
               x-transition:enter-end="opacity-100 transform translate-y-0">
                Timeless Elegance in Every Note. Crafted with precision for the modern connoisseur of rare perfumery.
            </p>

            <!-- Gilded CTA Shop Button (Figma 1:390) -->
            <a href="#collection" 
               class="inline-block bg-[#1B1C18] text-[#E9C349] hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-xs md:text-sm tracking-widest px-10 py-4.5 uppercase shadow-md hover:shadow-lg rounded-[2px] transition-transform duration-300 hover:scale-[1.02]"
               x-show="visible"
               x-transition:enter="transition ease-out duration-1000 delay-500"
               x-transition:enter-start="opacity-0 transform translate-y-4"
               x-transition:enter-end="opacity-100 transform translate-y-0">
                SHOP THE COLLECTION
            </a>
        </div>
    </div>

    <!-- Main Content Catalog -->
    <div id="collection" class="max-w-[1280px] mx-auto px-6 md:px-20 py-20 md:py-32 flex flex-col gap-24 md:gap-36">

        <!-- 1. Curated Selection Section (Figma 1:271) -->
        <div class="flex flex-col gap-12 md:gap-20">
            <!-- Section Title & Subtitle -->
            <div class="text-center flex flex-col gap-3">
                <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] text-brand-gold uppercase">
                    CURATED SELECTION
                </span>
                <h2 class="font-serif text-3xl md:text-5xl font-medium text-brand-charcoal tracking-wide">
                    Featured Fragrances
                </h2>
                <div class="w-12 h-[1px] bg-brand-gold mx-auto mt-2"></div>
            </div>

            <!-- Products Vertical Listing (Professional 1-column responsive layout) -->
            <div class="flex flex-col gap-16 md:gap-28">
                @foreach($featuredProducts as $index => $prod)
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center border-b border-brand-muted/10 pb-16 md:pb-24 last:border-b-0 last:pb-0">
                        
                        <!-- Left/Right Alternating Image Block -->
                        <div class="lg:col-span-6 {{ $index % 2 == 1 ? 'lg:order-last' : '' }} w-full">
                            <div class="relative bg-brand-sand aspect-[350/414] overflow-hidden border border-brand-muted/10 group shadow-sm">
                                <img src="{{ asset($prod['image']) }}" 
                                     alt="{{ $prod['name'] }}" 
                                     class="w-full h-full object-cover object-center transition-all duration-500 ease-out group-hover:scale-105">
                                
                                <div class="absolute inset-0 bg-brand-charcoal/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                        </div>

                        <!-- Details Block -->
                        <div class="lg:col-span-6 flex flex-col gap-6 lg:px-8">
                            <!-- Category Badge -->
                            <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-muted uppercase">
                                {{ $prod['note'] }}
                            </span>

                            <!-- Title -->
                            <h3 class="font-serif text-3xl md:text-4xl lg:text-[40px] font-medium text-brand-charcoal tracking-wide mt-1">
                                {{ $prod['name'] }}
                            </h3>

                            <!-- Description -->
                            <p class="text-sm md:text-base leading-relaxed text-brand-body font-sans tracking-wide uppercase">
                                {{ $prod['description'] }}
                            </p>

                            <!-- Pricing -->
                            <div class="text-2xl md:text-3xl font-medium text-brand-gold font-sans tracking-wide">
                                ${{ number_format($prod['price'], 2) }}
                            </div>

                            <!-- Interactive CTAs -->
                            <div class="flex flex-col sm:flex-row gap-4 pt-2">
                                <!-- View Details Dynamic Page -->
                                <a href="{{ route('product.show', ['slug' => $prod['slug']]) }}"
                                   class="flex-1 text-center bg-[#1B1C18] text-[#FBF9F2] hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-xs tracking-widest py-4.5 uppercase shadow-sm hover:shadow-md rounded-[2px]">
                                    VIEW DETAILS
                                </a>

                                <!-- Order via Whatsapp CTA (Figma 1:289) -->
                                <a href="https://wa.me/6281234567890?text=I'd like to order {{ $prod['name'] }}" 
                                   target="_blank"
                                   class="flex-1 text-center border border-[#1B1C18] text-[#1B1C18] hover:bg-[#1B1C18] hover:text-[#FBF9F2] transition-all duration-300 font-semibold text-xs tracking-widest py-4.5 uppercase flex items-center justify-center gap-2 rounded-[2px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a9.05 9.05 0 0 0 5.105-2.073m.033-5.061C19.246 4.755 16 3 12 3c-4.97 0-9 4.03-9 9 0 2.12.735 4.07 1.967 5.622" />
                                    </svg>
                                    ORDER VIA WHATSAPP
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. Olfactory Stories (The Journal) Section -->
        <div class="border-t border-brand-muted/15 pt-20 md:pt-32">
            <!-- Section Title & Subtitle -->
            <div class="text-center flex flex-col gap-3 mb-16 md:mb-24">
                <span class="text-[10px] md:text-xs font-bold tracking-[0.25em] text-brand-gold uppercase">
                    THE JOURNAL
                </span>
                <h2 class="font-serif text-3xl md:text-5xl font-medium text-brand-charcoal tracking-wide">
                    Olfactory Stories
                </h2>
                <div class="w-12 h-[1px] bg-brand-gold mx-auto mt-2"></div>
            </div>

            <!-- Blog Grid (Figma 1:331) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16">
                @foreach($journalPosts as $post)
                    <div class="flex flex-col gap-6 items-start border-l-2 border-brand-gold/20 pl-6 md:pl-8 py-2 relative group">
                        
                        <!-- Small gold timeline dot -->
                        <span class="absolute left-[-6px] top-4 w-2.5 h-2.5 rounded-full bg-brand-gold/40 group-hover:bg-brand-gold transition-colors duration-300"></span>

                        <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-muted uppercase leading-none">
                            {{ $post->category }}
                        </span>

                        <h3 class="font-serif text-2xl md:text-3xl font-medium text-brand-charcoal tracking-wide group-hover:text-brand-gold transition-colors duration-300">
                            {{ $post->title }}
                        </h3>

                        <p class="text-sm md:text-base leading-relaxed text-brand-body font-sans tracking-wide uppercase">
                            {{ $post->excerpt }}
                        </p>

                        <a href="#" 
                           class="inline-flex items-center gap-2 text-xs font-semibold tracking-widest text-[#1B1C18] hover:text-brand-gold transition-colors duration-300 uppercase mt-2 group/link">
                            READ MORE
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 transform transition-transform duration-300 group-hover/link:translate-x-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-layout>
