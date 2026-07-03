<?php

namespace App\Repositories;

use App\Models\Client;
use App\Repositories\Interfaces\ClientRepositoryInterface;

class ClientRepository implements ClientRepositoryInterface
{
    public function all()
    {
        return Client::all();
    }

    public function withLocations()
    {
        return Client::with('locations')->get();
    }

    public function find($id)
    {
        return Client::find($id);
    }

    public function create(array $data)
    {
        return Client::create($data);
    }

    public function getClientsByLocationIds(array $locationIds)
    {
        return Client::whereHas('locations', function ($query) use ($locationIds) {
            $query->whereIn('location_id', $locationIds);
        })->get();
    }
}
