<x-layouts.admin title="Sambutan & Visi-Misi">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <section class="lg:col-span-5 flex flex-col gap-gutter-md">
            <div class="w-full overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Halaman</th>
                            <th scope="col" class="px-gutter-md py-gutter-md text-right font-label text-label-md text-light-on-surface-variant uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($pages as $page)
                            <tr class="{{ $editing && $editing->id === $page->id ? 'bg-light-surface-container-low' : '' }}">
                                <td class="px-gutter-md py-gutter-md">
                                    <p class="font-body text-body-md text-light-on-surface font-semibold">{{ $page->subtitle ?: $page->slug }}</p>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $page->slug }}</span>
                                </td>
                                <td class="px-gutter-md py-gutter-md text-right">
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="inline-flex items-center gap-1 px-gutter-md py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container font-label text-label-md">
                                        Sunting
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="lg:col-span-7 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            @if ($editing)
                <div class="border-b border-light-outline-variant pb-gutter-sm">
                    <h2 class="font-headline text-headline-sm text-light-primary">Sunting: {{ $editing->subtitle ?: $editing->slug }}</h2>
                    <p class="font-mono text-mono-md text-light-on-surface-variant">Slug: {{ $editing->slug }}</p>
                </div>

                <form method="POST" action="{{ route('admin.pages.update', $editing) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                    @csrf
                    @method('PUT')

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Judul Utama</span>
                        <input type="text" name="title" value="{{ old('title', $editing->title) }}" required
                               class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Label Seksi / Subjudul</span>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $editing->subtitle) }}"
                               class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Konten</span>
                        <textarea name="content" rows="5" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">{{ old('content', $editing->content) }}</textarea>
                    </label>

                    @if ($editing->slug === 'sambutan')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            <label class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-light-on-surface">Nama Pimpinan</span>
                                <input type="text" name="leader_name" value="{{ old('leader_name', $editing->meta['leader_name'] ?? '') }}"
                                       class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                            </label>
                            <label class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-light-on-surface">Jabatan Pimpinan</span>
                                <input type="text" name="leader_title" value="{{ old('leader_title', $editing->meta['leader_title'] ?? '') }}"
                                       class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                            </label>
                        </div>
                    @endif

                    @if ($editing->slug === 'visi-misi')
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-light-on-surface">Visi Institusi</span>
                            <textarea name="vision" rows="2" class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">{{ old('vision', $editing->meta['vision'] ?? '') }}</textarea>
                        </label>
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-light-on-surface">Daftar Misi (satu poin per baris)</span>
                            <textarea name="missions_text" rows="4" class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">{{ old('missions_text', implode("\n", $editing->meta['missions'] ?? [])) }}</textarea>
                        </label>
                    @endif

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Foto / Gambar (Opsional, maks. 2 MB)</span>
                        <input type="file" name="image" accept="image/*" class="font-body text-body-md">
                    </label>

                    <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $editing->is_published)) class="rounded border-light-outline-variant text-light-primary">
                        <span class="font-body text-body-md text-light-on-surface">Tampilkan di portal publik</span>
                    </label>

                    <div class="flex justify-end pt-gutter-sm border-t border-light-outline-variant">
                        <button type="submit" class="px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            @endif
        </section>
    </div>
</x-layouts.admin>
