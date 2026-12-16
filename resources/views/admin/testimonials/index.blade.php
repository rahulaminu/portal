<x-layouts.admin title="Kelola Testimoni">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
            <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex items-center gap-gutter-sm">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pemberi testimoni..."
                       class="w-full sm:w-64 px-gutter-md py-gutter-sm min-h-[40px] rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md">
                <button type="submit" class="px-gutter-md py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary font-label text-label-lg">Cari</button>
            </form>

            <div class="w-full overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Nama</th>
                            <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Status</th>
                            <th scope="col" class="px-gutter-md py-gutter-md text-right font-label text-label-md text-light-on-surface-variant uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($testimonials as $item)
                            <tr class="hover:bg-light-surface-container-low">
                                <td class="px-gutter-md py-gutter-md">
                                    <p class="font-body text-body-md font-semibold text-light-on-surface">{{ $item->name }}</p>
                                    <span class="font-label text-label-md text-light-on-surface-variant">{{ $item->role_label }}</span>
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $item->is_active ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-gutter-md py-gutter-md text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <a href="{{ route('admin.testimonials.edit', $item) }}" aria-label="Sunting testimoni" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus testimoni" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-error hover:bg-light-error-container">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-gutter-md py-gutter-lg text-center font-body text-body-md">Belum ada testimoni.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $testimonials->links() }}
        </section>

        <section class="lg:col-span-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <div class="border-b border-light-outline-variant pb-gutter-sm flex items-center justify-between">
                <h2 class="font-headline text-headline-sm text-light-primary">{{ $editing ? 'Sunting Testimoni' : 'Tambah Testimoni' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.testimonials.index') }}" class="font-label text-label-md text-light-primary hover:underline">Batal</a>
                @endif
            </div>

            <form method="POST" action="{{ $editing ? route('admin.testimonials.update', $editing) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing) @method('PUT') @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md">Nama Lengkap</span>
                    <input type="text" name="name" value="{{ old('name', $editing?->name) }}" required class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant font-body text-body-md">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md">Status / Angkatan</span>
                    <input type="text" name="role_label" value="{{ old('role_label', $editing?->role_label) }}" required placeholder="Alumni 2024 — Manajemen" class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant font-body text-body-md">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md">Kutipan Testimoni</span>
                    <textarea name="quote" rows="4" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant font-body text-body-md">{{ old('quote', $editing?->quote) }}</textarea>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-center">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md">Urutan</span>
                        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $editing?->sort_order ?? 0) }}" class="w-full px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant font-body text-body-md">
                    </label>
                    <label class="inline-flex items-center gap-gutter-xs cursor-pointer pt-4">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing?->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary">
                        <span class="font-body text-body-md">Aktif</span>
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md">Foto (Opsional, maks. 2 MB)</span>
                    <input type="file" name="photo" accept="image/*" class="font-body text-body-md">
                </label>

                <div class="flex justify-end pt-gutter-sm border-t border-light-outline-variant">
                    <button type="submit" class="px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">
                        {{ $editing ? 'Perbarui Testimoni' : 'Simpan Testimoni' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.admin>
