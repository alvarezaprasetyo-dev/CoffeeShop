<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MejaController extends Controller
{
    // ==========================================
    // MENAMPILKAN DAFTAR MEJA
    // ==========================================

    public function index()
    {
        $mejas = Meja::orderBy(
            'nomor_meja',
            'asc'
        )->get();

        return view('meja.index', compact('mejas'));
    }


    // ==========================================
    // HALAMAN TAMBAH MEJA
    // ==========================================

    public function create()
    {
        return view('meja.create');
    }


    // ==========================================
    // MENYIMPAN MEJA BARU
    // ==========================================

    public function store(Request $request)
    {
        // Validasi nomor meja

        $request->validate([
            'nomor_meja' =>
                'required|unique:mejas,nomor_meja',
        ], [
            'nomor_meja.required' =>
                'Nomor meja wajib diisi.',

            'nomor_meja.unique' =>
                'Nomor meja sudah digunakan.',
        ]);


        // Membuat kode QR unik secara otomatis

        do {

            $kodeQr = 'MEJA-' .
                strtoupper(Str::random(10));

        } while (
            Meja::where('kode_qr', $kodeQr)->exists()
        );


        // Menyimpan meja baru
        // Status otomatis tersedia

        Meja::create([
            'nomor_meja' => $request->nomor_meja,
            'kode_qr' => $kodeQr,
            'status' => 'tersedia',
        ]);


        return redirect()
            ->route('admin.meja.index')
            ->with(
                'success',
                'Meja berhasil ditambahkan.'
            );
    }


    // ==========================================
    // HALAMAN EDIT MEJA
    // ==========================================

    public function edit(Meja $meja)
    {
        return view('meja.edit', compact('meja'));
    }


    // ==========================================
    // MEMPERBARUI DATA MEJA
    // ==========================================

    public function update(Request $request, Meja $meja)
    {
        $request->validate([
            'nomor_meja' =>
                'required|unique:mejas,nomor_meja,' .
                $meja->id,

            'status' =>
                'sometimes|required|in:tersedia,terisi',

        ], [
            'nomor_meja.required' =>
                'Nomor meja wajib diisi.',

            'nomor_meja.unique' =>
                'Nomor meja sudah digunakan.',

            'status.required' =>
                'Status meja wajib diisi.',

            'status.in' =>
                'Status meja tidak valid.',
        ]);


        // Update data meja
        // Jika status tidak dikirim,
        // gunakan status sebelumnya

        $meja->update([
            'nomor_meja' => $request->nomor_meja,

            'status' => $request->input(
                'status',
                $meja->status
            ),
        ]);


        return redirect()
            ->route('admin.meja.index')
            ->with(
                'success',
                'Data meja berhasil diperbarui.'
            );
    }


    // ==========================================
    // MENGHAPUS DATA MEJA
    // ==========================================

    public function destroy(Meja $meja)
    {
        // Memeriksa riwayat pesanan meja

        $memilikiPesanan = Pesanan::where(
            'meja_id',
            $meja->id
        )->exists();


        // Meja yang memiliki riwayat pesanan
        // tidak boleh dihapus

        if ($memilikiPesanan) {

            return redirect()
                ->route('admin.meja.index')
                ->with(
                    'error',
                    'Meja tidak dapat dihapus karena ' .
                    'memiliki riwayat pesanan.'
                );
        }


        // Hapus meja apabila belum memiliki pesanan

        $meja->delete();


        return redirect()
            ->route('admin.meja.index')
            ->with(
                'success',
                'Meja berhasil dihapus.'
            );
    }


    // ==========================================
    // CETAK QR CODE MEJA
    // ==========================================

    public function cetakQr(Meja $meja)
    {
        $urlPelanggan = request()->getSchemeAndHttpHost()
            . '/meja/'
            . rawurlencode($meja->kode_qr);

        return view('meja.cetak-qr', compact(
            'meja',
            'urlPelanggan'
        ));
    }
}   