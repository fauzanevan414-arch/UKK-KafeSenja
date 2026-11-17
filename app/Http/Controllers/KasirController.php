<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function buatPesanan(): View
    {
        $menus = Menu::where('status_menu', 'Aktif')
            ->orderBy('nama')
            ->paginate(4);

        return view('kasir.pesanan-buat', compact('menus'));
    }
}
