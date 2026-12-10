<?php

namespace App\Http\Controllers;

use App\Models\Silo;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function store(Request $request, Silo $silo)
    {
        $validated = $request->validate([
            'farmer_name' => 'required|string|max:100',
            'tonnes' => 'required|numeric|min:0.01',
            'delivered_on' => 'required|date|before_or_equal:today',
        ]);

        // Business rule: refuse the delivery if it doesn't fit
        $currentStock = (float) $silo->deliveries()->sum('tonnes');
        $freeSpace = round($silo->capacity - $currentStock, 2);

        if ($validated['tonnes'] > $freeSpace) {
            return back()
                ->withInput()
                ->withErrors([
                    'tonnes' => 'Not enough space. This silo only has '
                        . number_format($freeSpace, 2) . ' tonnes free.',
                ]);
        }

        $silo->deliveries()->create($validated);

        return redirect()->route('silos.show', $silo)
            ->with('success', 'Delivery recorded.');
    }
}
