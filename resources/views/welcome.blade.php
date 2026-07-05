<x-layouts.guest>

    {{-- ============ NAV ============ --}}
    <header class="sticky top-0 z-50 bg-[#1B2E1F]/95 backdrop-blur border-b border-white/10">
        <nav class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="font-display text-xl font-semibold text-[#E8DFC8] tracking-tight">
                MushroomCare
            </a>
            <div class="hidden md:flex items-center gap-8 text-sm text-[#E8DFC8]/80">
                <a href="#how-it-works" class="hover:text-[#C9A648] transition">How it works</a>
                <a href="#features" class="hover:text-[#C9A648] transition">Features</a>
                <a href="#power" class="hover:text-[#C9A648] transition">Power system</a>
            </div>
           @if (Route::has('login'))
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-4 py-2 rounded-md bg-[#C9A648] text-[#1B2E1F] text-sm font-semibold hover:bg-[#dab35a] transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-md border border-[#C9A648]/60 text-[#E8DFC8] text-sm font-medium hover:border-[#C9A648] hover:text-[#C9A648] transition">
                            Farmer Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 rounded-md bg-[#C9A648] text-[#1B2E1F] text-sm font-semibold hover:bg-[#dab35a] transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </nav>
    </header>

    {{-- ============ HERO ============ --}}
    <section class="bg-[#1B2E1F] text-[#E8DFC8]">
        <div class="max-w-6xl mx-auto px-6 pt-20 pb-24 grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-[#C9A648] text-sm font-medium tracking-wide uppercase mb-4">
                    Hybrid Solar–Grid · IoT-Enabled
                </p>
                <h1 class="font-display text-5xl md:text-6xl leading-[1.05] font-semibold mb-6">
                    Smart farming starts with smart sensing.
                </h1>
                <p class="text-lg text-[#E8DFC8]/75 leading-relaxed mb-8 max-w-md">
                    Automated temperature and humidity control for mushroom cultivation —
                    monitored in real time, powered by the sun, accessible from any device.
                </p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 rounded-md bg-[#C9A648] text-[#1B2E1F] font-semibold hover:bg-[#dab35a] transition">
                        Open Farmer Login
                    </a>
                    <a href="#how-it-works" class="text-sm text-[#E8DFC8]/70 hover:text-[#E8DFC8] underline underline-offset-4">
                        See how it works
                    </a>
                </div>
            </div>

            {{-- Signature element: live-style sensor readout --}}
            <div x-data="{
                    temp: 28.4,
                    hum: 82,
                    tick() {
                        this.temp = (26 + Math.random() * 4).toFixed(1);
                        this.hum = Math.floor(76 + Math.random() * 10);
                    }
                 }"
                 x-init="setInterval(() => tick(), 3000)"
                 class="bg-[#243A29] border border-white/10 rounded-lg p-6 font-mono">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-xs uppercase tracking-wider text-[#E8DFC8]/50">Live Grow Room</span>
                    <span class="flex items-center gap-1.5 text-xs text-[#7FB069]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#7FB069] animate-pulse"></span> Online
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div class="bg-[#1B2E1F] rounded-md p-4">
                        <p class="text-3xl font-semibold" x-text="temp + '°C'"></p>
                        <p class="text-xs text-[#E8DFC8]/50 mt-1">Temperature</p>
                    </div>
                    <div class="bg-[#1B2E1F] rounded-md p-4">
                        <p class="text-3xl font-semibold" x-text="hum + '%'"></p>
                        <p class="text-xs text-[#E8DFC8]/50 mt-1">Humidity</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs text-[#E8DFC8]/50 border-t border-white/10 pt-4">
                    <span>Auto-refresh · 5s</span>
                    <span>Fan: OFF · Humidifier: ON</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FEATURES ============ --}}
    <section id="features" class="bg-[#F7F4ED] py-24">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="font-display text-3xl font-semibold mb-3">Built for the grow room, not the server room</h2>
            <p class="text-[#1B2E1F]/60 max-w-xl mb-14">Every farmer-facing screen, from first login to the weekly yield report.</p>

            <div class="grid md:grid-cols-3 gap-px bg-[#1B2E1F]/10">
                @php
                    $features = [
                        ['M3 13.5l4-4 3 3 6-7 4 4', 'Real-Time Monitoring', 'Live temperature and humidity charts that update every five seconds, viewable from any web-connected device.'],
                        ['M5 6h14M5 6a2 2 0 100-4 2 2 0 000 4zm9 6h5M9 12a2 2 0 11-4 0 2 2 0 014 0zm5 6h5M9 18a2 2 0 11-4 0 2 2 0 014 0z', 'Manual Override', 'Switch fan, humidifier, and buzzer on or off directly, or hand control back to automatic threshold logic.'],
                        ['M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z', 'Threshold-Based Logic', 'Fan activates above 30°C, humidifier below 70% humidity — the system reacts before you have to.'],
                        ['M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'Alert System', 'Critical, warning, and emergency alerts logged automatically, with room to add email or SMS notification.'],
                        ['M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-9 0h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2z', 'Weekly Reports', 'Average temperature, humidity, uptime, and estimated yield, summarized automatically every week.'],
                        ['M13 10V3L4 14h7v7l9-11h-7z', 'Hybrid Power Awareness', 'Dashboard shows solar output and battery charge, so you know when grid backup has kicked in.'],
                    ];
                @endphp
                @foreach ($features as [$icon, $title, $desc])
                    <div class="bg-[#F7F4ED] p-8 hover:bg-white transition">
                        <div class="w-10 h-10 rounded-md bg-[#1B2E1F]/5 flex items-center justify-center mb-5">
                            <svg class="w-5 h-5 text-[#3D5A45]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-semibold mb-2">{{ $title }}</h3>
                        <p class="text-sm text-[#1B2E1F]/65 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ HOW IT WORKS (real sequence — numbered) ============ --}}
    <section id="how-it-works" class="bg-[#1B2E1F] text-[#E8DFC8] py-24">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="font-display text-3xl font-semibold mb-14">How data reaches your screen</h2>
            <div class="grid md:grid-cols-4 gap-8">
                @php
                    $flow = [
                        ['01', 'Sensors', 'DHT11/DHT22 reads temperature and humidity inside the grow room.'],
                        ['02', 'Arduino', 'Controller applies threshold logic and transmits readings over radio frequency.'],
                        ['03', 'Cloud Server', 'Web system processes and stores incoming data, logging alerts as they occur.'],
                        ['04', 'Your Dashboard', 'Readings, charts, and controls appear in real time, wherever you are.'],
                    ];
                @endphp
                @foreach ($flow as [$num, $title, $desc])
                    <div>
                        <p class="text-[#C9A648] font-display text-2xl mb-3">{{ $num }}</p>
                        <h3 class="font-semibold mb-2">{{ $title }}</h3>
                        <p class="text-sm text-[#E8DFC8]/65 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ POWER SYSTEM ============ --}}
    <section id="power" class="bg-[#F7F4ED] py-24">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="font-display text-3xl font-semibold mb-4">Solar by day, battery by night, grid as last resort</h2>
                <p class="text-[#1B2E1F]/65 leading-relaxed mb-6">
                    The system draws from a solar panel during daylight hours, stores surplus in a battery bank,
                    and only calls on grid power when battery charge runs low — keeping the cultivation system
                    running through cloudy days and power interruptions alike.
                </p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#C9A648] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <circle cx="12" cy="12" r="4" stroke-linecap="round" stroke-linejoin="round" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
                        </svg>
                        <span>Solar panel charges the battery bank throughout the day.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#C9A648] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <rect x="3" y="7" width="16" height="10" rx="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 10v4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 10v4" />
                        </svg>
                        <span>Battery powers Arduino and sensors overnight.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#C9A648] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Grid backup activates only when battery charge is low.</span>
                    </li>
                </ul>
            </div>
            <div class="bg-[#1B2E1F] rounded-lg p-8 text-[#E8DFC8]">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <p class="font-display text-3xl text-[#C9A648]">4.2</p>
                        <p class="text-xs text-[#E8DFC8]/60 mt-1">kWh/day avg.</p>
                    </div>
                    <div>
                        <p class="font-display text-3xl text-[#C9A648]">98.7%</p>
                        <p class="text-xs text-[#E8DFC8]/60 mt-1">Uptime</p>
                    </div>
                    <div>
                        <p class="font-display text-3xl text-[#C9A648]">100%</p>
                        <p class="text-xs text-[#E8DFC8]/60 mt-1">Solar-powered week</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ CTA ============ --}}
    <section class="bg-[#E8DFC8] py-20">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h2 class="font-display text-3xl font-semibold mb-4 text-[#1B2E1F]">Ready to check your grow room?</h2>
            <p class="text-[#1B2E1F]/65 mb-8">Log in to view live readings, adjust controls, and review this week's report.</p>
            <a href="{{ route('login') }}"
               class="inline-block px-8 py-3 rounded-md bg-[#1B2E1F] text-[#E8DFC8] font-semibold hover:bg-[#243A29] transition">
                Farmer Login
            </a>
        </div>
    </section>

    {{-- ============ FOOTER ============ --}}
    <footer class="bg-[#1B2E1F] text-[#E8DFC8]/50 py-10">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-sm">
            <span class="font-display text-[#E8DFC8]">MushroomCare</span>
            <span>Hybrid Solar–Grid IoT System for Mushroom Cultivation</span>
        </div>
    </footer>

</x-layouts.guest>