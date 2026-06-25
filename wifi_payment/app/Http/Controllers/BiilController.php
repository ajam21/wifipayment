<?php

namespace App\Http\Controllers;

use App\Models\Biil;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class BiilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $biils = Biil::with('user')->get();
        $users = User::all();
        return view('pages.tagihan.index', compact('biils', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('pages.tagihan.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => ['required'],
            'month' => ['required'],
            'amount' => ['required'],
            'year' => 'required',
        ]);

        try {
            Biil::create([
                'user_id' => $request->user_id,
                'month' => $request->month,
                'year' => $request->year,
                'amount' => $request->amount,
                'status' => 'belum bayar'
            ]);
            Alert::success('Success',"Berhasil Ditambahkan");
            return redirect()->back()->with('success', 'Tagihan berhasil ditambahkan.');
        } catch (Exception $e) {
            Alert::error('Error',"Gagal Di Tambahkan");
            Log::error('Error saat membuat tagihan', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menambahkan tagihan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Biil $biil)
    {
        return view('pages.tagihan.show', compact('biil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Biil $biil)
    {
        $users = User::all();
        return view('pages.tagihan.edit', compact('biil', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Biil $biil,$id)
    {
        $biil = Biil::find($id);
        $request->validate([
            'user_id' => ['required'],
            'month' => ['required'],
            'amount' => ['required'],
            'year' => 'required',
            'status' => 'required|in:belum bayar,sudah bayar',
        ]);

        try {
            $biil->update([
                'user_id' => $request->user_id,
                'month' => $request->month,
                'year' => $request->year,
                'amount' => $request->amount,
                'status' => $request->status
            ]);
            Alert::success('Success',"Berhasil Di Perbarui");
            return redirect()->back()->with('success', 'Tagihan berhasil diperbarui.');
        } catch (Exception $e) {
            Alert::error('Gagal',"Gagal Di Perbarui");
            Log::error('Error saat memperbarui tagihan', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal memperbarui tagihan.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Biil $biil,$id)
    {   
        $biil = Biil::find($id);
        try {
            $biil->delete();
            Alert::success('Success',"Berhasil Di Hapus");
            return redirect()->back()->with('success', 'Tagihan berhasil dihapus.');
        } catch (Exception $e) {
            Alert::error('Gagal',"gagal Di Hapus");
            Log::error('Error saat menghapus tagihan', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menghapus tagihan.');
        }
    }
}
