<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="L'ESSENCE Perfumes - Luxury Exclusif Collections. Recreate the premium fragrance experience.">
    <title>{{ $title ?? "L'ESSENCE | Perfumes" }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <!-- Tailwind v4 + Vite assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js for premium micro-interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased min-h-full flex flex-col bg-[#FBF9F2] text-brand-charcoal font-sans select-none selection:bg-brand-gold selection:text-white opacity-0 transition-opacity duration-300">
    <!-- Main layout structure -->
    <div id="app-container" class="flex-grow flex flex-col justify-between">
        <!-- Reusable Navigation Header -->
        <x-header />

        <!-- Dynamic Page Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Reusable Footer -->
        <x-footer />
    </div>

    <!-- Global Interactive Toast Component -->
    <div x-data="{ 
            show: false, 
            message: '', 
            init() {
                window.addEventListener('show-toast', (e) => {
                    this.message = e.detail.message;
                    this.show = true;
                    setTimeout(() => { this.show = false; }, 3000);
                });
            }
         }" 
         x-show="show" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
         x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-[#1B1C18] text-[#FBF9F2] shadow-2xl border border-brand-gold/20 p-4 flex items-center justify-between"
         x-cloak>
        <div class="flex items-center gap-3">
            <span class="w-2 h-2 rounded-full bg-brand-gold-active animate-ping"></span>
            <p class="text-xs font-semibold uppercase tracking-wider font-sans" x-text="message"></p>
        </div>
        <button @click="show = false" class="text-brand-muted hover:text-brand-gold-active text-sm ml-4 transition-colors font-bold">&times;</button>
    </div>

    <!-- Premium SPA Dynamic Page Swapper Script -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Initial body fade-in
            document.body.classList.remove('opacity-0');
            document.body.classList.add('opacity-100');

            // Dispatch dynamic session toasts if flashed from redirects
            @if(session('toast'))
                setTimeout(() => {
                    window.dispatchEvent(new CustomEvent('show-toast', { 
                        detail: { message: '{{ session('toast') }}' } 
                    }));
                }, 400);
            @endif

            // Intercept internal page link triggers
            document.addEventListener('click', (e) => {
                const link = e.target.closest('a');
                if (link && link.href && link.href.startsWith(window.location.origin) && !link.href.includes('/admin') && !link.hash && link.target !== '_blank') {
                    e.preventDefault();
                    const url = link.href;

                    // Trigger fade-out
                    document.body.classList.remove('opacity-100');
                    document.body.classList.add('opacity-0');

                    setTimeout(() => {
                        fetch(url)
                            .then(res => {
                                if (!res.ok) throw new Error('Network error');
                                return res.text();
                            })
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');

                                // Swap dynamic page title
                                document.title = doc.title;

                                // Swap e-commerce dynamic containers
                                const currentApp = document.getElementById('app-container');
                                const newApp = doc.getElementById('app-container');
                                if (currentApp && newApp) {
                                    currentApp.innerHTML = newApp.innerHTML;
                                }

                                // Update address bar state
                                history.pushState(null, '', url);

                                // Reset scroll viewport instantaneously
                                window.scrollTo({ top: 0, behavior: 'instant' });

                                // Rebind Alpine.js reactive components
                                if (window.Alpine) {
                                    window.Alpine.initTree(document.getElementById('app-container'));
                                }

                                // Trigger fade-in
                                document.body.classList.remove('opacity-0');
                                document.body.classList.add('opacity-100');
                            })
                            .catch(err => {
                                // Dynamic fallback if page fetching is offline
                                window.location.href = url;
                            });
                    }, 300); // matches the duration-300 fade transition
                }
            });

            // Smooth history popstates (Back/Forward arrows)
            window.addEventListener('popstate', () => {
                window.location.reload();
            });
        });
    </script>
</body>
</html>
