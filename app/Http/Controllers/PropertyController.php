<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\House;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = Property::where('user_id', Auth::id())
            ->with(['houses.tenant.user']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('location', 'like', "%$search%");
            });
        }

        $properties = $query->get();
        $caretakers = User::where('role', 'caretaker')->get();

        return view('properties.index', compact('properties', 'caretakers', 'search'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'pochi_number' => 'required',
            'num_houses' => 'required|integer|min:1|max:100',
            'rent_amount' => 'required|numeric',
        ]);

        $property = Property::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'location' => $request->location,
            'pochi_number' => $request->pochi_number,
        ]);

        session([
            'new_property_id' => $property->id,
            'num_houses' => $request->num_houses,
            'rent_amount' => $request->rent_amount,
        ]);

        return redirect()->route('properties.nameHouses');
    }

    public function nameHouses()
    {
        $propertyId = session('new_property_id');
        $numHouses = session('num_houses');
        $rentAmount = session('rent_amount');

        if (!$propertyId) {
            return redirect()->route('properties.index');
        }

        $property = Property::findOrFail($propertyId);
        return view('properties.name-houses', compact('property', 'numHouses', 'rentAmount'));
    }

    public function storeHouses(Request $request)
    {
        $propertyId = session('new_property_id');
        $property = Property::findOrFail($propertyId);

        $houseNumbers = $request->house_numbers;
        $rentAmounts = $request->rent_amounts;

        foreach ($houseNumbers as $index => $houseNumber) {
            if (!empty($houseNumber)) {
                House::create([
                    'property_id' => $property->id,
                    'house_number' => $houseNumber,
                    'rent_amount' => $rentAmounts[$index] ?? session('rent_amount'),
                    'status' => 'vacant',
                ]);
            }
        }

        session()->forget(['new_property_id', 'num_houses', 'rent_amount']);
        return redirect()->route('properties.index')->with('success', 'Property and houses created successfully!');
    }

    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'pochi_number' => 'required',
        ]);

        $property->update($request->all());
        return redirect()->route('properties.index')->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Property deleted successfully!');
    }
}