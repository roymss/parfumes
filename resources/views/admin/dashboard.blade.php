<x-admin-layout>
    <x-slot:title>L'ESSENCE | Dashboard Overview</x-slot:title>

    <div class="flex flex-col gap-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-serif text-3xl font-bold text-brand-charcoal uppercase tracking-wide">Overview</h1>
                <p class="text-[10px] tracking-widest text-brand-muted font-semibold mt-1 uppercase">Welcome back, {{ auth()->user()->name ?? 'Administrator' }}</p>
            </div>
            
            <button class="bg-brand-charcoal text-[#E9C349] hover:bg-brand-gold hover:text-white px-5 py-2.5 text-[10px] font-bold tracking-widest uppercase transition-colors rounded-[2px] shadow-sm">
                Generate Report
            </button>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Total Revenue -->
            <div class="bg-[#FBF9F2] border border-brand-muted/15 p-6 rounded-[2px] shadow-sm flex flex-col gap-2">
                <span class="text-[10px] font-semibold text-brand-muted tracking-widest uppercase">Total Revenue</span>
                <span class="text-3xl font-sans font-bold text-brand-charcoal">${{ number_format($stats['total_revenue'], 2) }}</span>
                <span class="text-[10px] font-bold text-green-600 tracking-wider">+12.5% FROM LAST MONTH</span>
            </div>

            <!-- Active Orders -->
            <div class="bg-[#FBF9F2] border border-brand-muted/15 p-6 rounded-[2px] shadow-sm flex flex-col gap-2">
                <span class="text-[10px] font-semibold text-brand-muted tracking-widest uppercase">Active Orders</span>
                <span class="text-3xl font-sans font-bold text-brand-charcoal">{{ $stats['active_orders'] }}</span>
                <span class="text-[10px] font-bold text-green-600 tracking-wider">+5 NEW TODAY</span>
            </div>

            <!-- Total Clients -->
            <div class="bg-[#FBF9F2] border border-brand-muted/15 p-6 rounded-[2px] shadow-sm flex flex-col gap-2">
                <span class="text-[10px] font-semibold text-brand-muted tracking-widest uppercase">Total Clients</span>
                <span class="text-3xl font-sans font-bold text-brand-charcoal">{{ $stats['total_clients'] }}</span>
                <span class="text-[10px] font-bold text-[#E9C349] tracking-wider">42 ELITE MEMBERS</span>
            </div>

            <!-- Conversion Rate -->
            <div class="bg-[#FBF9F2] border border-brand-muted/15 p-6 rounded-[2px] shadow-sm flex flex-col gap-2">
                <span class="text-[10px] font-semibold text-brand-muted tracking-widest uppercase">Conversion Rate</span>
                <span class="text-3xl font-sans font-bold text-brand-charcoal">{{ $stats['conversion_rate'] }}%</span>
                <span class="text-[10px] font-bold text-red-600 tracking-wider">-0.2% FROM LAST WEEK</span>
            </div>

        </div>

        <!-- Tables Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-4">
            
            <!-- Recent Orders Table -->
            <div class="lg:col-span-2 bg-[#FBF9F2] border border-brand-muted/15 rounded-[2px] shadow-sm overflow-hidden flex flex-col">
                <div class="p-6 border-b border-brand-muted/10 flex justify-between items-center">
                    <h3 class="font-serif text-lg font-bold text-brand-charcoal uppercase tracking-widest">Recent Orders</h3>
                    <a href="#" class="text-[10px] font-semibold tracking-widest text-[#E9C349] hover:text-brand-gold-active uppercase">View All</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-brand-sand/50 text-[10px] font-semibold tracking-widest text-brand-muted uppercase border-b border-brand-muted/10">
                                <th class="p-4 pl-6">Order ID</th>
                                <th class="p-4">Client</th>
                                <th class="p-4">Product</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs uppercase tracking-wider text-brand-charcoal font-medium">
                            @foreach($recentOrders as $order)
                                <tr class="border-b border-brand-muted/5 hover:bg-brand-sand/30 transition-colors">
                                    <td class="p-4 pl-6 font-bold">{{ $order['id'] }}</td>
                                    <td class="p-4">{{ $order['client'] }}</td>
                                    <td class="p-4">{{ $order['product'] }}</td>
                                    <td class="p-4 font-sans font-bold">${{ number_format($order['amount'], 2) }}</td>
                                    <td class="p-4">
                                        @if($order['status'] === 'Delivered')
                                            <span class="bg-green-100 text-green-700 border border-green-200 px-2 py-1 rounded-[1px] text-[9px] font-bold tracking-widest">DELIVERED</span>
                                        @elseif($order['status'] === 'Shipped')
                                            <span class="bg-blue-100 text-blue-700 border border-blue-200 px-2 py-1 rounded-[1px] text-[9px] font-bold tracking-widest">SHIPPED</span>
                                        @else
                                            <span class="bg-[#F0EEE7] text-brand-gold border border-[#E9C349]/30 px-2 py-1 rounded-[1px] text-[9px] font-bold tracking-widest">PENDING</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-[#FBF9F2] border border-brand-muted/15 rounded-[2px] shadow-sm flex flex-col">
                <div class="p-6 border-b border-brand-muted/10">
                    <h3 class="font-serif text-lg font-bold text-brand-charcoal uppercase tracking-widest">Top Performers</h3>
                </div>
                
                <div class="flex flex-col p-6 gap-6">
                    @foreach($topProducts as $index => $product)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <span class="font-serif text-xl font-bold text-brand-muted/40">0{{ $index + 1 }}</span>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-bold tracking-widest text-brand-charcoal uppercase">{{ $product['name'] }}</span>
                                    <span class="text-[9px] font-semibold text-brand-muted uppercase tracking-wider">{{ $product['sales'] }} Units Sold</span>
                                </div>
                            </div>
                            <span class="text-xs font-sans font-bold text-brand-gold">${{ number_format($product['revenue'], 0) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</x-admin-layout>
