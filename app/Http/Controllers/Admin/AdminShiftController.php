<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminShiftController extends Controller
{
    public function index()
    {
        return view('Admin.shifts.index');
    }

    public function store(Request $request)
    {
        // Logika simpan jadwal shift akan diisi saat integrasi database
        return back()->with('success', 'Jadwal shift berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        return back()->with('success', 'Jadwal shift berhasil diperbarui.');
    }

    public function destroy($id)
    {
        return back()->with('success', 'Jadwal shift berhasil dihapus.');
    }
}