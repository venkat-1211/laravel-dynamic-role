<?php

namespace App\Repositories;

use App\Models\Agency;
use App\Repositories\Interfaces\AgencyRepositoryInterface;

class AgencyRepository implements AgencyRepositoryInterface
{
    public function all()
    {
        return Agency::with('sites')->get();
    }

    public function withSites()
    {
        return Agency::with('sites')->get();
    }

    public function find($id)
    {
        return Agency::findOrFail($id);
    }

    public function create(array $data)
    {
        return Agency::create($data);
    }

    public function getAgenciesBySiteIds(array $siteIds)
    {
        return Agency::whereHas('sites', function ($query) use ($siteIds) {
            $query->whereIn('site_id', $siteIds);
        })->get();
    }
}
