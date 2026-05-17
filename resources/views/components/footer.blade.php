<footer class="w-full bg-brand-sand border-t border-brand-muted/15 py-12 md:py-16 mt-20">
    <div class="max-w-[1280px] mx-auto px-6 md:px-20 flex flex-col items-center gap-8 text-center">
        
        <!-- Brand Wordmark -->
        <div>
            <a href="{{ route('home') }}" class="font-serif text-2xl md:text-[32px] font-medium text-brand-gold uppercase tracking-wider select-none hover:opacity-85 transition-opacity">
                L'essence
            </a>
        </div>

        <!-- Links Navigation -->
        <nav class="flex flex-wrap items-center justify-center gap-x-8 gap-y-4 max-w-2xl">
            <a href="{{ route('home') }}" class="text-[11px] md:text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold-active transition-colors duration-200 uppercase">
                Collections
            </a>
            <a href="{{ route('journal') }}" class="text-[11px] md:text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold-active transition-colors duration-200 uppercase">
                Our Story
            </a>
            <a href="{{ route('journal') }}" class="text-[11px] md:text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold-active transition-colors duration-200 uppercase">
                Journal
            </a>
            <a href="#" class="text-[11px] md:text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold-active transition-colors duration-200 uppercase">
                Contact
            </a>
            <a href="#" class="text-[11px] md:text-xs font-semibold tracking-widest text-brand-muted hover:text-brand-gold-active transition-colors duration-200 uppercase">
                Shipping
            </a>
        </nav>

        <!-- Divider Line -->
        <div class="w-16 h-[1px] bg-brand-muted/20"></div>

        <!-- Social Icons (Stylized SVG placeholders) -->
        <div class="flex items-center gap-5">
            <a href="#" class="text-brand-muted hover:text-brand-gold-active transition-colors" aria-label="Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[18px] h-[18px]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                </svg>
            </a>
            <a href="#" class="text-brand-muted hover:text-brand-gold-active transition-colors" aria-label="Pinterest">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[18px] h-[18px]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 19.5L7.5 16.5V3.75M12 3v13.5" />
                </svg>
            </a>
            <a href="#" class="text-brand-muted hover:text-brand-gold-active transition-colors" aria-label="Facebook">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[18px] h-[18px]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                </svg>
            </a>
        </div>

        <!-- Copyright -->
        <div class="text-[9px] md:text-[10px] font-semibold text-brand-muted tracking-widest uppercase">
            © 2024 L'ESSENCE PERFUMES. ALL RIGHTS RESERVED.
        </div>
    </div>
</footer>
