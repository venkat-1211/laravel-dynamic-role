<?php

namespace App\Repositories\Interfaces;

interface SiteREpositoryInterface
{
    public function all();

    public function withClients();

    public function find($id);

    public function create(array $data);

    public function getSitesByClientIds(array $clientIds);
}
