<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\LocationType;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $locations = Location::with('locationType')
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        $locationTypes = LocationType::orderBy('name')->get();

        return view('locations', compact('locations', 'locationTypes'));
    }

    public function store(Request $request)
    {
        $data = $this->validateLocation($request);
        Location::create($data);

        return redirect('/location');
    }

    public function update(Request $request, Location $location)
    {
        $data = $this->validateLocation($request);
        $location->update($data);

        return redirect('/location');
    }

    public function destroy(Location $location)
    {
        $location->delete();

        return redirect('/location');
    }

    private function validateLocation(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'location_type_id' => 'required|exists:location_types,id',
            'address' => 'required|string|max:255',
            'google_maps_link' => 'nullable|url|max:255',
        ]);
    }
}
