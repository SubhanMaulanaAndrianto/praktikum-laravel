@extends('layouts.app')

@section('title', 'Detail Surat Masuk')

@section('content')
<div class="mx-auto max-w-5xl rounded-2xl bg-white p-8 shadow">
    <h1 class="mb-6 text-3xl font-bold text-blue-950">Detail Surat Masuk</h1>

    <div class="space-y-2">
        <p><strong>Nomor:</strong> {{ $surat->nomor_surat }}</p>
        <p><strong>Tanggal:</strong> {{ \Illuminate\Support\Carbon::parse($surat->tanggal)->format('d-m-Y') }}</p>
        <p><strong>Pengirim:</strong> {{ $surat->pengirim }}</p>
        <p><strong>Perihal:</strong> {{ $surat->perihal }}</p>
        <p><strong>Kategori:</strong> {{ $surat->category?->nama ?? 'Tanpa kategori' }}</p>
        <p><strong>Keterangan:</strong> {{ $surat->keterangan ?: '-' }}</p>
    </div>

    <div class="mt-6">
        <p class="mb-2 font-bold">Lampiran:</p>

        @if ($surat->lampiran)
            @if (in_array(strtolower(pathinfo($surat->lampiran, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']))
                <img src="{{ asset('storage/' . $surat->lampiran) }}" alt="Lampiran surat"
                     class="mb-3 max-w-md rounded-xl border">
            @endif

            <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank"
               class="text-blue-700 underline">Lihat lampiran</a>
        @else
            <p>Tidak ada lampiran.</p>
        @endif
    </div>

    <a href="{{ route('surat-masuk.index') }}" class="mt-8 inline-block text-blue-700 underline">
        Kembali ke daftar
    </a>
</div>
@endsection