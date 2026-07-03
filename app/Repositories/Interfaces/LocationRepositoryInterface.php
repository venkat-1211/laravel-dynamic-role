<?php

namespace App\Repositories\Interfaces;

interface LocationRepositoryInterface
{
    public function all();

    public function withBusinessLogic();

    public function find($id);

    public function create(array $data);

    public function getLocationByUserId($userId);
}
