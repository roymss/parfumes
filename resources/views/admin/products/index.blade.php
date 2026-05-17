<x-admin-layout>
    <x-slot:title>L'ESSENCE | Manage Products</x-slot:title>

    <div class="flex flex-col gap-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-serif text-3xl font-bold text-brand-charcoal uppercase tracking-wide">Products</h1>
                <p class="text-[10px] tracking-widest text-brand-muted font-semibold mt-1 uppercase">Manage haute parfumerie catalog</p>
            </div>
            
            <a href="{{ route('admin.products.create') }}" class="bg-brand-charcoal text-[#E9C349] hover:bg-brand-gold hover:text-white px-5 py-2.5 text-[10px] font-bold tracking-widest uppercase transition-colors rounded-[2px] shadow-sm">
                + Add New Product
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-[2px] text-xs font-semibold uppercase tracking-wider">
                {{ session('success') }}
            </div>
        @endif

        <!-- Products Table -->
        <div class="bg-[#FBF9F2] border border-brand-muted/15 rounded-[2px] shadow-sm overflow-hidden flex flex-col">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-brand-sand/50 text-[10px] font-semibold tracking-widest text-brand-muted uppercase border-b border-brand-muted/10">
                            <th class="p-4 pl-6">Image</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Family / Note</th>
                            <th class="p-4">Price</th>
                            <th class="p-4 text-right pr-6">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs tracking-wider text-brand-charcoal font-medium">
                        @foreach($products as $product)
                            <tr class="border-b border-brand-muted/5 hover:bg-brand-sand/30 transition-colors">
                                <td class="p-4 pl-6">
                                    <div class="w-12 h-12 bg-white border border-brand-muted/10 flex items-center justify-center overflow-hidden rounded-[1px] shadow-sm">
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-10 h-10 object-contain">
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="font-bold text-sm uppercase">{{ $product->name }}</span>
                                    <span class="block text-[9px] text-brand-muted uppercase mt-0.5">{{ $product->slug }}</span>
                                </td>
                                <td class="p-4 uppercase">
                                    <span class="font-bold">{{ $product->family }}</span><br>
                                    <span class="text-[9px] text-brand-gold">{{ $product->note }}</span>
                                </td>
                                <td class="p-4 font-sans font-bold">${{ number_format($product->price, 2) }}</td>
                                <td class="p-4 pr-6 text-right flex flex-col items-end gap-2 justify-center h-full">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-widest">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[10px] font-bold text-red-600 hover:text-red-800 uppercase tracking-widest">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($products->isEmpty())
                <div class="p-8 text-center text-brand-muted text-sm uppercase tracking-widest font-semibold">
                    No products found.
                </div>
            @endif
        </div>

    </div>
</x-admin-layout>
