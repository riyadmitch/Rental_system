<?php
namespace App\Http\Controllers;
use App\Models\House;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class HouseController extends Controller
{
    public function index()
    {
        $houses = House::whereHas('property', function($q) {
            $q->where('user_id', Auth::id());
        })->with('property', 'tenant.user')->get();
        return view('houses.index', compact('houses'));
    }

    public function create()
    {
        $properties = Property::where('user_id', Auth::id())->get();
        return view('houses.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required',
            'house_number' => 'required',
            'rent_amount' => 'required|numeric',
            'deposit_amount' => 'required|numeric',
        ]);

        // Make sure property belongs to this owner
        $property = Property::where('id', $request->property_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$property) {
            return back()->withErrors(['property_id' => 'Invalid property selected.']);
        }

        House::create([
            'property_id' => $request->property_id,
            'house_number' => $request->house_number,
            'rent_amount' => $request->rent_amount,
            'deposit_amount' => $request->deposit_amount,
            'status' => 'vacant',
        ]);

        return redirect()->route('houses.index')->with('success', 'House added successfully!');
    }

    public function edit(House $house)
    {
        $properties = Property::where('user_id', Auth::id())->get();
        return view('houses.edit', compact('house', 'properties'));
    }

    public function update(Request $request, House $house)
    {
        $request->validate([
            'property_id' => 'required',
            'house_number' => 'required',
            'rent_amount' => 'required|numeric',
            'deposit_amount' => 'required|numeric',
        ]);

        // Make sure property belongs to this owner
        $property = Property::where('id', $request->property_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$property) {
            return back()->withErrors(['property_id' => 'Invalid property selected.']);
        }

        $house->update([
            'property_id' => $request->property_id,
            'house_number' => $request->house_number,
            'rent_amount' => $request->rent_amount,
            'deposit_amount' => $request->deposit_amount,
        ]);

        return redirect()->route('houses.index')->with('success', 'House updated successfully!');
    }

    public function destroy(House $house)
    {
        // Make sure house belongs to this owner
        $property = Property::where('id', $house->property_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$property) {
            return redirect()->route('houses.index')->withErrors(['error' => 'Unauthorized action.']);
        }

        $house->delete();
        return redirect()->route('houses.index')->with('success', 'House deleted successfully!');
    }
}