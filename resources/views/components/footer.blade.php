<footer id="sistem-informasi" class="bg-light-primary text-light-on-primary border-t-4 border-light-secondary-container">
    <div class="max-w-7xl mx-auto px-4 sm:px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-md">
                <img src="{{ asset('images/logo-uniga.svg') }}" alt="Lambang Universitas Garut" class="w-11 h-11 rounded object-cover">
                <div>
                    <p class="font-display text-headline-sm text-light-on-primary">{{ config('portal.institution_name') }}</p>
                    <p class="font-label text-label-md text-light-secondary-container">Yayasan Universitas Garut</p>
                </div>
            </div>
            <p class="font-body text-body-md text-light-on-primary-container max-w-sm">
                {{ config('portal.address') }}
            </p>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-light-secondary-container">Sistem Informasi Terpadu</h3>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm font-body text-body-md text-light-on-primary-container">
                @forelse ($footerLinks as $link)
                    <li>
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="hover:text-light-secondary-container transition-colors">
                            {{ $link->label }}
                        </a>
                    </li>
                @empty
                    <li class="text-light-on-primary-container/75">Belum ada tautan sistem informasi.</li>
                @endforelse
            </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-light-secondary-container">Tautan Portal</h3>
            <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-primary-container">
                <li><a href="{{ route('profile') }}" class="hover:text-light-secondary-container transition-colors">Profil &amp; Visi-Misi</a></li>
                <li><a href="{{ route('posts.index') }}" class="hover:text-light-secondary-container transition-colors">Berita &amp; Pengumuman</a></li>
                <li><a href="{{ route('programs.index') }}" class="hover:text-light-secondary-container transition-colors">Program Studi</a></li>
                <li><a href="{{ route('facilities.index') }}" class="hover:text-light-secondary-container transition-colors">Fasilitas Kampus</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-light-secondary-container transition-colors">Login Administrator</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md font-body text-body-md text-light-on-primary-container">
            <span>&copy; {{ date('Y') }} {{ config('portal.institution_name') }}. Seluruh hak cipta dilindungi.</span>
            <span class="font-mono text-mono-md">{{ config('portal.domain') }}</span>
        </div>
    </div>
</footer>
