<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminFinanceController extends Controller
{
    public function index()
    {
        return view('Admin.finances.index');
    }

    public function update(Request $request, $id)
    {
        // Logika proses refund & upload bukti transfer
        return back()->with('success', 'Pengembalian dana berhasil diproses.');
    }
}