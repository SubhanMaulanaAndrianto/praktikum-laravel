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

    <label class="block">
        Nomor Surat
        <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $surat?->nomor_surat) }}" class="{{ $input }}" required>
        @error('nomor_surat') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        Tanggal
        <input type="date" name="tanggal" value="{{ old('tanggal', $tanggal) }}" class="{{ $input }}" required>
        @error('tanggal') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        Pengirim
        <input type="text" name="pengirim" value="{{ old('pengirim', $surat?->pengirim) }}" class="{{ $input }}" required>
        @error('pengirim') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        Perihal
        <input type="text" name="perihal" value="{{ old('perihal', $surat?->perihal) }}" class="{{ $input }}" required>
        @error('perihal') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        Keterangan (opsional)
        <textarea name="keterangan" rows="3" class="{{ $input }}">{{ old('keterangan', $surat?->keterangan) }}</textarea>
        @error('keterangan') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        Kategori
        <select name="category_id" class="{{ $input }}">
            <option value="">-- Tanpa kategori --</option>
            @foreach ($categories as $kategori)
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
        <p class="text-sm text-slate-600">
            <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank" class="text-indigo-700 underline">Lihat lampiran saat ini</a>.
            Kosongkan jika tidak ingin menggantinya.
        </p>
    @endif

    <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
        <a href="{{ route('surat-masuk.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5">Batal</a>
        <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2.5 font-semibold text-white">Simpan</button>
    </div>
</form>