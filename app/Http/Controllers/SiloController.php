<?php

namespace App\Http\Controllers;

use App\Models\Silo;
use Illuminate\Http\Request;

class SiloController extends Controller
{
    public function index()
    {
        // withSum adds a current_stock column using one query, so no N+1
        $silos = Silo::withSum('deliveries as current_stock', 'tonnes')
            ->orderBy('name')
            ->get();

        return view('silos.index', compact('silos'));
    }

    public function create()
    {
        return view('silos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:silos,name',
            'capacity' => 'required|integer|min:1',
        ]);

        Silo::create($validated);

        return redirect()->route('silos.index')
            ->with('success', 'Silo created.');
    }

    public function show(Silo $silo)
    {
        $deliveries = $silo->deliveries()->latest('delivered_on')->get();
        $currentStock = (float) $deliveries->sum('tonnes');
        $freeSpace = $silo->capacity - $currentStock;

        return view('silos.show', compact('silo', 'deliveries', 'currentStock', 'freeSpace'));
    }

    public function destroy(Silo $silo)
    {
        $silo->delete(); // the cascade in the migration removes its deliveries

        return redirect()->route('silos.index')
            ->with('success', 'Silo deleted.');
    }
}
