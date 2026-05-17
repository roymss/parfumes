@props(['product'])

<div class="flex flex-col gap-4 w-full max-w-[357px] select-none group" x-data="{ hovered: false }" @mouseenter="hovered = true" @mouseleave="hovered = false">
    <!-- Image Area with Zoom Hover & Quick Add Overlay -->
    <div class="relative w-full h-[360px] md:h-[476px] bg-brand-sand-card overflow-hidden border border-brand-muted/5 transition-all duration-300">
        <!-- Product Image -->
        <img src="{{ asset($product['image']) }}" 
             alt="{{ $product['name'] }}" 
             class="w-full h-full object-cover object-center transform group-hover:scale-[1.03] transition-transform duration-700 ease-out">

        <!-- Hover Quick Add Overlay -->
        <div class="absolute inset-0 bg-brand-charcoal/15 backdrop-blur-[2px] flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none group-hover:pointer-events-auto">
            <button @click="$dispatch('add-to-cart'); $dispatch('show-toast', { message: '{{ $product['name'] }} added to cart' })"
                    class="bg-[#1B1C18] text-[#FBF9F2] text-[10px] tracking-widest font-semibold px-6 py-3 hover:bg-brand-gold hover:text-white transition-colors duration-200 shadow-xl uppercase cursor-pointer pointer-events-auto">
                Quick Add
            </button>
        </div>
    </div>

    <!-- Product Text Details -->
    <div class="flex flex-col items-center justify-center gap-1.5 text-center px-4">
        <!-- Collection -->
        <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-muted uppercase leading-none">
            {{ $product['collection'] }}
        </span>
        <!-- Product Name -->
        <h3 class="font-serif text-sm md:text-base font-semibold text-brand-charcoal tracking-wide uppercase hover:text-brand-gold transition-colors duration-200 leading-snug">
            <a href="#">{{ $product['name'] }}</a>
        </h3>
        <!-- Price -->
        <span class="font-sans text-xs md:text-sm font-semibold text-brand-gold tracking-wide">
            ${{ number_format($product['price'], 2) }}
        </span>
    </div>
</div>
