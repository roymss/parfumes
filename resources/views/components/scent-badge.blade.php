@props(['note'])

@php
    $note = trim($note);
    $lowercaseNote = strtolower($note);
@endphp

<div class="inline-flex items-center gap-2 border border-brand-muted/20 bg-white hover:border-brand-gold hover:bg-brand-sand/30 transition-all duration-300 rounded-[2px] px-3.5 py-1.5 text-xs md:text-sm font-medium text-brand-charcoal select-none group">
    <!-- Dynamic Luxury Icon Mapping -->
    @if(str_contains($lowercaseNote, 'bergamot'))
        <!-- Citrus Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-brand-gold group-hover:scale-110 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m11.314 11.314l.707-.707M12 8.25a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5Z" />
        </svg>
    @elseif(str_contains($lowercaseNote, 'pepper'))
        <!-- Pink Pepper Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-brand-gold group-hover:scale-110 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.467 5.99 5.99 0 0 0-1.925 3.546 5.974 5.974 0 0 1-2.133-1A3.75 3.75 0 0 0 12 18Z" />
        </svg>
    @elseif(str_contains($lowercaseNote, 'rose'))
        <!-- Rose Flower Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-brand-gold group-hover:scale-110 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-.778.099-1.533.284-2.253" />
        </svg>
    @elseif(str_contains($lowercaseNote, 'amber'))
        <!-- Golden Amber Drops -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-brand-gold group-hover:scale-110 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21m8.913-17.653a50.07 50.07 0 0 0-5.176-.369c-.933-.033-1.87-.039-2.803-.02M12 3v18M3 12h18m-9 0a9 9 0 1 1-9-9 9 9 0 0 1 9 9Z" />
        </svg>
    @elseif(str_contains($lowercaseNote, 'patchouli'))
        <!-- Patchouli Leaf Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-brand-gold group-hover:scale-110 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M12 3C7.5 3 3 7.5 3 12c0 3.75 3 6.75 9 9M12 3c4.5 0 9 4.5 9 9 0 3.75-3 6.75-9 9M3 12h18M5.25 7.5c2.25.75 4.5 1.5 6.75 1.5M18.75 7.5c-2.25.75-4.5 1.5-6.75 1.5m0 3c-2.25.75-4.5 1.5-6.75 1.5m6.75-1.5c2.25.75 4.5 1.5 6.75 1.5" />
        </svg>
    @elseif(str_contains($lowercaseNote, 'cedarwood'))
        <!-- Cedar Pine Tree Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-brand-gold group-hover:scale-110 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 11h-5l5 6H4l5-6H4l8-11zM12 20v2" />
        </svg>
    @else
        <!-- Generic Leaf/Scent Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-brand-gold group-hover:scale-110 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.467 5.99 5.99 0 0 0-1.925 3.546 5.974 5.974 0 0 1-2.133-1A3.75 3.75 0 0 0 12 18Z" />
        </svg>
    @endif
    <span class="font-sans text-brand-charcoal text-[13px] md:text-sm tracking-wide font-medium leading-none">{{ $note }}</span>
</div>
