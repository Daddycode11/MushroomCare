<x-layouts.guest>
    <div class="min-h-screen bg-[#1B2E1F] flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-4xl grid lg:grid-cols-2 gap-0 rounded-lg overflow-hidden border border-white/10">

            {{-- ============ LEFT: SYSTEM PANEL (signature, mirrors hero) ============ --}}
            <div class="hidden lg:flex flex-col justify-between bg-[#243A29] p-10 relative overflow-hidden order-2 lg:order-1">
                <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-[#C9A648]/[0.04]"></div>
                <div class="absolute bottom-0 right-0 w-56 h-56 rounded-full bg-[#7FB069]/[0.04] translate-x-1/2 translate-y-1/3"></div>

                <div class="relative">
                    <a href="/" class="font-display text-xl font-semibold text-[#E8DFC8]">MushroomCare</a>
                    <p class="text-xs uppercase tracking-wider text-[#C9A648]/80 mt-3">Hybrid Solar–Grid · IoT-Enabled</p>
                </div>

                <div class="relative">
                    <p class="font-display text-xl text-[#E8DFC8] leading-snug mb-6">
                        One account, every grow room you manage.
                    </p>
                    <ul class="space-y-4 text-sm text-[#E8DFC8]/65">
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#C9A648] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Real-time temperature and humidity, refreshed every 5 seconds.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#C9A648] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Manual override for fan, humidifier, and buzzer — or leave it on auto.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#C9A648] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Weekly reports on uptime, climate averages, and estimated yield.</span>
                        </li>
                    </ul>
                </div>

                <p class="relative text-[11px] text-[#E8DFC8]/30">
                    Solar by day, battery by night, grid as last resort.
                </p>
            </div>

            {{-- ============ RIGHT: FORM ============ --}}
            <div class="bg-[#1B2E1F] p-10 flex flex-col justify-center order-1 lg:order-2">
                <div class="lg:hidden text-center mb-8">
                    <a href="/" class="font-display text-2xl font-semibold text-[#E8DFC8]">MushroomCare</a>
                </div>

                <h1 class="font-display text-2xl font-semibold text-[#E8DFC8] mb-1.5">Create your account</h1>
                <p class="text-sm text-[#E8DFC8]/50 mb-8">Set up access to your grow room dashboard.</p>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm text-[#E8DFC8]/70 mb-1.5">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                               autocomplete="name"
                               class="w-full rounded-md bg-[#243A29] border border-white/10 text-[#E8DFC8] px-4 py-2.5
                                      placeholder:text-[#E8DFC8]/30
                                      focus:outline-none focus:ring-2 focus:ring-[#C9A648] focus:border-transparent">
                        @error('name')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm text-[#E8DFC8]/70 mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               autocomplete="username"
                               class="w-full rounded-md bg-[#243A29] border border-white/10 text-[#E8DFC8] px-4 py-2.5
                                      placeholder:text-[#E8DFC8]/30
                                      focus:outline-none focus:ring-2 focus:ring-[#C9A648] focus:border-transparent">
                        @error('email')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm text-[#E8DFC8]/70 mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required
                               autocomplete="new-password"
                               class="w-full rounded-md bg-[#243A29] border border-white/10 text-[#E8DFC8] px-4 py-2.5
                                      placeholder:text-[#E8DFC8]/30
                                      focus:outline-none focus:ring-2 focus:ring-[#C9A648] focus:border-transparent">
                        @error('password')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm text-[#E8DFC8]/70 mb-1.5">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                               autocomplete="new-password"
                               class="w-full rounded-md bg-[#243A29] border border-white/10 text-[#E8DFC8] px-4 py-2.5
                                      placeholder:text-[#E8DFC8]/30
                                      focus:outline-none focus:ring-2 focus:ring-[#C9A648] focus:border-transparent">
                        @error('password_confirmation')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 rounded-md bg-[#C9A648] text-[#1B2E1F] font-semibold hover:bg-[#dab35a] transition">
                        Create account
                    </button>
                </form>

                <p class="text-center text-sm text-[#E8DFC8]/40 mt-8">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-[#C9A648] hover:text-[#dab35a] font-medium transition">Log in</a>
                </p>
            </div>

        </div>
    </div>
</x-layouts.guest>