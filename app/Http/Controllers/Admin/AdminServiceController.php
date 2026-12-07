<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('Admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|integer|min:10',
            'description' => 'nullable|string',
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
        ];

        if (Schema::hasColumn('services', 'duration')) {
            $data['duration'] = $request->duration ?? 45;
        }
        if (Schema::hasColumn('services', 'description')) {
            $data['description'] = $request->description;
        }

        Service::create($data);

        return back()->with('success', "Layanan {$request->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|integer|min:10',
            'description' => 'nullable|string',
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
        ];

        if (Schema::hasColumn('services', 'duration')) {
            $data['duration'] = $request->duration ?? 45;
        }
        if (Schema::hasColumn('services', 'description')) {
            $data['description'] = $request->description;
        }

        $service->update($data);

        return back()->with('success', "Layanan {$service->name} berhasil diperbarui.");
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}