<?php

namespace App\Services;

use App\Models\Instructor;
use App\Repositories\Interfaces\InstructorRepositoryInterface;

class SearchService
{
    protected $instructorRepo;

    public function __construct(InstructorRepositoryInterface $instructorRepo)
    {
        $this->instructorRepo = $instructorRepo;
    }

    public function search(array $filters)
    {
        //return $this->instructorRepo->search($filters);
        return Instructor::query()
            ->where('approved', true)
            ->when($filters['postcode'] ?? null, fn($q) =>
                $q->where('postcode', 'LIKE', '%' . $filters['postcode'] . '%'))
            ->when($filters['transmission'] ?? null, function ($q) use ($filters) {
                $transmission = $filters['transmission'];

                $q->where(function ($query) use ($transmission) {
                    if (in_array($transmission, ['auto', 'automatic'])) {
                        $query->whereIn('transmission', ['auto', 'automatic', 'both']);
                    } elseif ($transmission === 'manual') {
                        $query->whereIn('transmission', ['manual', 'both']);
                    } else {
                        // Fallback for 'both' or other values
                        $query->where('transmission', $transmission);
                    }
                });
            })
            ->paginate(10);
    }
}
