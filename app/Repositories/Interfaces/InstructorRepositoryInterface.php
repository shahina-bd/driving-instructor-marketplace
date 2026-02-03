<?php

namespace App\Repositories\Interfaces;

use App\Models\Instructor;
use Illuminate\Pagination\LengthAwarePaginator;

interface InstructorRepositoryInterface
{
    public function findById(int $id): ?Instructor;
    public function search(array $filters): LengthAwarePaginator;
    public function getAvailable(int $instructorId);
}
