<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::withCount('purchases')->latest()->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'duration'    => 'required|string',
            'price'       => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
        ]);

        Package::create([
            'name'        => $request->name,
            'duration'    => $request->duration,
            'price'       => $request->price,
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'duration'    => 'required|string',
            'price'       => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
        ]);

        $package->update([
            'name'        => $request->name,
            'duration'    => $request->duration,
            'price'       => $request->price,
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        if ($package->purchases()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete a package that has purchases. Deactivate it instead.']);
        }

        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted.');
    }

    public function toggleActive(Package $package)
    {
        $package->update(['is_active' => !$package->is_active]);

        $status = $package->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Package {$status} successfully.");
    }
}
