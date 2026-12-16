@props(['title' => 'Dashboard Admin'])
@php
    $user = auth()->user();
    $initials = collect(explode(' ', $user->name))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $menuItems = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'adminOnly' => false],
        ['label' => 'Kelola Berita', 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'active' => request()->routeIs('admin.posts.*'), 'adminOnly' => false],
        ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index', 'active' => request()->routeIs('admin.announcements.*'), 'adminOnly' => false],
        ['label' => 'Hero Slider', 'icon' => 'view_carousel', 'route' => 'admin.hero-slides.index', 'active' => request()->routeIs('admin.hero-slides.*'), 'adminOnly' => true],
        ['label' => 'Sambutan & Visi-Misi', 'icon' => 'article', 'route' => 'admin.pages.index', 'active' => request()->routeIs('admin.pages.*'), 'adminOnly' => true],
        ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => request()->routeIs('admin.study-programs.*'), 'adminOnly' => true],
        ['label' => 'Fasilitas Kampus', 'icon' => 'apartment', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*'), 'adminOnly' => true],
        ['label' => 'Testimoni', 'icon' => 'format_quote', 'route' => 'admin.testimonials.index', 'active' => request()->routeIs('admin.testimonials.*'), 'adminOnly' => true],
        ['label' => 'Tautan Sistem', 'icon' => 'link', 'route' => 'admin.site-links.index', 'active' => request()->routeIs('admin.site-links.*'), 'adminOnly' => true],
        ['label' => 'Kelola Pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'adminOnly' => true],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Admin {{ config('portal.institution_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Source+Code+Pro:wght@500&family=Spectral:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex bg-light-surface">
        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 bg-light-primary text-light-on-primary flex flex-col justify-between border-r border-light-primary-container transition-transform duration-200 lg:static">
            <div class="flex flex-col overflow-y-auto">
                <div class="px-gutter-lg py-gutter-lg border-b border-light-primary-container flex items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm">
                        <img src="{{ asset('images/logo-uniga.svg') }}" alt="Lambang Universitas Garut" class="w-10 h-10 rounded object-cover">
                        <div class="flex flex-col">
                            <span class="font-display text-title-md text-light-on-primary leading-tight">UNIGA Admin</span>
                            <span class="font-label text-label-md text-light-secondary-container">Portal Redaksi</span>
                        </div>
                    </div>
                    <button type="button" @click="sidebarOpen = false" class="lg:hidden text-light-on-primary" aria-label="Tutup menu">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <nav aria-label="Menu Admin" class="p-gutter-md flex flex-col gap-gutter-xs">
                    @foreach ($menuItems as $item)
                        @if (! $item['adminOnly'] || $user->isAdmin())
                            <a href="{{ route($item['route']) }}"
                               @if($item['active']) aria-current="page" @endif
                               class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors {{ $item['active'] ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }}">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="p-gutter-md border-t border-light-primary-container flex flex-col gap-gutter-xs">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary font-label text-label-md transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                    <span>Lihat Portal Publik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary font-label text-label-md transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-4 sm:px-gutter-xl flex items-center justify-between gap-gutter-md">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu admin"
                            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant text-light-primary">
                        <span class="material-symbols-outlined text-[20px]">menu</span>
                    </button>
                    <h1 class="font-display text-headline-sm sm:text-headline-md text-light-primary truncate">{{ $title }}</h1>
                </div>

                <div class="flex items-center gap-gutter-md shrink-0">
                    <span class="hidden md:inline font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                        {{ now()->locale('id')->translatedFormat('d M Y') }}
                    </span>
                    <div class="flex items-center gap-gutter-sm pl-gutter-md border-l border-light-outline-variant">
                        <div class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md">
                            {{ $initials ?: 'AD' }}
                        </div>
                        <div class="hidden sm:flex flex-col">
                            <span class="font-label text-label-md text-light-on-surface">{{ $user->name }}</span>
                            <span class="font-label text-label-md text-light-on-surface-variant">{{ $user->roleLabel() }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-gutter-xl flex flex-col gap-gutter-lg">
                @if (session('status'))
                    <div role="status" class="rounded-md border border-success bg-success-container px-gutter-lg py-gutter-sm text-on-success-container font-body text-body-md">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded-md border border-light-error bg-light-error-container px-gutter-lg py-gutter-sm text-light-on-error-container font-body text-body-md">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
