<?php

namespace App\Repositories\Interfaces;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProjectRepositoryInterface
{
    public function allOpen(): LengthAwarePaginator;

    public function find(int $id): Project;

    public function create(array $data): Project;

    public function update(Project $project, array $data): Project;
}