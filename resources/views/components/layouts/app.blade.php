<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MushroomCare') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F7F4ED]" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">

        {{-- ============ SIDEBAR ============ --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-[#E8DFC8] flex flex-col
                   transition-transform duration-200 lg:translate-x-0 shrink-0">

            <div class="flex items-center justify-between px-6 py-5 border-b border-[#1B2E1F]/10">
                <a href="{{ route('dashboard') }}" class="font-display text-lg font-semibold text-[#1B2E1F]">
                    MushroomCare
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-[#1B2E1F]/50 hover:text-[#1B2E1F]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1">
                @php
                    $navLinks = [
                        ['dashboard', 'Dashboard', 'M3 13.5l4-4 3 3 6-7 4 4'],
                        ['control', 'Control Page', 'M5 6h14M5 6a2 2 0 100-4 2 2 0 000 4zm9 6h5M9 12a2 2 0 11-4 0 2 2 0 014 0zm5 6h5M9 18a2 2 0 11-4 0 2 2 0 014 0z'],
                        ['logic', 'Decision & Logic', 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z'],
                        ['alerts', 'Alert System', 'M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                        ['hardware', 'Hardware Layer', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                        ['overview', 'System Overview', 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                        ['monitoring', 'Monitoring Page', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['announcements', 'Announcement', 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
                        ['reports', 'Report', 'M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-9 0h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2z'],
                    ];
                    $current = request()->routeIs('power-system') ? 'power' : (Route::currentRouteName() ?? '');
                @endphp

                @foreach ($navLinks as [$routeName, $label, $icon])
                    @php $active = Route::currentRouteName() === $routeName; @endphp
                    <a href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-medium transition
                              {{ $active
                                    ? 'bg-[#1B2E1F] text-[#E8DFC8]'
                                    : 'text-[#1B2E1F]/70 hover:bg-[#1B2E1F]/8 hover:text-[#1B2E1F]' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                    </a>
                @endforeach

                <a href="{{ Route::has('power-system') ? route('power-system') : '#' }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-medium transition
                          {{ Route::currentRouteName() === 'power-system'
                                ? 'bg-[#1B2E1F] text-[#E8DFC8]'
                                : 'text-[#1B2E1F]/70 hover:bg-[#1B2E1F]/8 hover:text-[#1B2E1F]' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Power System
                </a>
            </nav>

            <div class="px-4 py-4 border-t border-[#1B2E1F]/10">
                <p class="text-xs text-[#1B2E1F]/45 px-2 mb-2">Logged in as</p>
                <div class="flex items-center justify-between px-2">
                    <span class="text-sm font-medium text-[#1B2E1F] truncate">{{ auth()->user()->name ?? 'Farmer' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs text-[#1B2E1F]/50 hover:text-[#C9A648] font-medium transition">
                            Log out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- mobile backdrop --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/40 z-30 lg:hidden" style="display: none;"></div>

        {{-- ============ MAIN COLUMN ============ --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- topbar --}}
            <header class="bg-[#1B2E1F] text-[#E8DFC8] px-6 py-5 flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-[#E8DFC8]/70 hover:text-[#E8DFC8]">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="font-display text-xl font-semibold">
                    {{ $header ?? 'Dashboard' }}
                </h1>
            </header>

            {{-- page content --}}
            <main class="flex-1 p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>