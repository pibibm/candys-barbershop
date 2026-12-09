<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('Admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
        ]);

        Service::create($validated);

        return back()->with('success', "Layanan {$request->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
        ]);

        $service->update($validated);

        return back()->with('success', "Layanan {$service->name} berhasil diperbarui.");
    }

    public function destroy(Service $service)
    {
        $name = $service->name;
        $service->delete();

        return back()->with('success', "Layanan {$name} berhasil dihapus.");
    }
}