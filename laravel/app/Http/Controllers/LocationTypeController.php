<?php

namespace App\Http\Controllers;

use App\Models\LocationType;
use Illuminate\Http\Request;

class LocationTypeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:location_types,name',
        ]);

        LocationType::create($data);

        return redirect('/location');
    }

    public function update(Request $request, LocationType $locationType)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:location_types,name,' . $locationType->id,
        ]);

        $locationType->update($data);

        return redirect('/location');
    }

    public function destroy(LocationType $locationType)
    {
        if ($locationType->locations()->exists()) {
            return back()->withErrors([
                'location_type_delete' => 'Tipe lokasi masih digunakan oleh lokasi lain.',
            ]);
        }

        $locationType->delete();

        return redirect('/location');
    }
}
