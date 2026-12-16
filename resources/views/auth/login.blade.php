<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ config('portal.institution_name') }}</title>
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
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col justify-between bg-light-surface-container-low">
        <header class="bg-light-primary text-light-on-primary border-b-4 border-light-secondary-container">
            <div class="max-w-7xl mx-auto px-4 sm:px-page-margin h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
                    <img src="{{ asset('images/logo-uniga.svg') }}" alt="Lambang Universitas Garut" class="w-9 h-9 rounded object-cover">
                    <span class="font-display text-headline-sm text-light-on-primary">{{ config('portal.institution_name') }}</span>
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary-container hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Portal Publik
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center px-4 sm:px-page-margin py-section-sm">
            <div class="w-full max-w-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 sm:p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
                <div class="flex flex-col items-center text-center gap-gutter-sm">
                    <img src="{{ asset('images/logo-uniga.svg') }}" alt="Lambang Universitas Garut" class="w-16 h-16 rounded-md object-cover border border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary uppercase">Sistem Pengelolaan Konten</span>
                        <h1 class="font-display text-headline-lg text-light-primary">Masuk Administrator</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Gunakan akun resmi pengelola portal {{ config('portal.institution_name') }} untuk mengakses dashboard redaksi.
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded border border-light-error bg-light-error-container px-gutter-md py-gutter-sm text-light-on-error-container font-body text-body-md">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md" x-data="{ showPassword: false }">
                    @csrf

                    <label class="flex flex-col gap-gutter-xs w-full">
                        <span class="font-label text-label-md text-light-on-surface">Email Institusi</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">mail</span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@uniga.ac.id" autocomplete="email" required autofocus
                                   class="w-full pl-10 pr-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    </label>

                    <label class="flex flex-col gap-gutter-xs w-full">
                        <span class="font-label text-label-md text-light-on-surface">Kata Sandi</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">lock</span>
                            <input :type="showPassword ? 'text' : 'password'" name="password" autocomplete="current-password" required
                                   class="w-full pl-10 pr-10 py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <button type="button" @click="showPassword = !showPassword" aria-label="Tampilkan atau sembunyikan kata sandi"
                                    class="absolute right-3 text-light-on-surface-variant hover:text-light-primary">
                                <span class="material-symbols-outlined text-[20px]" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </label>

                    <div class="flex items-center justify-between gap-gutter-sm">
                        <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                   class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                            <span class="font-body text-body-md text-light-on-surface-variant">Ingat sesi ini</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors font-label text-label-lg">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="pt-gutter-md border-t border-light-outline-variant text-center">
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Kendala akses akun? Hubungi <span class="font-mono text-mono-md text-light-primary">{{ config('portal.email') }}</span>
                    </p>
                </div>
            </div>
        </main>

        <footer class="py-gutter-md text-center font-body text-body-md text-light-on-surface-variant">
            &copy; {{ date('Y') }} Pusat Data dan Informasi {{ config('portal.institution_name') }}
        </footer>
    </div>
</body>
</html>
