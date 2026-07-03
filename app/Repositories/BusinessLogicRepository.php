<?php

namespace App\Repositories;

use App\Models\BusinessLogic;
use App\Repositories\Interfaces\BusinessLogicRepositoryInterface;

class BusinessLogicRepository implements BusinessLogicRepositoryInterface
{
    public function all()
    {
        return BusinessLogic::all();
    }

    public function find($id)
    {
        return BusinessLogic::find($id);
    }

    public function create(array $data)
    {
        return BusinessLogic::create($data);
    }
}
