<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Repositories\Interfaces\BusinessLogicRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    protected $locationRepository;

    protected $businessLogicRepository;

    public function __construct(LocationRepositoryInterface $locationRepository, BusinessLogicRepositoryInterface $businessLogicRepository)
    {
        $this->locationRepository = $locationRepository;
        $this->businessLogicRepository = $businessLogicRepository;
    }

    // Display list of locations
    public function index()
    {
        $locations = $this->locationRepository->withBusinessLogic();
        $businessLogics = $this->businessLogicRepository->all();

        return view('location.index', compact('locations', 'businessLogics'));
    }

    // Store new location with multiple business logics
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'unique:locations,name|required|string|max:100',
            'business_logics' => 'required|array',
            'business_logics.*' => 'exists:business_logics,id',
        ]);

        $location = $this->locationRepository->create(['name' => $validated['name']]);
        $location->businessLogics()->attach($validated['business_logics']);

        return redirect()->route('locations.index')->with('success', 'Location created successfully');
    }

    // Show edit form with multiple selections
    public function edit(Location $location)
    {
        $location->load('businessLogics');
        $selectedBusinessLogics = $location->businessLogics->pluck('id')->toArray();

        return response()->json([
            'location' => $location,
            'selectedBusinessLogics' => $selectedBusinessLogics,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => "unique:locations,name,{$request->id}|required|string|max:100",
            'business_logics' => 'required|array',
            'business_logics.*' => 'exists:business_logics,id',
        ]);

        // Find and update the location
        $location = $this->locationRepository->find($id);
        $location->update(['name' => $validated['name']]);
        $location->businessLogics()->sync($validated['business_logics']);

        return redirect()->route('locations.index')->with('success', 'Location updated successfully');
    }

    // Delete location with cascade delete
    public function destroy($id)
    {
        $Location = $this->locationRepository->find($id);
        $Location->businessLogics()->detach();
        $Location->delete();

        return redirect()->route('locations.index')->with('success', 'Location deleted successfully');
    }
}
