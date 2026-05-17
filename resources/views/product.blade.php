<x-layout>
    <x-slot:title>L'ESSENCE | {{ $product['name'] }}</x-slot:title>

    <div class="max-w-[1280px] mx-auto px-6 md:px-20 py-8 md:py-16" 
         x-data="{ 
            activeImage: '{{ asset($product['images']['hero']) }}',
            selectedSize: '50ML',
            selectedPrice: 240.00,
            activeThumbIndex: 0,
            updateSize(volume, price) {
                this.selectedSize = volume;
                this.selectedPrice = price;
            },
            addToCart() {
                window.dispatchEvent(new CustomEvent('add-to-cart', {
                    detail: {
                        id: '{{ Str::slug($product['name']) }}-' + this.selectedSize,
                        name: '{{ addslashes($product['name']) }}',
                        price: this.selectedPrice,
                        image: this.activeImage,
                        size: this.selectedSize,
                        qty: 1
                    }
                }));
                window.dispatchEvent(new CustomEvent('show-toast', { 
                    detail: { message: '{{ addslashes($product['name']) }} (' + this.selectedSize + ') added to cart' } 
                }));
            }
         }">

        <!-- Back to Catalog Link -->
        <div class="mb-8 md:mb-12">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold transition-colors duration-300 uppercase">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back to Collection
            </a>
        </div>

        <!-- Grid Container for Main Product Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            
            <!-- Left Side: Hero Image Container (7 Cols on large screen) -->
            <div class="lg:col-span-7 flex flex-col gap-6 w-full">
                <!-- Large Main Hero Display -->
                <div class="w-full bg-brand-sand aspect-[627/783] overflow-hidden border border-brand-muted/10 relative shadow-sm group">
                    <img :src="activeImage" 
                         alt="{{ $product['name'] }} Hero" 
                         class="w-full h-full object-cover object-center transition-all duration-500 ease-out group-hover:scale-[1.015]">
                    
                    <!-- Premium Collection Badge on Hero -->
                    <span class="absolute top-6 left-6 bg-brand-cream/80 backdrop-blur-[4px] border border-brand-muted/10 text-[10px] tracking-widest font-semibold px-3 py-1.5 uppercase text-brand-charcoal select-none shadow-sm">
                        {{ $product['collection'] }}
                    </span>
                </div>

                <!-- Thumbnail strip -->
                <div class="grid grid-cols-4 gap-4 w-full">
                    <!-- Iterative Thumbnails -->
                    @foreach($product['images']['thumbnails'] as $index => $thumb)
                        <button @click="activeImage = '{{ asset($thumb) }}'; activeThumbIndex = {{ $index }}"
                                class="aspect-square bg-brand-gray-thumb overflow-hidden border-2 focus:outline-none transition-all duration-300 relative group"
                                :class="activeThumbIndex === {{ $index }} ? 'border-brand-gold ring-1 ring-brand-gold/20 scale-[1.02] shadow-sm' : 'border-brand-muted/15 opacity-80 hover:opacity-100'">
                            <img src="{{ asset($thumb) }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover object-center">
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Right Side: Product Details Column (5 Cols on large screen) -->
            <div class="lg:col-span-5 flex flex-col gap-8 w-full">
                
                <!-- Header Info (Category, Name, Price) -->
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-semibold tracking-widest text-brand-muted uppercase">
                        {{ $product['collection'] }}
                    </span>
                    <h1 class="font-serif text-4xl md:text-5xl lg:text-[64px] font-bold text-brand-charcoal tracking-wide leading-tight mt-1">
                        {{ $product['name'] }}
                    </h1>
                    <!-- Price Tag dynamically bound to Alpine -->
                    <div class="text-lg md:text-xl font-medium text-brand-gold font-sans tracking-wide mt-2">
                        <span x-text="'$' + selectedPrice.toFixed(2)">$240.00</span>
                    </div>
                </div>

                <!-- Product Description -->
                <div class="text-sm md:text-base leading-relaxed text-brand-body font-sans tracking-wide uppercase">
                    {{ $product['description'] }}
                </div>

                <!-- Scent Notes Visual Timeline (Olfactory Pyramid) -->
                <div class="flex flex-col gap-6 border-y border-brand-muted/10 py-8">
                    <h3 class="text-xs font-semibold tracking-widest text-brand-charcoal uppercase">
                        Olfactory Pyramid
                    </h3>

                    <!-- Custom timeline wrapper -->
                    <div class="relative flex flex-col gap-8 pl-8 border-l border-brand-gold/20 ml-2.5">
                        
                        <!-- Loop Olfactory Pyramid notes -->
                        @foreach($product['olfactory_pyramid'] as $key => $pyramid)
                            <div class="relative flex flex-col gap-3">
                                <!-- Dynamic Timeline Circle Bullet -->
                                <span class="absolute left-[-37px] top-[4px] w-3.5 h-3.5 rounded-full border-2 border-[#FBF9F2] shadow-sm transition-transform duration-300 hover:scale-125 cursor-pointer"
                                      style="background-color: {{ $pyramid['color'] }};"
                                      title="{{ $pyramid['label'] }}">
                                </span>

                                <!-- Notes Label -->
                                <span class="text-[10px] tracking-widest font-semibold text-brand-muted uppercase leading-none">
                                    {{ $pyramid['label'] }}
                                </span>

                                <!-- Notes Items Grid -->
                                <div class="flex flex-wrap gap-2.5">
                                    @foreach($pyramid['items'] as $item)
                                        <x-scent-badge :note="$item" />
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <!-- Size Selector Options -->
                <div class="flex flex-col gap-4">
                    <h3 class="text-xs font-semibold tracking-widest text-brand-charcoal uppercase">
                        Select Volume
                    </h3>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach($product['sizes'] as $size)
                            <button @click="updateSize('{{ $size['volume'] }}', {{ $size['price'] }})"
                                    class="border text-xs md:text-sm font-semibold tracking-widest py-3 text-center focus:outline-none transition-all duration-300 uppercase rounded-[2px]"
                                    :class="selectedSize === '{{ $size['volume'] }}' 
                                            ? 'border-brand-gold bg-brand-light-gold text-brand-gold shadow-sm font-bold scale-[1.01]' 
                                            : 'border-brand-muted/20 hover:border-brand-muted text-brand-charcoal bg-white/40'">
                                {{ $size['volume'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Add to Cart + Actions Wrapper -->
                <div class="flex flex-col gap-5 pt-4">
                    <!-- Main CTA Add to Cart -->
                    <button @click="addToCart()"
                            class="w-full bg-[#1B1C18] text-[#FBF9F2] hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-xs md:text-sm tracking-widest py-4 md:py-5 uppercase text-center shadow-md hover:shadow-lg focus:outline-none cursor-pointer flex items-center justify-center gap-2 rounded-[2px]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        Add to Cart
                    </button>

                    <!-- Utility Buttons (Wishlist & Share) -->
                    <div class="flex items-center justify-between px-2">
                        <!-- Wishlist Trigger -->
                        <button class="inline-flex items-center gap-2 text-[10px] md:text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold transition-colors duration-200 uppercase focus:outline-none group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-3.5 h-3.5 text-brand-muted group-hover:text-brand-gold transition-colors duration-200">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                            Wishlist
                        </button>

                        <!-- Share Trigger -->
                        <button class="inline-flex items-center gap-2 text-[10px] md:text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold transition-colors duration-200 uppercase focus:outline-none group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-3.5 h-3.5 text-brand-muted group-hover:text-brand-gold transition-colors duration-200">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935-2.186 2.25 2.25 0 0 0-3.935 2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
                            </svg>
                            Share
                        </button>
                    </div>
                </div>

                <!-- Collapsible Info Accordions -->
                <div class="flex flex-col gap-1.5 mt-4">
                    <!-- Ingredients Accordion -->
                    <x-accordion title="Ingredients">
                        {{ $product['details']['ingredients'] }}
                    </x-accordion>

                    <!-- Shipping & Returns Accordion -->
                    <x-accordion title="Shipping & Returns">
                        {{ $product['details']['shipping_returns'] }}
                    </x-accordion>
                </div>

            </div>
        </div>

        <!-- Curated For You (Recommendation Section) -->
        <div class="border-t border-brand-muted/15 pt-16 md:pt-24 mt-20 md:mt-32">
            <!-- Section Header -->
            <div class="text-center mb-10 md:mb-16">
                <h2 class="font-serif text-3xl md:text-4xl lg:text-[40px] font-medium text-brand-charcoal tracking-wide">
                    Curated For You
                </h2>
                <div class="w-12 h-[1px] bg-brand-gold mx-auto mt-4"></div>
            </div>

            <!-- Recommendations Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-6 lg:gap-8 items-start justify-items-center">
                @foreach($recommendations as $rec)
                    <x-product-card :product="$rec" />
                @endforeach
            </div>
        </div>

    </div>
</x-layout>
