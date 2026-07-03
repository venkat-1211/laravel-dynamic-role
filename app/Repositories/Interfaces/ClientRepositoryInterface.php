<?php

namespace App\Repositories\Interfaces;

interface ClientRepositoryInterface
{
    public function all();

    public function withLocations();

    public function find($id);

    public function create(array $data);

    public function getClientsByLocationIds(array $locationIds);
}
