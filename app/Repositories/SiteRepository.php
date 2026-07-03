<?php

namespace App\Repositories;

use App\Models\Site;
use App\Repositories\Interfaces\SiteRepositoryInterface;

class SiteRepository implements SiteRepositoryInterface
{
    public function all()
    {
        return Site::all();
    }

    public function withClients()
    {
        return Site::with('clients')->get();
    }

    public function find($id)
    {
        return Site::find($id);
    }

    public function create(array $data)
    {
        return Site::create($data);
    }

    public function getSitesByClientIds(array $clientIds)
    {
        return Site::whereHas('clients', function ($query) use ($clientIds) {
            $query->whereIn('client_id', $clientIds);
        })->get();
    }
}
