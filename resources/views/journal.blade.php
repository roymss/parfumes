<x-layout>
    <x-slot:title>L'ESSENCE | Olfactory Journal</x-slot:title>

    <!-- Page State for Article Drawer & Newsletter Subscriptions -->
    <div x-data="{ 
            drawerOpen: false, 
            drawerTitle: '', 
            drawerContent: '',
            drawerImage: '',
            drawerTag: '',
            email: '',
            subscribed: false,
            openArticle(title, tag, image, content) {
                this.drawerTitle = title;
                this.drawerTag = tag;
                this.drawerImage = image;
                this.drawerContent = content;
                this.drawerOpen = true;
                document.body.style.overflow = 'hidden';
            },
            closeArticle() {
                this.drawerOpen = false;
                document.body.style.overflow = 'auto';
            },
            subscribe() {
                if (this.email.trim() === '' || !this.email.includes('@')) {
                    window.dispatchEvent(new CustomEvent('show-toast', { 
                        detail: { message: 'PLEASE ENTER A VALID EMAIL ADDRESS' } 
                    }));
                    return;
                }
                this.subscribed = true;
                window.dispatchEvent(new CustomEvent('show-toast', { 
                    detail: { message: 'SUBSCRIBED TO THE MONTHLY ESSENCE' } 
                }));
                this.email = '';
            }
         }" 
         class="relative min-h-screen bg-[#FBF9F2]">

        <!-- 1. Top Featured Hero Section (Figma 1:403) -->
        <section class="relative w-full min-h-[80vh] md:min-h-[85vh] flex flex-col justify-end p-6 md:p-20 overflow-hidden">
            <!-- Featured Cover Image -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset($featuredPost->image) }}" 
                     alt="{{ $featuredPost->title }}" 
                     class="w-full h-full object-cover object-center transform scale-100 transition-transform duration-[8000ms] ease-out hover:scale-105">
                <!-- Warm charcoal glassmorphic overlay for readability -->
                <div class="absolute inset-0 bg-gradient-to-t from-brand-charcoal/80 via-brand-charcoal/30 to-brand-charcoal/10"></div>
            </div>

            <!-- Featured Details Card (Bottom Aligned, Glassmorphism) -->
            <div class="relative z-10 max-w-3xl bg-brand-cream/90 backdrop-blur-md border border-white/20 p-8 md:p-12 shadow-2xl flex flex-col gap-5 md:gap-7"
                 x-data="{ visible: false }" x-init="setTimeout(() => visible = true, 100)"
                 x-show="visible"
                 x-transition:enter="transition ease-out duration-1000 transform"
                 x-transition:enter-start="opacity-0 translate-y-8"
                 x-transition:enter-end="opacity-100 translate-y-0">
                
                <div class="flex flex-col gap-2">
                    <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-gold uppercase">
                        {{ $featuredPost->category }}
                    </span>
                    <h2 class="font-serif text-3xl md:text-5xl font-bold text-brand-charcoal tracking-wide leading-tight uppercase">
                        {{ $featuredPost->title }}
                    </h2>
                </div>

                <p class="text-sm md:text-base text-brand-body font-sans leading-relaxed tracking-wide">
                    {{ $featuredPost->excerpt }}
                </p>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-brand-muted/10">
                    <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-muted uppercase">
                        {{ $featuredPost->created_at->format('M d, Y') }} &bull; {{ $featuredPost->read_time }}
                    </span>
                    
                    <button @click="openArticle({{ json_encode($featuredPost->title) }}, {{ json_encode($featuredPost->category) }}, {{ json_encode($featuredPost->image) }}, {{ json_encode($featuredPost->content) }})" 
                            class="bg-[#1B1C18] text-[#E9C349] hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-xs tracking-widest px-8 py-3.5 uppercase rounded-[2px] hover:scale-[1.02] shadow-md">
                        READ ARTICLE
                    </button>
                </div>
            </div>
        </section>

        <!-- Divider Line (Figma 1:416) -->
        <div class="max-w-[1280px] mx-auto px-6 md:px-20 py-12">
            <div class="w-full h-[1px] bg-brand-muted/10"></div>
        </div>

        <!-- 2. Olfactory Journal Section (Figma 1:418) -->
        <section class="max-w-[1280px] mx-auto px-6 md:px-20 pb-24">
            
            <!-- Section Header -->
            <div class="flex flex-col gap-2 mb-16">
                <span class="text-[10px] md:text-xs font-semibold tracking-widest text-brand-gold uppercase">
                    EDITION 04 / 2024
                </span>
                <h3 class="font-serif text-3xl md:text-5xl font-bold text-brand-charcoal tracking-wide uppercase">
                    Olfactory Journal
                </h3>
            </div>

            <!-- Asymmetric Editorial Grid (Figma 1:423) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-12 gap-y-16 items-start">
                
                <!-- Left Column -->
                <div class="flex flex-col gap-16">
                    
                    <!-- Article 1: Process -->
                    <article class="flex flex-col gap-6 group">
                        <div class="relative aspect-[350/350] w-full overflow-hidden bg-brand-sand border border-brand-muted/10 shadow-sm cursor-pointer"
                             @click="openArticle({{ json_encode($gridPosts[0]->title) }}, {{ json_encode($gridPosts[0]->category) }}, {{ json_encode($gridPosts[0]->image) }}, {{ json_encode($gridPosts[0]->content) }})">
                            <img src="{{ asset($gridPosts[0]->image) }}" 
                                 alt="{{ $gridPosts[0]->title }}" 
                                 class="w-full h-full object-cover object-center transition-all duration-500 ease-out group-hover:scale-105">
                            <div class="absolute inset-0 bg-brand-charcoal/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="flex flex-col gap-3">
                            <span class="text-[10px] font-semibold tracking-widest text-brand-gold uppercase">
                                {{ $gridPosts[0]->category }} &bull; {{ $gridPosts[0]->read_time }}
                            </span>
                            <h4 class="font-serif text-2xl font-bold text-brand-charcoal hover:text-brand-gold transition-colors cursor-pointer uppercase"
                                @click="openArticle({{ json_encode($gridPosts[0]->title) }}, {{ json_encode($gridPosts[0]->category) }}, {{ json_encode($gridPosts[0]->image) }}, {{ json_encode($gridPosts[0]->content) }})">
                                {{ $gridPosts[0]->title }}
                            </h4>
                            <p class="text-sm text-brand-body font-sans leading-relaxed tracking-wide">
                                {{ $gridPosts[0]->excerpt }}
                            </p>
                        </div>
                    </article>

                    <!-- Article 3: Heritage -->
                    <article class="flex flex-col gap-6 group">
                        <div class="relative aspect-[350/350] w-full overflow-hidden bg-brand-sand border border-brand-muted/10 shadow-sm cursor-pointer"
                             @click="openArticle({{ json_encode($gridPosts[2]->title) }}, {{ json_encode($gridPosts[2]->category) }}, {{ json_encode($gridPosts[2]->image) }}, {{ json_encode($gridPosts[2]->content) }})">
                            <img src="{{ asset($gridPosts[2]->image) }}" 
                                 alt="{{ $gridPosts[2]->title }}" 
                                 class="w-full h-full object-cover object-center transition-all duration-500 ease-out group-hover:scale-105">
                            <div class="absolute inset-0 bg-brand-charcoal/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="flex flex-col gap-3">
                            <span class="text-[10px] font-semibold tracking-widest text-brand-gold uppercase">
                                {{ $gridPosts[2]->category }} &bull; {{ $gridPosts[2]->read_time }}
                            </span>
                            <h4 class="font-serif text-2xl font-bold text-brand-charcoal hover:text-brand-gold transition-colors cursor-pointer uppercase"
                                @click="openArticle({{ json_encode($gridPosts[2]->title) }}, {{ json_encode($gridPosts[2]->category) }}, {{ json_encode($gridPosts[2]->image) }}, {{ json_encode($gridPosts[2]->content) }})">
                                {{ $gridPosts[2]->title }}
                            </h4>
                            <p class="text-sm text-brand-body font-sans leading-relaxed tracking-wide">
                                {{ $gridPosts[2]->excerpt }}
                            </p>
                        </div>
                    </article>

                </div>

                <!-- Right Column -->
                <div class="flex flex-col gap-16 lg:mt-24">
                    
                    <!-- Article 2: Guidance -->
                    <article class="flex flex-col gap-6 group">
                        <div class="relative aspect-[350/350] w-full overflow-hidden bg-brand-sand border border-brand-muted/10 shadow-sm cursor-pointer"
                             @click="openArticle({{ json_encode($gridPosts[1]->title) }}, {{ json_encode($gridPosts[1]->category) }}, {{ json_encode($gridPosts[1]->image) }}, {{ json_encode($gridPosts[1]->content) }})">
                            <img src="{{ asset($gridPosts[1]->image) }}" 
                                 alt="{{ $gridPosts[1]->title }}" 
                                 class="w-full h-full object-cover object-center transition-all duration-500 ease-out group-hover:scale-105">
                            <div class="absolute inset-0 bg-brand-charcoal/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="flex flex-col gap-3">
                            <span class="text-[10px] font-semibold tracking-widest text-brand-gold uppercase">
                                {{ $gridPosts[1]->category }} &bull; {{ $gridPosts[1]->read_time }}
                            </span>
                            <h4 class="font-serif text-2xl font-bold text-brand-charcoal hover:text-brand-gold transition-colors cursor-pointer uppercase"
                                @click="openArticle({{ json_encode($gridPosts[1]->title) }}, {{ json_encode($gridPosts[1]->category) }}, {{ json_encode($gridPosts[1]->image) }}, {{ json_encode($gridPosts[1]->content) }})">
                                {{ $gridPosts[1]->title }}
                            </h4>
                            <p class="text-sm text-brand-body font-sans leading-relaxed tracking-wide">
                                {{ $gridPosts[1]->excerpt }}
                            </p>
                        </div>
                    </article>

                    <!-- Article 4: Education (Aesthetic Horizontal Banner Style) -->
                    <article class="flex flex-col gap-6 group">
                        <div class="relative aspect-[350/197] w-full overflow-hidden bg-brand-sand border border-brand-muted/10 shadow-sm cursor-pointer"
                             @click="openArticle({{ json_encode($gridPosts[3]->title) }}, {{ json_encode($gridPosts[3]->category) }}, {{ json_encode($gridPosts[3]->image) }}, {{ json_encode($gridPosts[3]->content) }})">
                            <img src="{{ asset($gridPosts[3]->image) }}" 
                                 alt="{{ $gridPosts[3]->title }}" 
                                 class="w-full h-full object-cover object-center transition-all duration-500 ease-out group-hover:scale-105">
                            <div class="absolute inset-0 bg-brand-charcoal/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="flex flex-col gap-3">
                            <span class="text-[10px] font-semibold tracking-widest text-brand-gold uppercase">
                                {{ $gridPosts[3]->category }} &bull; {{ $gridPosts[3]->read_time }}
                            </span>
                            <h4 class="font-serif text-2xl font-bold text-brand-charcoal hover:text-brand-gold transition-colors cursor-pointer uppercase"
                                @click="openArticle({{ json_encode($gridPosts[3]->title) }}, {{ json_encode($gridPosts[3]->category) }}, {{ json_encode($gridPosts[3]->image) }}, {{ json_encode($gridPosts[3]->content) }})">
                                {{ $gridPosts[3]->title }}
                            </h4>
                            <p class="text-sm text-brand-body font-sans leading-relaxed tracking-wide">
                                {{ $gridPosts[3]->excerpt }}
                            </p>
                        </div>
                    </article>

                    <!-- Newsletter Subscription Card (Figma 1:463) -->
                    <div class="bg-brand-sand-card border border-brand-muted/10 p-8 md:p-10 flex flex-col gap-6 shadow-sm">
                        <div class="flex flex-col gap-2">
                            <h5 class="font-serif text-2xl font-bold text-brand-charcoal uppercase tracking-wide">
                                The Monthly Essence
                            </h5>
                            <p class="text-xs md:text-sm text-brand-body font-sans leading-relaxed tracking-wide">
                                Receive curated olfactory insights and private collection releases directly to your inbox.
                            </p>
                        </div>

                        <!-- Subscription Form -->
                        <div class="flex flex-col gap-3 mt-2">
                            <div class="relative w-full border border-brand-charcoal/30 focus-within:border-brand-gold transition-colors bg-[#FBF9F2] rounded-[2px] flex items-center px-4 py-3">
                                <input type="email" 
                                       x-model="email" 
                                       placeholder="Email Address" 
                                       class="w-full bg-transparent border-none outline-none text-xs tracking-wider uppercase text-brand-charcoal placeholder-brand-muted/60"
                                       @keyup.enter="subscribe()">
                                
                                <button @click="subscribe()" 
                                        class="text-[10px] font-bold tracking-widest text-brand-gold hover:text-brand-gold-active transition-colors uppercase ml-4">
                                    SUBSCRIBE
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- 3. Aesthetic Quote Section (Figma 1:474) -->
        <section class="w-full bg-white border-y border-brand-muted/10 py-24 md:py-32 my-12">
            <div class="max-w-4xl mx-auto px-6 text-center flex flex-col gap-8 md:gap-10">
                <!-- Large Serif Quote Text -->
                <p class="font-serif text-2xl md:text-4xl italic text-brand-gold leading-relaxed font-medium">
                    "Fragrance is the most intense form of memory, a silent narrator of stories untold."
                </p>
                <!-- Master Perfumer Citation -->
                <span class="text-xs md:text-sm font-semibold tracking-widest text-brand-body uppercase">
                    &mdash; THE MASTER PERFUMER
                </span>
            </div>
        </section>

        <!-- 4. Interactive Editorial Drawer (Premium Reading Overlay) -->
        <div x-show="drawerOpen" 
             class="fixed inset-0 z-50 overflow-hidden flex justify-end"
             x-cloak>
            
            <!-- Dark Backdrop -->
            <div x-show="drawerOpen" 
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeArticle()" 
                 class="fixed inset-0 bg-brand-charcoal/50 backdrop-blur-sm"></div>

            <!-- Slide-out Drawer Panel -->
            <div x-show="drawerOpen" 
                 x-transition:enter="transition-transform ease-out duration-500 transform"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition-transform ease-in duration-400 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="relative max-w-2xl w-full h-full bg-brand-cream shadow-2xl overflow-y-auto flex flex-col justify-between z-10 border-l border-brand-muted/15">
                
                <!-- Drawer Header Actions -->
                <div class="sticky top-0 z-20 w-full bg-brand-cream/95 backdrop-blur-sm px-8 py-5 border-b border-brand-muted/10 flex items-center justify-between">
                    <span class="text-[10px] font-bold tracking-widest text-brand-gold uppercase" x-text="drawerTag"></span>
                    <button @click="closeArticle()" 
                            class="text-brand-muted hover:text-brand-charcoal text-xs font-semibold tracking-widest uppercase flex items-center gap-2">
                        CLOSE
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Editorial Content Body -->
                <div class="flex-grow p-8 md:p-12 flex flex-col gap-8">
                    <!-- Crisp Cover Photo -->
                    <div class="relative w-full aspect-[16/10] overflow-hidden bg-brand-sand border border-brand-muted/10 shadow-sm">
                        <img :src="drawerImage" alt="Article Cover" class="w-full h-full object-cover object-center">
                    </div>

                    <!-- Title -->
                    <h3 class="font-serif text-3xl md:text-4xl font-bold text-brand-charcoal uppercase tracking-wide leading-tight" x-text="drawerTitle"></h3>

                    <!-- Rich Content -->
                    <div class="flex flex-col gap-6 text-sm md:text-base text-brand-body font-sans leading-relaxed tracking-wide">
                        <p x-text="drawerContent"></p>
                        <p>Through our dedicated curation, each L'ESSENCE journal entry aims to broaden your understanding of precious natural essences, sustainability, and sensory luxury. Perfumery is more than scent—it is an art of time, memory, and botanical mastery.</p>
                    </div>
                </div>

                <!-- Drawer Footer -->
                <div class="px-8 py-6 border-t border-brand-muted/10 text-[10px] text-brand-muted font-semibold tracking-widest uppercase">
                    &copy; 2024 L'ESSENCE PERFUMES &bull; OLFACTORY JOURNAL
                </div>
            </div>
        </div>

    </div>
</x-layout>
