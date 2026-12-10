@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        @fluxAppearance
        {{ $head ?? '' }}
    </head>
    <body class="min-h-screen bg-white text-zinc-800 antialiased dark:bg-zinc-900 dark:text-zinc-200">
        <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:dropdown class="lg:hidden" position="bottom" align="start">
                <flux:button variant="ghost" icon="bars-2" aria-label="Menu" />

                <flux:menu>
                    <flux:menu.item :href="route('events.index')" wire:navigate>Events</flux:menu.item>
                    <flux:menu.item :href="route('news.index')" wire:navigate>News</flux:menu.item>
                </flux:menu>
            </flux:dropdown>

            <flux:brand :href="route('home')" :name="config('app.name')" class="me-4" wire:navigate />

            <flux:navbar class="-mb-px max-lg:hidden">
                <flux:navbar.item :href="route('events.index')" :current="request()->routeIs('events.*')" wire:navigate>Events</flux:navbar.item>
                <flux:navbar.item :href="route('news.index')" :current="request()->routeIs('news.*')" wire:navigate>News</flux:navbar.item>
            </flux:navbar>

            <flux:spacer />

            @auth
                <flux:dropdown position="bottom" align="end">
                    <flux:profile :name="auth()->user()->name" :avatar="auth()->user()->getFilamentAvatarUrl()" />

                    <flux:menu>
                        @foreach (\Filament\Facades\Filament::getPanels() as $panel)
                            @if (auth()->user()->canAccessPanel($panel))
                                <flux:menu.item :href="$panel->getUrl()">
                                    {{ $panel->getId() === 'member' ? 'My account' : str($panel->getId())->headline().' panel' }}
                                </flux:menu.item>
                            @endif
                        @endforeach

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('filament.member.auth.logout') }}">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">Sign out</flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @else
                <div class="flex gap-2">
                    <flux:button variant="ghost" size="sm" :href="route('filament.member.auth.login')">Sign in</flux:button>
                    <flux:button variant="primary" size="sm" :href="route('filament.member.auth.register')">Join</flux:button>
                </div>
            @endauth
        </flux:header>

        <flux:main container>
            {{ $slot }}
        </flux:main>

        <flux:footer container class="border-t border-zinc-200 dark:border-zinc-700">
            <flux:text size="sm">&copy; {{ now()->year }} {{ config('app.name') }}</flux:text>
        </flux:footer>

        @livewireScripts
        @fluxScripts
        @stack('scripts')
    </body>
</html>
