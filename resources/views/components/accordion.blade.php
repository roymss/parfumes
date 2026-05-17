@props(['title'])

<div x-data="{ open: false }" class="w-full border-t border-brand-muted/15 py-4 select-none">
    <!-- Toggle Header -->
    <button @click="open = !open" class="w-full flex items-center justify-between py-2 text-left group focus:outline-none" aria-label="Toggle {{ $title }}">
        <span class="font-sans text-[11px] md:text-xs font-semibold tracking-widest text-brand-charcoal group-hover:text-brand-gold transition-colors duration-200 uppercase">
            {{ $title }}
        </span>
        <!-- Rotate Vector Plus/Minus Icon -->
        <span class="text-brand-muted group-hover:text-brand-gold transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" 
                 class="w-3.5 h-3.5 transform transition-transform duration-300"
                 :class="open ? 'rotate-45 text-brand-gold' : 'rotate-0'">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
        </span>
    </button>

    <!-- Collapsible Content -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 max-h-0 overflow-hidden"
         x-transition:enter-end="opacity-100 max-h-[500px] overflow-hidden"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 max-h-[500px] overflow-hidden"
         x-transition:leave-end="opacity-0 max-h-0 overflow-hidden"
         class="mt-3 overflow-hidden text-xs md:text-[13px] font-medium leading-relaxed text-brand-body font-sans tracking-wide pr-6 uppercase"
         x-cloak>
        {{ $slot }}
    </div>
</div>
