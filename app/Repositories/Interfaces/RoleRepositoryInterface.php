<?php

namespace App\Repositories\Interfaces;

interface RoleRepositoryInterface
{
    public function all();

    public function withBusinessLogics();

    public function find($id);

    public function create(array $data);
}
