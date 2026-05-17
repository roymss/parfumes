<x-admin-layout>
    <x-slot:title>L'ESSENCE | Edit Article</x-slot:title>

    <div class="flex flex-col gap-8 max-w-4xl mx-auto">
        
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.journals.index') }}" class="text-brand-muted hover:text-brand-charcoal transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
            </a>
            <h1 class="font-serif text-3xl font-bold text-brand-charcoal uppercase tracking-wide">Edit Article</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-[2px] text-[10px] font-semibold uppercase tracking-wider">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-[#FBF9F2] border border-brand-muted/15 rounded-[2px] shadow-sm p-8">
            <form action="{{ route('admin.journals.update', $journal) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 gap-6">
                    <!-- Title -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Article Title</label>
                        <input type="text" name="title" value="{{ old('title', $journal->title) }}" required class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Category</label>
                        <input type="text" name="category" value="{{ old('category', $journal->category) }}" required class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase">
                    </div>
                    
                    <!-- Read Time -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Read Time</label>
                        <input type="text" name="read_time" value="{{ old('read_time', $journal->read_time) }}" required class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase">
                    </div>
                </div>

                <!-- Excerpt -->
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Short Excerpt</label>
                    <textarea name="excerpt" required rows="3" class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase resize-none">{{ old('excerpt', $journal->excerpt) }}</textarea>
                </div>
                
                <!-- Content -->
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Full Article Content</label>
                    <textarea name="content" required rows="6" class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase resize-none">{{ old('content', $journal->content) }}</textarea>
                </div>

                <!-- Image Upload -->
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Update Cover Photo (Leave blank to keep current)</label>
                    
                    <div class="flex items-center gap-6">
                        <!-- Current Image Preview -->
                        <div class="w-32 h-20 bg-brand-charcoal rounded-[1px] p-1 flex-shrink-0 relative overflow-hidden">
                            <img src="{{ asset($journal->image) }}" alt="Current Image" class="w-full h-full object-cover opacity-80">
                        </div>
                        
                        <!-- Upload Field -->
                        <div class="relative flex-1 bg-brand-sand border-2 border-dashed border-brand-muted/30 hover:border-[#E9C349] transition-colors rounded-[2px] p-6 flex flex-col items-center justify-center cursor-pointer">
                            <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-brand-muted mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                            <span class="text-xs font-semibold tracking-widest uppercase text-brand-charcoal">Replace Cover Photo</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-6 border-t border-brand-muted/10 flex justify-end">
                    <button type="submit" class="bg-brand-charcoal text-[#E9C349] hover:bg-brand-gold hover:text-white px-8 py-3 text-[10px] font-bold tracking-widest uppercase transition-colors rounded-[2px] shadow-sm">
                        Update Article
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
