<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function pinjam(Request $request, $id)
{
    $buku = \App\Models\Buku::findOrFail($id);


    // Cek stok dulu
    if ($buku->stok <= 0) {
        return redirect()->back()->with('error', 'Stok buku habis!');
    }

 
    Peminjaman::create([
        'user_id'=>auth()->id(),
        'buku_id' => $id,
        'tanggal_pinjam'=> now(),
        'status'=> 'pending',
    ]);


    return redirect()->back()->with('pending','tunggu konfirmasi admin ');
}

    public function tolak($id) {
        $pinjamans =Peminjaman::findorfail($id);
        $pinjamans ->update([
            'status' => 'ditolak',
        ]);

        return redirect()->back()->with('gagal','admin menolak pinjaman');
    }

    public function setujui($id){
        $pinjamans=Peminjaman::Findorfail($id);
        $pinjamans->buku->decrement('stok');
        $pinjamans->update([
            'status' => 'dipinjam',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),

        ]);
        return redirect()->back()->with('sukses','peminjaman disetujui');
    }



    public function kembali($id){

        $pinjamans = Peminjaman::findorfail($id);

        $pinjamans->update([
            'status'=>'dikembalikan', //statusnya aja si
            'tanggal_kembali'=> now(), //buat nyatat tanggal nya
        ]);

        $pinjamans->buku->increment('stok'); //buat nambahin kembali stocknyaaa
        return redirect()->back()->with('sukses','makasih ya udah dibalikin bukunya ');
    }

    public function index(){
        if(trim(auth()->user()->role) !=='admin'){abort(403);} // harus admin kalo ga diabakal ngeluarin forbidden hehehehe
        $semuapinjaman = Peminjaman::with(['user','buku'])->latest()->get();
        return view('admin.peminjaman',compact('semuapinjaman'));
    }

    public function riwayat()
    {

        $pinjamans = Peminjaman::with('buku')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();


        return view('riwayat', compact('pinjamans'));
    }
}