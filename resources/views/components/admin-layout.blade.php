<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'L\'ESSENCE | Admin Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#FBF9F2] text-brand-charcoal antialiased font-sans selection:bg-brand-gold selection:text-white" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-charcoal transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 shadow-xl flex flex-col justify-between">
            
            <div>
                <!-- Brand Logo -->
                <div class="h-[81px] flex items-center justify-center border-b border-brand-muted/20 px-6">
                    <a href="{{ route('home') }}" class="font-serif text-2xl font-bold text-[#E9C349] uppercase tracking-widest">
                        L'ESSENCE<span class="text-[10px] block text-center text-[#E9C349]/70 font-sans tracking-widest mt-1">OPERATIONS</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 flex flex-col gap-2 mt-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-[#E9C349]/10 text-[#E9C349] border-l-2 border-[#E9C349]' : 'text-white/70 hover:bg-brand-muted/20 hover:text-white border-l-2 border-transparent hover:border-[#E9C349]/50' }} rounded-[2px] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                        <span class="text-xs font-semibold tracking-widest uppercase">Dashboard</span>
                    </a>
                    
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-white/70 hover:bg-brand-muted/20 hover:text-white rounded-[2px] transition-colors border-l-2 border-transparent hover:border-[#E9C349]/50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                        <span class="text-xs font-semibold tracking-widest uppercase">Orders</span>
                    </a>

                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.products.*') ? 'bg-[#E9C349]/10 text-[#E9C349] border-l-2 border-[#E9C349]' : 'text-white/70 hover:bg-brand-muted/20 hover:text-white border-l-2 border-transparent hover:border-[#E9C349]/50' }} rounded-[2px] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" /></svg>
                        <span class="text-xs font-semibold tracking-widest uppercase">Products</span>
                    </a>

                    <a href="{{ route('admin.journals.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.journals.*') ? 'bg-[#E9C349]/10 text-[#E9C349] border-l-2 border-[#E9C349]' : 'text-white/70 hover:bg-brand-muted/20 hover:text-white border-l-2 border-transparent hover:border-[#E9C349]/50' }} rounded-[2px] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                        <span class="text-xs font-semibold tracking-widest uppercase">Journals</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-white/70 hover:bg-brand-muted/20 hover:text-white rounded-[2px] transition-colors border-l-2 border-transparent hover:border-[#E9C349]/50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                        <span class="text-xs font-semibold tracking-widest uppercase">Clients</span>
                    </a>
                </nav>
            </div>

            <!-- User Widget in Sidebar -->
            <div class="p-6 border-t border-brand-muted/20 flex items-center gap-4">
                <div class="w-10 h-10 rounded-full border border-[#E9C349] flex items-center justify-center bg-brand-charcoal text-[#E9C349] text-xs font-serif font-bold">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex flex-col">
                    <span class="text-xs font-bold text-[#FBF9F2]">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <span class="text-[9px] text-brand-muted uppercase tracking-widest">Master Admin</span>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden bg-brand-sand/30">
            
            <!-- Topbar -->
            <header class="h-[81px] bg-[#FBF9F2] border-b border-brand-muted/10 flex items-center justify-between px-6 lg:px-10 z-10 shadow-sm">
                
                <!-- Mobile Menu Button -->
                <button @click="sidebarOpen = true" class="lg:hidden text-brand-charcoal focus:outline-none" aria-label="Open sidebar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <!-- Search -->
                <div class="hidden md:flex items-center w-96 bg-brand-sand border border-brand-muted/15 rounded-[2px] px-4 py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-brand-muted"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" /></svg>
                    <input type="text" placeholder="SEARCH ORDERS OR CLIENTS..." class="w-full bg-transparent outline-none pl-3 text-[10px] tracking-wider text-brand-charcoal placeholder-brand-muted uppercase">
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-6">
                    <!-- Storefront Link -->
                    <a href="{{ route('home') }}" class="text-[10px] font-semibold tracking-widest text-brand-muted hover:text-brand-gold uppercase transition-colors hidden sm:block">
                        VIEW STOREFRONT
                    </a>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="border border-brand-charcoal hover:bg-brand-charcoal text-brand-charcoal hover:text-[#E9C349] px-4 py-1.5 text-[9px] font-bold tracking-widest uppercase transition-colors rounded-[2px]">
                            LOG OUT
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-transparent p-6 lg:p-10">
                {{ $slot }}
            </main>

        </div>

        <!-- Sidebar Mobile Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-brand-charcoal/50 lg:hidden backdrop-blur-sm" x-cloak></div>

    </div>

</body>
</html>
