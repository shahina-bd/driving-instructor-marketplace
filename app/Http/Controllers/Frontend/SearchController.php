<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\SearchService;
use App\Http\Requests\SearchInstructorRequest;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function index(SearchInstructorRequest $request)
    {
        $instructors = $this->searchService->search($request->validated());
        return view('frontend.search', compact('instructors'));
    }
}
