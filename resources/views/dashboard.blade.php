<x-layouts.app>

    @php
        $header = 'Dashboard — Main Interface';
    @endphp

    <div
        x-data="{
            temp: 28.4,
            hum: 82,
            fanOn: false,
            history: [
                { time: '10:00', value: 26 },
                { time: '10:05', value: 27.5 },
                { time: '10:10', value: 28 },
                { time: '10:15', value: 29 },
                { time: '10:20', value: 28.4 },
                { time: '10:25', value: 27 },
                { time: '10:30', value: 28.4 },
            ],
            tick() {
                this.temp = parseFloat((26 + Math.random() * 4).toFixed(1));
                this.hum = Math.floor(76 + Math.random() * 10);
                this.fanOn = this.temp > 30;

                const now = new Date();
                const label = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
                this.history.push({ time: label, value: this.temp });
                if (this.history.length > 7) this.history.shift();
            },
            maxVal() {
                return Math.max(...this.history.map(h => h.value), 30);
            },
            barHeight(v) {
                return Math.round((v / this.maxVal()) * 100);
            }
        }"
        x-init="setInterval(() => tick(), 5000)"
        class="-m-6 lg:-m-8 relative"
    >
        {{-- ============ PHOTO BACKDROP (matches storyboard atmosphere) ============ --}}
        <div class="absolute inset-0 bg-cover bg-center"
             style="background-image: url('https://images.unsplash.com/photo-1518977676601-b53f82aba655?q=80&w=1600&auto=format&fit=crop');"></div>
        <div class="absolute inset-0 bg-[#F7F4ED]/85"></div>

        <div class="relative p-6 lg:p-8">

            {{-- ============ STAT CARDS — bordered, color-coded per storyboard ============ --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                {{-- Temperature — red --}}
                <div class="bg-white rounded-lg border-2 border-[#C0392B] p-6 text-center">
                    <svg class="w-10 h-10 mx-auto mb-3 text-[#1B2E1F]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2a2 2 0 00-2 2v9.17a3.5 3.5 0 102 0V4a2 2 0 00-2-2zm0 14.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3z"/>
                    </svg>
                    <p class="font-display text-3xl font-bold text-[#C0392B]" x-text="temp.toFixed(1) + '°C'"></p>
                    <p class="text-sm text-[#1B2E1F]/60 mt-1">Temperature</p>
                </div>

                {{-- Humidity — blue --}}
                <div class="bg-white rounded-lg border-2 border-[#2980B9] p-6 text-center">
                    <svg class="w-10 h-10 mx-auto mb-3 text-[#1B2E1F]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8 8 5 11.7 5 15.2A7 7 0 0012 22a7 7 0 007-6.8C19 11.7 16 8 12 2z"/>
                    </svg>
                    <p class="font-display text-3xl font-bold text-[#2980B9]" x-text="hum + '%'"></p>
                    <p class="text-sm text-[#1B2E1F]/60 mt-1">Humidity</p>
                </div>

                {{-- Fan Status — green --}}
                <div class="bg-white rounded-lg border-2 border-[#7FB069] p-6 text-center">
                    <svg class="w-10 h-10 mx-auto mb-3 text-[#1B2E1F]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12.6a2.1 2.1 0 100-4.2 2.1 2.1 0 000 4.2zm.9-9.8c2.3.3 4 2.2 3.7 4.4-.2 1.6-1.4 2.9-2.9 3.4.2-1.7-.3-3.5-1.5-4.8a4.6 4.6 0 01.7-3zm-7.6 4c1.7-1.5 4.2-1.6 6-.3-1.4 1-2.3 2.6-2.5 4.4-1.8-.2-3.3-1.5-3.7-3.3-.1-.3 0-.6.2-.8zm-1.6 8.4c-1.1-2.1-.5-4.7 1.4-6.1.8 1.7 2.3 2.9 4.1 3.3-1.1 1.5-2.8 2.4-4.7 2.4-.3 0-.6.1-.8.4zm10.6 2.3c-2.1 1-4.6.4-6-1.4 1.8-.6 3.2-2 3.9-3.7 1.4 1.1 2.2 2.8 2.2 4.6 0 .2-.1.4-.1.5z"/>
                    </svg>
                    <p class="font-display text-3xl font-bold text-[#7FB069]" x-text="fanOn ? 'ON' : 'OFF'"></p>
                    <p class="text-sm text-[#1B2E1F]/60 mt-1">Fan Status</p>
                </div>

                {{-- System — dark green --}}
                <div class="bg-white rounded-lg border-2 border-[#1B2E1F] p-6 text-center">
                    <svg class="w-10 h-10 mx-auto mb-3 text-[#1B2E1F]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm-1.1 14.5l-4-4 1.4-1.4 2.6 2.6 5.7-5.7 1.4 1.4-7.1 7.1z"/>
                    </svg>
                    <p class="font-display text-3xl font-bold text-[#1B2E1F]">ONLINE</p>
                    <p class="text-sm text-[#1B2E1F]/60 mt-1">System</p>
                </div>
            </div>

            {{-- ============ CHART ============ --}}
            <div class="bg-white rounded-lg p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-display text-base font-semibold text-[#1B2E1F]">Real-Time Monitoring Chart</h2>
                    <p class="text-xs text-[#1B2E1F]/45 italic">
                        Last updated: just now &nbsp;·&nbsp; Auto-refresh: 5s
                    </p>
                </div>

                <div class="flex items-end gap-3 h-48">
                    <template x-for="(point, index) in history" :key="index">
                        <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                            <span class="text-xs font-medium text-[#1B2E1F]/70" x-text="point.value + '°'"></span>
                            <div class="w-full bg-[#7FB069] rounded-sm transition-all duration-500"
                                 :style="'height: ' + barHeight(point.value) + '%'"></div>
                            <span class="text-[11px] text-[#1B2E1F]/40" x-text="index === history.length - 1 ? 'Now' : point.time"></span>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>

</x-layouts.app>