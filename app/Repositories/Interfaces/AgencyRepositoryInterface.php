<?php

namespace App\Repositories\Interfaces;

interface AgencyRepositoryInterface
{
    public function all();

    public function withSites();

    public function create(array $data);

    public function find($id);

    public function getAgenciesBySiteIds(array $data);
}
