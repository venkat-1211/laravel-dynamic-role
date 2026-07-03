<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Repositories\Interfaces\ClientRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    protected $locationRepository;

    protected $clientRepository;

    public function __construct(LocationRepositoryInterface $locationRepository, ClientRepositoryInterface $clientRepository)
    {
        $this->locationRepository = $locationRepository;
        $this->clientRepository = $clientRepository;
    }

    // Display list of clients
    public function index()
    {
        $clients = $this->clientRepository->withLocations();
        $locations = $this->locationRepository->all();

        return view('client.index', compact('clients', 'locations'));
    }

    // Store new client with multiple locations
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'unique:clients,name|required|string|max:100',
            'locations' => 'required|array',
            'locations.*' => 'exists:locations,id',
        ]);

        // $client = Client::create(['name' => $validated['name']]);
        $client = $this->clientRepository->create(['name' => $validated['name']]);
        $client->locations()->attach($validated['locations']);

        return redirect()->route('clients.index')->with('success', 'Client created successfully');
    }

    // Show edit form with multiple selections
    public function edit(Client $client)
    {
        $client->load('locations');
        $selectedLocations = $client->locations->pluck('id')->toArray();

        return response()->json([
            'client' => $client,
            'selectedLocations' => $selectedLocations,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:clients,id',
            'name' => "unique:clients,name,{$request->id}|required|string|max:100",
            'locations' => 'required|array',
            'locations.*' => 'exists:locations,id',
        ]);

        // Retrieve the client instance
        $client = $this->clientRepository->find($validated['id']);

        // Update the name
        $client->update(['name' => $validated['name']]);

        // Sync the locations
        $client->locations()->sync($validated['locations']);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully');
    }

    // Delete client with cascade delete
    public function destroy($id)
    {
        $client = $this->clientRepository->find($id);
        $client->locations()->detach();
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully');
    }

    public function show(Request $resquest)
    {
        $id = $resquest->id;
        $client = $this->clientRepository->find($id);
        // $locations = $this->locationRepository->withBusinessLogic();
        $locations = $this->locationRepository->getLocationByUserId();

        return view('client.show', compact('client', 'locations'));
    }
}
