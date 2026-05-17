<x-layout>
    <x-slot:title>L'ESSENCE | Sign In</x-slot:title>

    <div class="min-h-[70vh] flex items-center justify-center px-6 py-12 bg-[#FBF9F2]">
        <div class="max-w-md w-full bg-brand-sand border border-brand-muted/15 p-8 md:p-10 shadow-lg flex flex-col gap-8 rounded-[2px]"
             x-data="{ email: 'alexander.mercer@essence.com', password: 'password123' }">
            
            <!-- Logo & Greeting -->
            <div class="flex flex-col items-center text-center gap-2">
                <span class="font-serif text-3xl font-semibold text-brand-gold uppercase tracking-wider">L'ESSENCE</span>
                <span class="text-[10px] font-semibold tracking-widest text-brand-muted uppercase">Welcome to the Inner Circle</span>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-6">
                @csrf

                <!-- Email Input -->
                <div class="flex flex-col gap-2">
                    <label for="email" class="text-[10px] font-semibold tracking-widest text-brand-body uppercase">Email Address</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           x-model="email" 
                           required 
                           class="w-full bg-[#FBF9F2] border border-brand-charcoal/20 focus:border-brand-gold outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal uppercase rounded-[2px] transition-colors">
                </div>

                <!-- Password Input -->
                <div class="flex flex-col gap-2">
                    <div class="flex justify-between items-center">
                        <label for="password" class="text-[10px] font-semibold tracking-widest text-brand-body uppercase">Password</label>
                        <a href="#" class="text-[9px] font-bold tracking-widest text-brand-gold hover:text-brand-gold-active uppercase">Forgot?</a>
                    </div>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           x-model="password" 
                           required 
                           class="w-full bg-[#FBF9F2] border border-brand-charcoal/20 focus:border-brand-gold outline-none px-4 py-3 text-xs tracking-wider text-brand-charcoal uppercase rounded-[2px] transition-colors">
                </div>

                <!-- Suggested Login Credentials Hint -->
                <div class="bg-[#F0EEE7] border-l-2 border-brand-gold p-3 text-[10px] font-medium text-brand-body leading-relaxed">
                    <span class="font-bold text-brand-gold uppercase block mb-1">Quick Access</span>
                    Choose to sign in as a regular customer or access the restricted admin dashboard.
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-4 mt-2">
                    <button type="button" 
                            @click="email = 'alexander.mercer@essence.com'; $nextTick(() => $el.closest('form').submit())" 
                            class="flex-1 bg-brand-charcoal text-[#E9C349] hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-[10px] tracking-widest py-4 uppercase rounded-[2px] shadow-md">
                        Login (Customer)
                    </button>
                    <button type="button" 
                            @click="email = 'admin@essence.com'; $nextTick(() => $el.closest('form').submit())" 
                            class="flex-1 bg-white border border-brand-gold text-brand-gold hover:bg-brand-gold hover:text-white transition-all duration-300 font-semibold text-[10px] tracking-widest py-4 uppercase rounded-[2px] shadow-md">
                        Login (Admin)
                    </button>
                </div>
            </form>

            <!-- Register Redirect -->
            <div class="text-center text-[10px] text-brand-muted font-semibold tracking-widest uppercase pt-2 border-t border-brand-muted/10">
                Don't have an account? 
                <a href="#" class="text-brand-gold hover:text-brand-gold-active font-bold transition-colors">Create One</a>
            </div>

        </div>
    </div>
</x-layout>
