<?php

namespace App\Repositories\Interfaces;

interface BusinessLogicRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);
}
