<?php

namespace App\Repositories;

use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\LocationRepositoryInterface;

class LocationRepository implements LocationRepositoryInterface
{
    public function all()
    {
        return Location::all();
    }

    public function withBusinessLogic()
    {
        return Location::with('businessLogics')->get();
    }

    public function find($id)
    {
        return Location::find($id);
    }

    public function create(array $data)
    {
        return Location::create($data);
    }

    public function getLocationsByBusinessLogicId($businessLogicIds)
    {
        return Location::whereHas('businessLogics', function ($query) use ($businessLogicIds) {
            $query->whereIn('business_logic_id', $businessLogicIds);
        })->get();
    }

    public function getLocationByUserId($userId = null)
    {
        $user = Auth::user();

        // Retrieve all locations with at least one client, including sites if available
        $locationsWithClients = $user->roles()
            ->with(['businessLogics.locations.clients' => function ($query) {
                $query->with('sites');  // Include sites if available
            }])
            ->get()
            ->flatMap(function ($role) {
                return $role->businessLogics->flatMap->locations->filter(function ($location) {
                    // Ensure the location has at least one client, even if no sites
                    return $location->clients->isNotEmpty();
                });
            })
            ->unique('id');  // Ensure unique locations

        return $locationsWithClients;

    }
}
