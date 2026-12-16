<x-layouts.admin title="Kelola Tautan Sistem Informasi">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
            <form method="GET" action="{{ route('admin.site-links.index') }}" class="flex items-center gap-gutter-sm">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama tautan..."
                       class="w-full sm:w-64 px-gutter-md py-gutter-sm min-h-[40px] rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                <button type="submit" class="px-gutter-md py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary font-label text-label-lg">Cari</button>
            </form>

            <div class="w-full overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Tautan</th>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Posisi</th>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Status</th>
                            <th scope="col" class="px-gutter-md py-gutter-md text-right font-label text-label-md text-light-on-surface-variant uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($links as $link)
                            <tr class="hover:bg-light-surface-container-low">
                                <td class="px-gutter-md py-gutter-md">
                                    <p class="font-body text-body-md font-semibold text-light-on-surface">{{ $link->label }}</p>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant break-all">{{ $link->url }}</span>
                                </td>
                                <td class="px-gutter-md py-gutter-md font-label text-label-md uppercase">{{ $link->group }}</td>
                                <td class="px-gutter-md py-gutter-md">
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $link->is_active ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                        {{ $link->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-gutter-md py-gutter-md text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <a href="{{ route('admin.site-links.edit', $link) }}" aria-label="Sunting tautan" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.site-links.destroy', $link) }}" onsubmit="return confirm('Hapus tautan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus tautan" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-error hover:bg-light-error-container">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-gutter-md py-gutter-lg text-center font-body text-body-md">Belum ada tautan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $links->links() }}
        </section>

        <section class="lg:col-span-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <div class="border-b border-light-outline-variant pb-gutter-sm flex items-center justify-between">
                <h2 class="font-headline text-headline-sm text-light-primary">{{ $editing ? 'Sunting Tautan' : 'Tambah Tautan' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.site-links.index') }}" class="font-label text-label-md text-light-primary hover:underline">Batal</a>
                @endif
            </div>

            <form method="POST" action="{{ $editing ? route('admin.site-links.update', $editing) : route('admin.site-links.store') }}" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing) @method('PUT') @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md">Label Tautan</span>
                    <input type="text" name="label" value="{{ old('label', $editing?->label) }}" required class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant font-body text-body-md">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md">URL Tujuan</span>
                    <input type="url" name="url" value="{{ old('url', $editing?->url) }}" required placeholder="https://siakad.uniga.ac.id" class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant font-mono text-mono-md">
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-center">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md">Grup</span>
                        <select name="group" class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant font-body text-body-md">
                            <option value="footer" @selected(old('group', $editing?->group ?? 'footer') === 'footer')>Footer</option>
                            <option value="topbar" @selected(old('group', $editing?->group) === 'topbar')>Topbar</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md">Urutan</span>
                        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $editing?->sort_order ?? 0) }}" class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant font-body text-body-md">
                    </label>
                    <label class="inline-flex items-center gap-gutter-xs cursor-pointer pt-4">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing?->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary">
                        <span class="font-body text-body-md">Aktif</span>
                    </label>
                </div>

                <div class="flex justify-end pt-gutter-sm border-t border-light-outline-variant">
                    <button type="submit" class="px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">
                        {{ $editing ? 'Perbarui Tautan' : 'Simpan Tautan' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.admin>
