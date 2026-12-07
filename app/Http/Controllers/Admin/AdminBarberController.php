<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminBarberController extends Controller
{
    public function index()
    {
        $barbers = Barber::latest()->get();
        return view('Admin.barbers.index', compact('barbers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = ['name' => $request->name];

        if (Schema::hasColumn('barbers', 'specialty')) {
            $data['specialty'] = $request->specialty;
        }
        if (Schema::hasColumn('barbers', 'bio')) {
            $data['bio'] = $request->bio;
        }
        if ($request->hasFile('photo') && Schema::hasColumn('barbers', 'photo')) {
            $data['photo'] = $request->file('photo')->store('barbers', 'public');
        }

        Barber::create($data);

        return back()->with('success', "Barber {$request->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Barber $barber)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = ['name' => $request->name];

        if (Schema::hasColumn('barbers', 'specialty')) {
            $data['specialty'] = $request->specialty;
        }
        if (Schema::hasColumn('barbers', 'bio')) {
            $data['bio'] = $request->bio;
        }
        if ($request->hasFile('photo') && Schema::hasColumn('barbers', 'photo')) {
            if ($barber->photo) {
                Storage::disk('public')->delete($barber->photo);
            }
            $data['photo'] = $request->file('photo')->store('barbers', 'public');
        }

        $barber->update($data);

        return back()->with('success', "Data barber {$barber->name} berhasil diperbarui.");
    }

    public function destroy(Barber $barber)
    {
        if (!empty($barber->photo)) {
            Storage::disk('public')->delete($barber->photo);
        }
        $barber->delete();

        return back()->with('success', 'Data barber berhasil dihapus.');
    }
}