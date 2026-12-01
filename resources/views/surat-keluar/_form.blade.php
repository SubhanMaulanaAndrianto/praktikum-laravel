@php
    $surat = $surat ?? null;
    $method = $method ?? 'POST';
    $input = 'mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 focus:border-indigo-600 focus:outline-none';
    $tanggal = $surat?->tanggal ? \Illuminate\Support\Carbon::parse($surat->tanggal)->format('Y-m-d') : '';
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
      class="mx-auto max-w-3xl space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @foreach (['nomor_surat' => 'Nomor Surat', 'tanggal' => 'Tanggal', 'tujuan' => 'Tujuan', 'perihal' => 'Perihal'] as $nama => $label)
        <label class="block">
            {{ $label }}
            <input type="{{ $nama === 'tanggal' ? 'date' : 'text' }}" name="{{ $nama }}"
                   value="{{ old($nama, $nama === 'tanggal' ? $tanggal : $surat?->$nama) }}"
                   class="{{ $input }}" required>
            @error($nama) <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </label>
    @endforeach

    <label class="block">
        Keterangan (opsional)
        <textarea name="keterangan" rows="3" class="{{ $input }}">{{ old('keterangan', $surat?->keterangan) }}</textarea>
        @error('keterangan') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        Kategori
        <select name="category_id" class="{{ $input }}">
            <option value="">-- Tanpa kategori --</option>
            @foreach (\App\Models\Category::orderBy('nama')->get() as $kategori)
                <option value="{{ $kategori->id }}" @selected(old('category_id', $surat?->category_id) == $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        @error('category_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        Lampiran (PDF/JPG/PNG, maks. 2 MB)
        <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-sm">
        @error('lampiran') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    @if ($surat?->lampiran)
        <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank" class="block text-sm text-indigo-700 underline">
            Lihat lampiran saat ini
        </a>
    @endif

    <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
        <a href="{{ route('surat-keluar.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5">Batal</a>
        <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2.5 font-semibold text-white">Simpan</button>
    </div>
</form>