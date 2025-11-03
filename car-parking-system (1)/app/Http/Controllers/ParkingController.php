<?php

namespace App\Http\Controllers;

use App\Models\{Slot, Vehicle, ParkingRecord};
use Carbon\Carbon;
use Illuminate\Http\Request;

class ParkingController extends Controller
{
    /**
     * Dashboard showing parking stats, active records, and reports.
     */
    public function index()
    {
        $slots = Slot::paginate(10);

        $occupied = Slot::where('is_occupied', true)->count();
        $available = Slot::where('is_occupied', false)->count();
        $totalSlots = Slot::count();

        $activeRecords = ParkingRecord::with(['vehicle', 'slot'])
            ->whereNull('exit_time')
            ->paginate(10, ['*'], 'records_page');

        $todayVehicles = ParkingRecord::whereDate('entry_time', today())->count();

        // Vehicles per day chart for last 7 days
        $vehiclesPerDay = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $vehiclesPerDay['labels'][] = $date->format('d M');
            $vehiclesPerDay['data'][] = ParkingRecord::whereDate('entry_time', $date)->count();
        }

        // Revenue per day chart for last 7 days
        $revenueMonth = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $revenueMonth['labels'][] = $date->format('d M');
            $revenueMonth['data'][] = ParkingRecord::whereDate('exit_time', $date)->sum('fee');
        }

        return view('dashboard', compact(
            'slots',
            'occupied',
            'available',
            'totalSlots',
            'activeRecords',
            'todayVehicles',
            'vehiclesPerDay',
            'revenueMonth'
        ));
    }

    /**
     * Show vehicle check-in form
     */
    public function checkinForm()
    {
        $availableSlots = Slot::where('is_occupied', false)->get();
        return view('checkin', compact('availableSlots'));
    }

    /**
     * Handle vehicle check-in
     */
    public function checkin(Request $request)
    {
        $request->validate([
            'plate_number' => 'required|string|max:20',
            'owner_name' => 'required|string|max:100',
            'slot_id' => 'required|exists:slots,id',
        ]);

        $vehicle = Vehicle::firstOrCreate(
            ['plate_number' => $request->plate_number],
            ['owner_name' => $request->owner_name]
        );

        ParkingRecord::create([
            'vehicle_id' => $vehicle->id,
            'slot_id' => $request->slot_id,
            'entry_time' => now(),
        ]);

        Slot::where('id', $request->slot_id)->update(['is_occupied' => true]);

        return redirect()->route('dashboard')->with('success', '✅ Vehicle checked in successfully!');
    }

    /**
     * Show checkout form
     */
    public function checkoutForm()
    {
        $activeRecords = ParkingRecord::with(['vehicle', 'slot'])
            ->whereNull('exit_time')
            ->get();

        return view('checkout', compact('activeRecords'));
    }

    /**
     * Handle vehicle checkout
     */
    public function checkout($id)
    {
        $record = ParkingRecord::findOrFail($id);

        if ($record->exit_time) {
            return redirect()->route('dashboard')->with('error', '⚠️ Vehicle already checked out.');
        }

        $record->exit_time = now();

        // Fee calculation: Rs. 50 per hour, minimum 1 hour
        $hours = max(Carbon::parse($record->entry_time)->diffInHours($record->exit_time), 1);
        $record->fee = $hours * 50;

        $record->save();

        Slot::where('id', $record->slot_id)->update(['is_occupied' => false]);

        return redirect()->route('dashboard')
            ->with('success', "🚗 Vehicle checked out! Fee: Rs. {$record->fee}");
    }

    /**
     * Parking report (history)
     */
    public function report()
    {
        $records = ParkingRecord::whereNotNull('exit_time')
            ->with(['vehicle', 'slot'])
            ->latest()
            ->get();

        $totalRevenue = $records->sum('fee');

        return view('report', compact('records', 'totalRevenue'));
    }

    /**
     * List all vehicles
     */
    public function vehicles()
    {
        $vehicles = Vehicle::paginate(10);
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show create vehicle form
     */
    public function create()
    {
        return view('vehicles.create');
    }

    /**
     * Store new vehicle
     */
    public function store(Request $request)
    {
        $request->validate([
            'plate_number' => 'required|string|max:20|unique:vehicles,plate_number',
            'owner_name' => 'required|string|max:100',
        ]);

        Vehicle::create($request->only(['plate_number', 'owner_name']));

        return redirect()->route('vehicles.index')->with('success', '✅ Vehicle added successfully!');
    }

    /**
     * Edit vehicle
     */
    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Update vehicle
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'plate_number' => 'required|string|max:20|unique:vehicles,plate_number,' . $vehicle->id,
            'owner_name' => 'required|string|max:100',
        ]);

        $vehicle->update($request->only(['plate_number', 'owner_name']));

        return redirect()->route('vehicles.index')->with('success', '✅ Vehicle updated successfully!');
    }

    /**
     * Delete vehicle
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', '🗑️ Vehicle deleted successfully!');
    }
}
