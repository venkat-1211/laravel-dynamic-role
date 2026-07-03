<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Repositories\Interfaces\AgencyRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Interfaces\SiteRepositoryInterface;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    protected $agencyRepository;

    protected $locationRepository;

    public function __construct(AgencyRepositoryInterface $agencyRepository, LocationRepositoryInterface $locationRepository, SiteRepositoryInterface $siteRepository)
    {
        $this->agencyRepository = $agencyRepository;
        $this->locationRepository = $locationRepository;
        $this->siteRepository = $siteRepository;
    }

    // Display list of clients
    public function index()
    {
        $agencies = $this->agencyRepository->withSites();
        $sites = $this->siteRepository->all();
        $locations = $this->locationRepository->withBusinessLogic();

        return view('agency.index', compact('agencies', 'sites', 'locations'));
    }

    // Store new client with multiple locations
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'unique:agencies,name|required|string|max:100',
            'sites' => 'required|array',
            'sites.*' => 'exists:sites,id',
        ]);

        $agency = $this->agencyRepository->create(['name' => $validated['name']]);
        $agency->sites()->attach($validated['sites']);

        return redirect()->route('agencies.index')->with('success', 'Agency created successfully');
    }

    // Show edit form with multiple selections
    public function edit(Agency $agency)
    {
        $agency->load('sites');
        $selectedSites = $agency->sites->pluck('id')->toArray();

        return response()->json([
            'agency' => $agency,
            'selectedSites' => $selectedSites,
        ]);
    }

    // Update client with multiple locations
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => "required|string|max:100|unique:agencies,name,{$request->id}",  // Use double quotes
            'sites' => 'required|array',
            'sites.*' => 'exists:sites,id',
        ]);

        $agency = $this->agencyRepository->find($request->id);
        $agency->update(['name' => $validated['name']]);
        $agency->sites()->sync($validated['sites']);

        return redirect()->route('agencies.index')->with('success', 'Agency updated successfully');
    }

    // Delete client with cascade delete
    public function destroy($id)
    {
        $agency = $this->agencyRepository->find($id);
        $agency->sites()->detach();
        $agency->delete();

        return redirect()->route('agencies.index')->with('success', 'Agency deleted successfully');
    }

    public function show(Request $resquest)
    {
        $id = $resquest->id;
        $agency = $this->agencyRepository->find($id);
        // $locations = $this->locationRepository->withBusinessLogic();
        $locations = $this->locationRepository->getLocationByUserId();

        return view('agency.show', compact('agency', 'locations'));
    }
}
