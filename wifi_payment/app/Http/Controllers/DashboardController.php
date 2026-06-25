<?php

namespace App\Http\Controllers;

use App\Models\Biil;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $users = User::all();
        $tagihan = Biil::all();
        $pembayaran = Payment::all();
           $tagihanUser = Biil::where('user_id', Auth::user()->id)->sum('amount');
           $historyPaymentUser = Payment::where('user_id',Auth::user()->id)->get();
        return view('pages.dashboard',compact('users','tagihan','pembayaran','tagihanUser','historyPaymentUser'));
    }
}
