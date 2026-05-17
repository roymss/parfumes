<x-admin-layout>
    <x-slot:title>L'ESSENCE | Edit Product</x-slot:title>

    <div class="flex flex-col gap-8 max-w-4xl mx-auto">
        
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.products.index') }}" class="text-brand-muted hover:text-brand-charcoal transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
            </a>
            <h1 class="font-serif text-3xl font-bold text-brand-charcoal uppercase tracking-wide">Edit Product</h1>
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
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Fragrance Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase">
                    </div>
                    
                    <!-- Price -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Base Price (USD)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] font-sans">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Scent Family -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Filter Family</label>
                        <select name="family" required class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase">
                            <option value="WOODY" {{ old('family', $product->family) == 'WOODY' ? 'selected' : '' }}>Woody</option>
                            <option value="FLORAL" {{ old('family', $product->family) == 'FLORAL' ? 'selected' : '' }}>Floral</option>
                            <option value="ORIENTAL" {{ old('family', $product->family) == 'ORIENTAL' ? 'selected' : '' }}>Oriental</option>
                            <option value="FRESH" {{ old('family', $product->family) == 'FRESH' ? 'selected' : '' }}>Fresh</option>
                        </select>
                    </div>
                    
                    <!-- Note Tagline -->
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Note Tagline</label>
                        <input type="text" name="note" value="{{ old('note', $product->note) }}" required class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase">
                    </div>
                </div>

                <!-- Description -->
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Scent Description</label>
                    <textarea name="description" required rows="4" class="w-full bg-brand-sand border border-brand-muted/20 focus:border-[#E9C349] outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal rounded-[2px] uppercase resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                <!-- Image Upload -->
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] font-bold text-brand-charcoal tracking-widest uppercase">Update Image (Leave blank to keep current)</label>
                    
                    <div class="flex items-center gap-6">
                        <!-- Current Image Preview -->
                        <div class="w-24 h-24 bg-white border border-brand-muted/20 rounded-[1px] p-2 flex-shrink-0">
                            <img src="{{ asset($product->image) }}" alt="Current Image" class="w-full h-full object-contain">
                        </div>
                        
                        <!-- Upload Field -->
                        <div class="relative flex-1 bg-brand-sand border-2 border-dashed border-brand-muted/30 hover:border-[#E9C349] transition-colors rounded-[2px] p-6 flex flex-col items-center justify-center cursor-pointer">
                            <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-brand-muted mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                            <span class="text-xs font-semibold tracking-widest uppercase text-brand-charcoal">Replace Photo</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-6 border-t border-brand-muted/10 flex justify-end">
                    <button type="submit" class="bg-brand-charcoal text-[#E9C349] hover:bg-brand-gold hover:text-white px-8 py-3 text-[10px] font-bold tracking-widest uppercase transition-colors rounded-[2px] shadow-sm">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
