<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Produk;
use App\Models\Transaksi;

class Beranda extends Component
{
    public function render()
    {
        $total_user = User::count();
        $total_produk = Produk::count();
        $total_transaksi = Transaksi::where('status', 'selesai')->count();
        $total_stok = Produk::sum('stok');

        return view('livewire.beranda', [
            'total_user' => $total_user,
            'total_produk' => $total_produk,
            'total_transaksi' => $total_transaksi,
            'total_stok' => $total_stok
        ]);
    }
}
