<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return match (auth()->user()?->role) {
            'pelanggan' => redirect()->route('lembar.buyer.home'),
            'mitra' => redirect()->route('lembar.partner.dashboard'),
            'kurir' => redirect()->route('lembar.courier.dashboard'),
            'admin' => view('admin.dashboard'),
            default => abort(403),
        };
    }
}
