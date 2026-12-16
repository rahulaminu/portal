@php
    $isAnnouncement = $type === \App\Models\Post::TYPE_ANNOUNCEMENT;
    $label = $isAnnouncement ? 'Pengumuman' : 'Berita';
    $routePrefix = $isAnnouncement ? 'admin.announcements' : 'admin.posts';
    $categories = $isAnnouncement
        ? ['Penting', 'Beasiswa', 'Akademik', 'Kemahasiswaan']
        : ['Akademik', 'Riset & Inovasi', 'Kemahasiswaan', 'Kemitraan'];
@endphp

<x-layouts.admin :title="'Kelola ' . $label">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <!-- Left Table -->
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
            <form method="GET" action="{{ route($routePrefix . '.index') }}" class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="relative flex items-center w-full sm:w-64">
                    <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul {{ strtolower($label) }}..."
                           class="w-full pl-10 pr-gutter-md py-gutter-sm min-h-[40px] rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface">
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <select name="status" aria-label="Filter status"
                            class="px-gutter-md py-gutter-sm min-h-[40px] rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface">
                        <option value="">Semua Status</option>
                        <option value="published" @selected($status === 'published')>Terbit</option>
                        <option value="draft" @selected($status === 'draft')>Draf</option>
                    </select>
                    <button type="submit" class="px-gutter-md py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary font-label text-label-lg">
                        Filter
                    </button>
                </div>
            </form>

            <div class="w-full overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Judul {{ $label }}</th>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Status</th>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Tanggal</th>
                            <th scope="col" class="px-gutter-md py-gutter-md text-right font-label text-label-md text-light-on-surface-variant uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($posts as $post)
                            <tr class="hover:bg-light-surface-container-low transition-colors">
                                <td class="px-gutter-md py-gutter-md">
                                    <p class="font-body text-body-md text-light-on-surface font-semibold">{{ $post->title }}</p>
                                    <span class="font-label text-label-md text-light-on-surface-variant">{{ $post->category }}</span>
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $post->status === 'published' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                        {{ $post->status === 'published' ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-gutter-md py-gutter-md font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                                    {{ $post->formattedDate() }}
                                </td>
                                <td class="px-gutter-md py-gutter-md text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <a href="{{ route($routePrefix . '.edit', $post) }}" aria-label="Sunting {{ strtolower($label) }}"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                        </a>
                                        <form method="POST" action="{{ route($routePrefix . '.destroy', $post) }}" onsubmit="return confirm('Hapus {{ strtolower($label) }} ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ strtolower($label) }}"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-error hover:bg-light-error-container">
                                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-md py-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                                    Belum ada data {{ strtolower($label) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $posts->links() }}
        </section>

        <!-- Right Form -->
        <section class="lg:col-span-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <div class="border-b border-light-outline-variant pb-gutter-sm flex items-center justify-between gap-gutter-sm">
                <div>
                    <h2 class="font-headline text-headline-sm text-light-primary">
                        {{ $editing ? 'Sunting ' . $label : 'Tambah ' . $label }}
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Lengkapi data {{ strtolower($label) }} untuk portal publik.
                    </p>
                </div>
                @if ($editing)
                    <a href="{{ route($routePrefix . '.index') }}" class="font-label text-label-md text-light-primary hover:underline">Batal</a>
                @endif
            </div>

            <form method="POST"
                  action="{{ $editing ? route($routePrefix . '.update', $editing) : route($routePrefix . '.store') }}"
                  enctype="multipart/form-data"
                  class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-gutter-xs w-full">
                    <span class="font-label text-label-md text-light-on-surface">Judul {{ $label }}</span>
                    <input type="text" name="title" value="{{ old('title', $editing?->title) }}" required
                           class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Kategori</span>
                        <select name="category" class="px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category', $editing?->category) === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Status Publikasi</span>
                        <select name="status" class="px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                            <option value="published" @selected(old('status', $editing?->status) === 'published')>Terbit</option>
                            <option value="draft" @selected(old('status', $editing?->status ?? 'draft') === 'draft')>Draf</option>
                        </select>
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Ringkasan Singkat</span>
                    <textarea name="excerpt" rows="2" class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">{{ old('excerpt', $editing?->excerpt) }}</textarea>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Isi {{ $label }}</span>
                    <textarea name="content" rows="5" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">{{ old('content', $editing?->content) }}</textarea>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Gambar Sampul (Opsional, maks. 2 MB)</span>
                    <input type="file" name="image" accept="image/*" class="font-body text-body-md text-light-on-surface-variant">
                </label>

                <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                    <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors font-label text-label-lg">
                        {{ $editing ? 'Perbarui ' . $label : 'Simpan ' . $label }}
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.admin>
