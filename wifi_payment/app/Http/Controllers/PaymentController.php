<?php

namespace App\Http\Controllers;

use App\Models\Biil;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tagihans = Biil::with('user')->get();
        $pembayarans = Payment::with('user')->get();
        $users = User::all();
        return view('pages.pembayaran.index', compact('tagihans', 'pembayarans', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'method' => 'required|in:manual,transfer,qris',
            'keterangan' => 'nullable|string',
        ]);

        try {
            Payment::create([
                'user_id' => $request->user_id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'method' => $request->method,
                'keterangan' => $request->keterangan,
            ]);
            Alert::success('Success', "Berhasil Di Tambahkan");
            return redirect()->back();
        } catch (Exception $e) {
            Alert::error('Error', "Gagal  Di Tambahkan");
            Log::error('Gagal menyimpan pembayaran', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan pembayaran.');
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:success,failed'
        ]);

        DB::beginTransaction();
        try {
            $payment = Payment::findOrFail($id);
            $payment->status = $request->status;
            $payment->save();

            $newStatus = $request->status == 'success' ? 'lunas' : 'failed';

            $tagihans = Biil::where('user_id', $payment->user_id)->get();
            foreach ($tagihans as $tagihan) {
                $tagihan->status = $newStatus;
                $tagihan->save();
            }

            DB::commit();
            Alert::success("Success", 'Berhasil dikonfirmasi');
            return redirect()->route('history-pembayaran.index')->with('success', 'Status pembayaran berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors('Terjadi kesalahan: ' . $e->getMessage());
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $history_pembayaran)
    {
        $request->validate([
            'user_id' => 'required',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'method' => 'required|in:manual,transfer,qris',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $history_pembayaran->update([
                'user_id' => $request->user_id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'method' => $request->method,
                'keterangan' => $request->keterangan,
            ]);
            Alert::success('Success', "Berhasil Di Perbarui");
            return redirect()->route('history-pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui.');
        } catch (Exception $e) {
            Alert::error('Error', "Gagal Di Perbarui");
            Log::error('Gagal memperbarui pembayaran', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui pembayaran.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $history_pembayaran)
    {
        try {
            $history_pembayaran->delete();
            Alert::success('Success', "Berhasil Di Hapus");
            return redirect()->route('history-pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus.');
        } catch (Exception $e) {
            Alert::error('Error', "Gagal Di Hapus");
            Log::error('Gagal menghapus pembayaran', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus pembayaran.');
        }
    }
}
