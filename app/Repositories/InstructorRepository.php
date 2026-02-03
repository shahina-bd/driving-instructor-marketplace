<?php

namespace App\Repositories;

use App\Repositories\Interfaces\InstructorRepositoryInterface;
use App\Models\Instructor;
use Illuminate\Pagination\LengthAwarePaginator;

class InstructorRepository implements InstructorRepositoryInterface
{
    public function findById(int $id): ?Instructor
    {
        return Instructor::with('user')->find($id);
    }

    public function search(array $filters): LengthAwarePaginator
    {
        return Instructor::query()
            ->where('approved', true)
            ->when(isset($filters['postcode']), fn($q) =>
                $q->where('postcode', 'LIKE', '%' . $filters['postcode'] . '%'))
            ->when(isset($filters['transmission']), fn($q) =>
                $q->where('transmission', $filters['transmission']))
            ->paginate(10);
    }

    public function getAvailable(int $instructorId)
    {
        return Instructor::findOrFail($instructorId)->availabilities;
    }
}
