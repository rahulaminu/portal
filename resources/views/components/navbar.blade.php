@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Berita & Pengumuman', 'route' => 'posts.index', 'active' => request()->routeIs('posts.*')],
        ['label' => 'Program Studi', 'route' => 'programs.index', 'active' => request()->routeIs('programs.*')],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
    ];
@endphp

<!-- Top Utility Bar -->
<div class="bg-light-primary text-light-on-primary border-b border-light-primary-container">
    <div class="max-w-7xl mx-auto px-4 sm:px-page-margin py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
        <div class="flex flex-wrap items-center gap-gutter-md sm:gap-gutter-lg">
            <span class="inline-flex items-center gap-gutter-xs font-mono text-mono-md text-light-on-primary-container tabular-nums">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">call</span>
                {{ config('portal.phone') }}
            </span>
            <span class="hidden sm:inline-flex items-center gap-gutter-xs font-body text-body-md text-light-on-primary-container">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">mail</span>
                {{ config('portal.email') }}
            </span>
        </div>
        <div class="flex items-center gap-gutter-md">
            @foreach ($topbarLinks as $link)
                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="hidden sm:inline font-label text-label-md text-light-on-primary-container hover:text-light-secondary-container transition-colors">
                    {{ $link->label }}
                </a>
            @endforeach
            @auth
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary-container hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">dashboard</span>
                    Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary-container hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">lock</span>
                    Portal Admin
                </a>
            @endauth
        </div>
    </div>
</div>

<!-- Main Navbar -->
<header x-data="{ open: false }" class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-page-margin h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm sm:gap-gutter-md min-w-0">
            <img src="{{ asset('images/logo-uniga.svg') }}" alt="Lambang Universitas Garut" class="w-11 h-11 sm:w-12 sm:h-12 rounded object-cover border border-light-outline-variant shrink-0">
            <div class="flex flex-col min-w-0">
                <span class="font-display text-headline-sm text-light-primary leading-tight truncate">{{ config('portal.institution_name') }}</span>
                <span class="font-label text-label-md text-light-on-surface-variant truncate">{{ config('portal.tagline') }}</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if($item['active']) aria-current="page" @endif
                   class="font-label text-label-lg transition-colors {{ $item['active'] ? 'text-light-primary border-b-2 border-light-secondary-container pb-1' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a href="{{ route('programs.index') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-light-secondary-container text-light-on-secondary-container hover:bg-gold-accent transition-colors font-label text-label-lg">
                Program Studi
            </a>

            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-[22px]" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="open" x-cloak @click.outside="open = false" class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-gutter-md">
        <nav aria-label="Navigasi Mobile" class="flex flex-col gap-gutter-xs">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @click="open = false"
                   class="px-gutter-md py-gutter-sm rounded font-label text-label-lg {{ $item['active'] ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
