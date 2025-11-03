<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use Illuminate\Http\Request;

class SlotController extends Controller
{
    public function index()
    {
        $slots = Slot::paginate(10);
        return view('slots.index', compact('slots'));
    }

    public function create()
    {
        return view('slots.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'slot_number' => 'required|unique:slots,slot_number',
        ]);

        Slot::create([
            'slot_number' => $request->slot_number,
            'is_occupied' => false,
        ]);

        return redirect()->route('slots.index')->with('success', 'Slot added successfully.');
    }

    public function edit(Slot $slot)
    {
        return view('slots.edit', compact('slot'));
    }

    public function update(Request $request, Slot $slot)
    {
        $request->validate([
            'slot_number' => 'required|unique:slots,slot_number,' . $slot->id,
        ]);

        $slot->update([
            'slot_number' => $request->slot_number,
        ]);

        return redirect()->route('slots.index')->with('success', 'Slot updated successfully.');
    }

    public function destroy(Slot $slot)
    {
        $slot->delete();
        return redirect()->route('slots.index')->with('success', 'Slot deleted successfully.');
    }
}
