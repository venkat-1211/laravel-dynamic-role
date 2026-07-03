<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Repositories\Interfaces\ClientRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Interfaces\SiteRepositoryInterface;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    protected $locationRepository;

    protected $clientRepository;

    protected $siteRepository;

    public function __construct(LocationRepositoryInterface $locationRepository, ClientRepositoryInterface $clientRepository, SiteRepositoryInterface $siteRepository)
    {
        $this->locationRepository = $locationRepository;
        $this->clientRepository = $clientRepository;
        $this->siteRepository = $siteRepository;
    }

    // Display list of sites
    public function index()
    {
        $sites = $this->siteRepository->withClients();
        $clients = $this->clientRepository->all();

        return view('site.index', compact('sites', 'clients'));
    }

    // Store new site with multiple clients
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => "unique:sites,name,{$request->id}|required|string|max:100",
            'clients' => 'required|array',
            'clients.*' => 'exists:clients,id',
        ]);

        $site = $this->siteRepository->create(['name' => $validated['name']]);
        $site->clients()->attach($validated['clients']);

        return redirect()->route('sites.index')->with('success', 'Site created successfully');
    }

    // Show edit form with multiple selections
    public function edit(Site $site)
    {
        $site->load('clients');
        $selectedClients = $site->clients->pluck('id')->toArray();

        return response()->json([
            'site' => $site,
            'selectedClients' => $selectedClients,
        ]);
    }

    // Update site with multiple clients
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'unique:sites,name|required|string|max:100',
            'clients' => 'required|array',
            'clients.*' => 'exists:clients,id',
        ]);

        $site = $this->siteRepository->find($request->id);
        $site->update(['name' => $validated['name']]);
        $site->clients()->sync($validated['clients']);

        return redirect()->route('sites.index')->with('success', 'Site updated successfully');
    }

    // Delete site with cascade delete
    public function destroy($id)
    {
        $site = $this->siteRepository->find($id);
        $site->clients()->detach();
        $site->delete();

        return redirect()->route('sites.index')->with('success', 'Site deleted successfully');
    }

    public function show(Request $resquest)
    {
        $id = $resquest->id;
        $site = $this->siteRepository->find($id);
        // $locations = $this->locationRepository->withBusinessLogic();
        $locations = $this->locationRepository->getLocationByUserId();


        return view('site.show', compact('site', 'locations'));
    }
}
