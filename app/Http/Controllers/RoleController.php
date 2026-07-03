<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Repositories\Interfaces\AgencyRepositoryInterface;
use App\Repositories\Interfaces\BusinessLogicRepositoryInterface;
use App\Repositories\Interfaces\ClientRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\SiteRepositoryInterface;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected $agencyRepository;

    protected $locationRepository;

    protected $businessLogicRepository;

    protected $clientRepository;

    protected $roleRepository;

    protected $siteRepository;

    public function __construct(AgencyRepositoryInterface $agencyRepository, LocationRepositoryInterface $locationRepository, BusinessLogicRepositoryInterface $businessLogicRepository, ClientRepositoryInterface $clientRepository, RoleRepositoryInterface $roleRepository, SiteRepositoryInterface $siteRepository)
    {
        $this->agencyRepository = $agencyRepository;
        $this->locationRepository = $locationRepository;
        $this->businessLogicRepository = $businessLogicRepository;
        $this->clientRepository = $clientRepository;
        $this->roleRepository = $roleRepository;
        $this->siteRepository = $siteRepository;
    }

    // Display list of roles
    public function index()
    {
        $roles = $this->roleRepository->withBusinessLogics();
        $businessLogics = $this->businessLogicRepository->all();

        return view('role.index', compact('roles', 'businessLogics'));
    }

    // Store new role with multiple business logics
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'unique:roles,name|required|string|max:100',
            'business_logics' => 'required|array',
            'business_logics.*' => 'exists:business_logics,id',
        ]);

        $role = $this->roleRepository->create(['name' => $validated['name']]);
        $role->businessLogics()->attach($validated['business_logics']);

        return redirect()->route('roles.index')->with('success', 'Role created successfully');
    }

    // Show edit form with multiple selections
    public function edit(Role $role)
    {
        $role->load('businessLogics');
        $selectedBusinessLogics = $role->businessLogics->pluck('id')->toArray();

        return response()->json([
            'role' => $role,
            'selectedBusinessLogics' => $selectedBusinessLogics,
        ]);
    }

    // Update role with multiple business logics
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => "unique:roles,name,{$request->id}|required|string|max:100",
            'business_logics' => 'required|array',
            'business_logics.*' => 'exists:business_logics,id',
        ]);

        $role = $this->roleRepository->find($request->id);
        $role->update(['name' => $validated['name']]);
        $role->businessLogics()->sync($validated['business_logics']);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully');
    }

    // Delete role with cascade delete
    public function destroy($id)
    {
        $role = $this->roleRepository->find($id);
        $role->businessLogics()->detach();
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully');
    }

    public function getLocations(Request $request)
    {
        $businessLogicIds = $request->ids;
        $locations = $this->locationRepository->getLocationsByBusinessLogicId($businessLogicIds);

        return response()->json($locations);
    }

    public function getClients(Request $request)
    {
        $locationIds = $request->ids;
        $clients = $this->clientRepository->getClientsByLocationIds($locationIds);

        return response()->json($clients);
    }

    public function getSites(Request $request)
    {
        $clientIds = $request->ids;
        $sites = $this->siteRepository->getSitesByClientIds($clientIds);

        return response()->json($sites);
    }

    public function getAgencies(Request $request)
    {
        $siteIds = $request->ids;
        $agencies = $this->agencyRepository->getAgenciesBySiteIds($siteIds);

        return response()->json($agencies);
    }

    public function businessLoadDropdowns(Request $request)
    {
        $businessLogicIds = $request->ids;

        // Fetch related locations
        $locations = $this->locationRepository->getLocationsByBusinessLogicId($businessLogicIds);

        // Fetch related clients
        $clients = $this->clientRepository->getClientsByLocationIds($locations->pluck('id')->toArray());

        // Fetch related sites
        $sites = $this->siteRepository->getSitesByClientIds($clients->pluck('id')->toArray());

        // Fetch related agencies
        $agencies = $this->agencyRepository->getAgenciesBySiteIds($sites->pluck('id')->toArray());

        return response()->json([
            'locations' => $locations,
            'clients' => $clients,
            'sites' => $sites,
            'agencies' => $agencies,
        ]);
    }

    public function locationLoadDropdowns(Request $request)
    {
        $locationIds = $request->ids;

        // Fetch related locations
        $clients = $this->clientRepository->getClientsByLocationIds($locationIds);

        // Fetch related sites
        $sites = $this->siteRepository->getSitesByClientIds($clients->pluck('id')->toArray());

        // Fetch related agencies
        $agencies = $this->agencyRepository->getAgenciesBySiteIds($sites->pluck('id')->toArray());

        return response()->json([
            'clients' => $clients,
            'sites' => $sites,
            'agencies' => $agencies,
        ]);
    }

    public function clientLoadDropdowns(Request $request)
    {
        $cliendIds = $request->ids;

        // Fetch related locations
        $sites = $this->siteRepository->getSitesByClientIds($cliendIds);

        // Fetch related agencies
        $agencies = $this->agencyRepository->getAgenciesBySiteIds($sites->pluck('id')->toArray());

        return response()->json([
            'sites' => $sites,
            'agencies' => $agencies,
        ]);
    }

    public function siteLoadDropdowns(Request $request)
    {
        $siteIds = $request->ids;

        // Fetch related locations
        $agencies = $this->agencyRepository->getAgenciesBySiteIds($siteIds);

        return response()->json([
            'agencies' => $agencies,
        ]);
    }

    public function test() {
        return view('test');
    }
}
