<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hewan;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); 

        $jumlahHewan = Hewan::count();
        $jumlahTransaksi = Transaksi::count();
        $jumlahPelanggan = Pelanggan::count();

        $transaksiTerbaru = Transaksi::latest()->take(5)->get();
        $hewanTerbaru = Hewan::latest()->take(5)->get();
        $pelangganTerbaru = Pelanggan::latest()->take(5)->get();

        $data = [
            'jumlahHewan' => $jumlahHewan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'jumlahPelanggan' => $jumlahPelanggan,
            'transaksiTerbaru' => $transaksiTerbaru,
            'hewanTerbaru' => $hewanTerbaru,
            'pelangganTerbaru' => $pelangganTerbaru,
        ];

        if ($user && $user->role === 'admin') {
            return view('admin.dashboard', $data);
        } else {
            return view('user.dashboard', $data);
        }
    }
}