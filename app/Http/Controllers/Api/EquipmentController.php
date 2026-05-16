<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Equipment;

class EquipmentController extends Controller
{
    public function index()
    {
        return Equipment::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:equipment'
        ]);

        return Equipment::create([
            'name' => $request->name,
            'code' => $request->code,
            'status' => 'available'
        ]);
    }

    public function update(Request $request, $id)
    {
        $equipment = Equipment::findOrFail($id);
        $equipment->update($request->all());

        return $equipment;
    }

    public function destroy($id)
    {
        Equipment::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }

    // 🔵 BORROW
    public function borrow($id)
    {
        $equipment = Equipment::findOrFail($id);

        if ($equipment->is_borrowed) {
            return response()->json(['message' => 'Already borrowed'], 400);
        }

        $equipment->update([
            'is_borrowed' => true,
            'borrowed_at' => now()
        ]);

        return response()->json(['message' => 'Borrow success']);
    }

    // 📊 DASHBOARD
    public function dashboard()
    {
        $total = Equipment::count();
        $borrowed = Equipment::where('is_borrowed', true)->count();
        $available = Equipment::where('is_borrowed', false)->count();

        return response()->json([
            'total_equipment' => $total,
            'borrowed' => $borrowed,
            'available' => $available
        ]);
    }
}
