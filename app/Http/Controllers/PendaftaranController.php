<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function daftar()
    {
        $pendaftaran = Pendaftaran::orderByDesc('id')->get();

        return view('pendaftaran.index', compact('pendaftaran'));
    }

    public function tambah()
    {
        return view('pendaftaran.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peserta' => 'required|string|max:100',
            'instansi_kampus' => 'required|string|max:100',
            'nomor_kontak' => 'required|string|max:20',
            'email_aktif' => 'required|email|max:100',
        ]);

        Pendaftaran::create([
            'nama_peserta' => $request->nama_peserta,
            'instansi_kampus' => $request->instansi_kampus,
            'nomor_kontak' => $request->nomor_kontak,
            'email_aktif' => $request->email_aktif,
        ]);

        return redirect()
            ->route('pendaftaran.daftar')
            ->with('success', 'Data peserta berhasil ditambahkan!');
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect()
                ->route('pendaftaran.daftar')
                ->with('error', 'Akses ditolak! Hanya admin yang dapat mengedit data.');
        }

        return view('pendaftaran.edit', compact('pendaftaran'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect()
                ->route('pendaftaran.daftar')
                ->with('error', 'Akses ditolak! Hanya admin yang dapat mengubah data.');
        }

        $request->validate([
            'nama_peserta' => 'required|string|max:255',
            'instansi_kampus' => 'required|string|max:255',
            'nomor_kontak' => 'required|string|max:20',
            'email_aktif' => 'required|email|max:255',
        ]);

        $pendaftaran->update([
            'nama_peserta' => $request->nama_peserta,
            'instansi_kampus' => $request->instansi_kampus,
            'nomor_kontak' => $request->nomor_kontak,
            'email_aktif' => $request->email_aktif,
        ]);

        return redirect()
            ->route('pendaftaran.daftar')
            ->with('success', 'Data peserta berhasil diperbarui!');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect()
                ->route('pendaftaran.daftar')
                ->with('error', 'Akses ditolak! Hanya admin yang dapat menghapus data.');
        }

        $pendaftaran->delete();

        return redirect()
            ->route('pendaftaran.daftar')
            ->with('success', 'Data peserta berhasil dihapus!');
    }
}
