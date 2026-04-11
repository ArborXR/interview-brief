<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'ArborXR') }}</title>
    <link rel="icon" type="image/svg+xml" href="/imgs/logo-icon.svg" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.ts'])
</head>
<body class="min-h-screen bg-zinc-50 font-sans antialiased">

    {{-- Desktop sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-[220px] flex-col border-r border-zinc-200/80 bg-white lg:flex">
        {{-- Brand --}}
        <div class="flex h-14 items-center border-b border-zinc-100 px-5">
            <img src="/imgs/logo-dark.svg" alt="ArborXR" class="h-5 w-auto" />
        </div>

        {{-- Navigation --}}
        <nav class="flex flex-1 flex-col gap-0.5 px-3 py-3">
            <a href="/devices"
               @class([
                   'group flex items-center gap-2.5 rounded-md px-2.5 py-1.5 text-[13px] font-medium transition-colors',
                   'bg-zinc-100 text-zinc-900' => request()->is('devices*'),
                   'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-900' => !request()->is('devices*'),
               ])>
                <svg class="size-4 shrink-0 text-zinc-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M2 4.25A2.25 2.25 0 0 1 4.25 2h11.5A2.25 2.25 0 0 1 18 4.25v8.5A2.25 2.25 0 0 1 15.75 15h-3.105a3.501 3.501 0 0 1 1.1 1.677A.75.75 0 0 1 13.026 17H6.974a.75.75 0 0 1-.719-.948 3.501 3.501 0 0 1 1.1-1.677H4.25A2.25 2.25 0 0 1 2 12.75v-8.5Zm1.5 0a.75.75 0 0 1 .75-.75h11.5a.75.75 0 0 1 .75.75v7.5a.75.75 0 0 1-.75.75H4.25a.75.75 0 0 1-.75-.75v-7.5Z" clip-rule="evenodd" />
                </svg>
                Devices
            </a>

            <a href="#"
               class="group flex items-center gap-2.5 rounded-md px-2.5 py-1.5 text-[13px] font-medium text-zinc-500 transition-colors hover:bg-zinc-50 hover:text-zinc-900">
                <svg class="size-4 shrink-0 text-zinc-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.84 1.804A1 1 0 0 1 8.82 1h2.36a1 1 0 0 1 .98.804l.331 1.652a6.993 6.993 0 0 1 1.929 1.115l1.598-.54a1 1 0 0 1 1.186.447l1.18 2.044a1 1 0 0 1-.205 1.251l-1.267 1.113a7.047 7.047 0 0 1 0 2.228l1.267 1.113a1 1 0 0 1 .206 1.25l-1.18 2.045a1 1 0 0 1-1.187.447l-1.598-.54a6.993 6.993 0 0 1-1.929 1.115l-.33 1.652a1 1 0 0 1-.98.804H8.82a1 1 0 0 1-.98-.804l-.331-1.652a6.993 6.993 0 0 1-1.929-1.115l-1.598.54a1 1 0 0 1-1.186-.447l-1.18-2.044a1 1 0 0 1 .205-1.251l1.267-1.114a7.05 7.05 0 0 1 0-2.227L1.821 7.773a1 1 0 0 1-.206-1.25l1.18-2.045a1 1 0 0 1 1.187-.447l1.598.54A6.992 6.992 0 0 1 7.51 3.456l.33-1.652ZM10 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                </svg>
                Settings
            </a>
        </nav>

        {{-- Footer --}}
        <div class="border-t border-zinc-100 px-5 py-3">
            <p class="text-[11px] text-zinc-400">{{ date('Y') }} Jeremy Kenedy</p>
        </div>
    </aside>

    {{-- Mobile header --}}
    <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-zinc-200/80 bg-white px-4 lg:hidden"
            x-data="{ mobileNav: false }">
        <button @click="mobileNav = !mobileNav" class="flex items-center justify-center rounded-md p-1 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900">
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75Zm0 10.5a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75ZM2 10a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
            </svg>
        </button>

        <div class="flex items-center gap-2">
            {{-- Logo was showing twice, so i commented it out. not sure if that was intentional. --}}
            {{-- <img src="/imgs/logo-icon.svg" alt="ArborXR" class="h-5 w-auto" /> --}}
            <img src="/imgs/logo-dark.svg" alt="ArborXR" class="h-3.5 w-auto" />
        </div>

        {{-- Mobile nav overlay --}}
        <div x-show="mobileNav"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileNav = false"
             class="fixed inset-0 top-14 z-40 bg-black/20 backdrop-blur-sm"
             style="display: none;">
        </div>

        <nav x-show="mobileNav"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             @click.outside="mobileNav = false"
             class="fixed inset-y-0 left-0 top-14 z-50 w-64 border-r border-zinc-200/80 bg-white p-3"
             style="display: none;">
            <a href="/devices"
               @class([
                   'flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm font-medium transition-colors',
                   'bg-zinc-100 text-zinc-900' => request()->is('devices*'),
                   'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-900' => !request()->is('devices*'),
               ])>
                Devices
            </a>
            <a href="#" class="flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm font-medium text-zinc-500 transition-colors hover:bg-zinc-50 hover:text-zinc-900">
                Settings
            </a>
        </nav>
    </header>

    {{-- Main content --}}
    <main class="lg:pl-[220px]">
        <div class="mx-auto max-w-6xl px-6 py-8">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
    @fluxScripts
</body>
</html>
