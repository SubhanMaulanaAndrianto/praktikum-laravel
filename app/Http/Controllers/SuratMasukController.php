<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\IncomingLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $suratMasuk = IncomingLetter::with('category')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nomor_surat', 'like', "%{$q}%")
                        ->orWhere('pengirim', 'like', "%{$q}%")
                        ->orWhere('perihal', 'like', "%{$q}%");
                });
            })
            ->when($request->category_id, fn ($query, $id) => $query->where('category_id', $id))
            ->latest('tanggal')->latest('id')
            ->paginate(5)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();

        return view('surat-masuk.index', compact('suratMasuk', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama')->get();

        return view('surat-masuk.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('surat-masuk', 'public');
        }

        IncomingLetter::create($data);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $surat = IncomingLetter::with('category')->findOrFail($id);

        return view('surat-masuk.show', compact('surat'));
    }

    public function edit(string $id)
    {
        $surat = IncomingLetter::findOrFail($id);
        $categories = Category::orderBy('nama')->get();

        return view('surat-masuk.edit', compact('surat', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $surat = IncomingLetter::findOrFail($id);
        $data = $this->validasi($request);
        unset($data['lampiran']);

        if ($request->hasFile('lampiran')) {
            $pathLama = $surat->lampiran;
            $data['lampiran'] = $request->file('lampiran')->store('surat-masuk', 'public');

            if ($pathLama) {
                Storage::disk('public')->delete($pathLama);
            }
        }

        $surat->update($data);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $surat = IncomingLetter::findOrFail($id);

        if ($surat->lampiran) {
            Storage::disk('public')->delete($surat->lampiran);
        }

        $surat->delete();

        return redirect()->route('surat-masuk.index')->with('success', 'Surat berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    }
}