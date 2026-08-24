<?php

namespace App\Http\Controllers;

use App\Models\PelatihanOnline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; 

class PelatihanOnlineController extends Controller
{
    public function publicIndex(Request $request)
    {
        $query = PelatihanOnline::latest();

        if ($request->has('search') && $request->search != '') {
            $query->where('tema', 'like', '%' . $request->search . '%')
                  ->orWhere('mentor', 'like', '%' . $request->search . '%');
        }

        $pelatihans = $query->get();
        return view('public.pelatihan', compact('pelatihans'));
    }

    public function showPublic($id)
    {
        $pelatihan = PelatihanOnline::findOrFail($id);
        return view('public.show', compact('pelatihan'));
    }

    public function index()
    {
        $pelatihans = PelatihanOnline::latest()->get();
        return view('admin.pelatihan.index', compact('pelatihans'));
    }

    public function create()
    {
        return view('admin.pelatihan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'tema' => 'required|string|max:255',
            'mentor' => 'required|string|max:255',
            'platform' => 'required|string|max:255',
            'waktu' => 'required|date',
        ]);

        $imagePath = $request->file('gambar')->store('pelatihan_images', 'public');

        PelatihanOnline::create([
            'gambar' => $imagePath,
            'tema' => $request->tema,
            'mentor' => $request->mentor,
            'platform' => $request->platform,
            'waktu' => $request->waktu,
        ]);

        return redirect()->route('pelatihan.index')->with('success', 'Data Pelatihan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pelatihan = PelatihanOnline::findOrFail($id);
        return view('admin.pelatihan.edit', compact('pelatihan'));
    }

    public function update(Request $request, $id)
    {
        $pelatihan = PelatihanOnline::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tema' => 'required|string|max:255',
            'mentor' => 'required|string|max:255',
            'platform' => 'required|string|max:255',
            'waktu' => 'required|date',
        ]);

        $data = [
            'tema' => $request->tema,
            'mentor' => $request->mentor,
            'platform' => $request->platform,
            'waktu' => $request->waktu,
        ];

        if ($request->hasFile('gambar')) {
            if ($pelatihan->gambar) {
                Storage::disk('public')->delete($pelatihan->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('pelatihan_images', 'public');
        }

        $pelatihan->update($data);

        return redirect()->route('pelatihan.index')->with('success', 'Data Pelatihan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelatihan = PelatihanOnline::findOrFail($id);
        
        if ($pelatihan->gambar) {
            Storage::disk('public')->delete($pelatihan->gambar);
        }
        
        $pelatihan->delete();

        return redirect()->route('pelatihan.index')->with('success', 'Data Pelatihan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $pelatihans = PelatihanOnline::all();
        $pdf = Pdf::loadView('admin.pelatihan.pdf', compact('pelatihans'));
        return $pdf->download('Laporan-Data-Pelatihan-Online.pdf');
    }
}