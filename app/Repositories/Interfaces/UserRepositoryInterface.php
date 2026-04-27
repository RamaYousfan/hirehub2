<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function find(int $id): User;

    public function create(array $data): User;

    public function freelancers(): LengthAwarePaginator;
}