<x-layouts.guest>
    <div class="min-h-screen bg-[#1B2E1F] flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-4xl grid lg:grid-cols-2 gap-0 rounded-lg overflow-hidden border border-white/10">

            {{-- ============ LEFT: SYSTEM PANEL (signature, mirrors hero) ============ --}}
            <div class="hidden lg:flex flex-col justify-between bg-[#243A29] p-10 relative overflow-hidden">
                {{-- ambient texture --}}
                <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-[#C9A648]/[0.04]"></div>
                <div class="absolute bottom-0 left-0 w-56 h-56 rounded-full bg-[#7FB069]/[0.04] -translate-x-1/2 translate-y-1/3"></div>

                <div class="relative">
                    <a href="/" class="font-display text-xl font-semibold text-[#E8DFC8]">MushroomCare</a>
                    <p class="text-xs uppercase tracking-wider text-[#C9A648]/80 mt-3">Hybrid Solar–Grid · IoT-Enabled</p>
                </div>

                {{-- live-style readout, smaller echo of the landing hero --}}
                <div x-data="{
                        temp: 28.4,
                        hum: 82,
                        tick() {
                            this.temp = (26 + Math.random() * 4).toFixed(1);
                            this.hum = Math.floor(76 + Math.random() * 10);
                        }
                     }"
                     x-init="setInterval(() => tick(), 3000)"
                     class="relative font-mono">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[11px] uppercase tracking-wider text-[#E8DFC8]/50">Grow Room A</span>
                        <span class="flex items-center gap-1.5 text-[11px] text-[#7FB069]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#7FB069] animate-pulse"></span> Online
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div class="bg-[#1B2E1F] rounded-md p-3.5">
                            <p class="text-2xl font-semibold text-[#E8DFC8]" x-text="temp + '°C'"></p>
                            <p class="text-[11px] text-[#E8DFC8]/50 mt-0.5">Temperature</p>
                        </div>
                        <div class="bg-[#1B2E1F] rounded-md p-3.5">
                            <p class="text-2xl font-semibold text-[#E8DFC8]" x-text="hum + '%'"></p>
                            <p class="text-[11px] text-[#E8DFC8]/50 mt-0.5">Humidity</p>
                        </div>
                    </div>
                    <p class="text-[11px] text-[#E8DFC8]/40 leading-relaxed">
                        Your dashboard keeps reading while you're away. Log in to see today's full chart.
                    </p>
                </div>

                <p class="relative text-[11px] text-[#E8DFC8]/30">
                    Solar by day, battery by night, grid as last resort.
                </p>
            </div>

            {{-- ============ RIGHT: FORM ============ --}}
            <div class="bg-[#1B2E1F] p-10 flex flex-col justify-center">
                <div class="lg:hidden text-center mb-8">
                    <a href="/" class="font-display text-2xl font-semibold text-[#E8DFC8]">MushroomCare</a>
                </div>

                <h1 class="font-display text-2xl font-semibold text-[#E8DFC8] mb-1.5">Welcome back</h1>
                <p class="text-sm text-[#E8DFC8]/50 mb-8">Log in to check your grow room.</p>

                @if (session('status'))
                    <div class="mb-5 text-sm text-[#7FB069] bg-[#243A29] border border-[#7FB069]/20 rounded-md px-4 py-3">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm text-[#E8DFC8]/70 mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               autocomplete="username"
                               class="w-full rounded-md bg-[#243A29] border border-white/10 text-[#E8DFC8] px-4 py-2.5
                                      placeholder:text-[#E8DFC8]/30
                                      focus:outline-none focus:ring-2 focus:ring-[#C9A648] focus:border-transparent">
                        @error('email')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm text-[#E8DFC8]/70">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-[#E8DFC8]/40 hover:text-[#C9A648] transition">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required
                               autocomplete="current-password"
                               class="w-full rounded-md bg-[#243A29] border border-white/10 text-[#E8DFC8] px-4 py-2.5
                                      placeholder:text-[#E8DFC8]/30
                                      focus:outline-none focus:ring-2 focus:ring-[#C9A648] focus:border-transparent">
                        @error('password')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-[#E8DFC8]/60">
                        <input type="checkbox" name="remember"
                               class="rounded border-white/20 bg-[#243A29] text-[#C9A648] focus:ring-[#C9A648] focus:ring-offset-0">
                        Remember me
                    </label>

                    <button type="submit"
                            class="w-full py-2.5 rounded-md bg-[#C9A648] text-[#1B2E1F] font-semibold hover:bg-[#dab35a] transition">
                        Log in
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="text-center text-sm text-[#E8DFC8]/40 mt-8">
                        New to MushroomCare?
                        <a href="{{ route('register') }}" class="text-[#C9A648] hover:text-[#dab35a] font-medium transition">Create an account</a>
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-layouts.guest>