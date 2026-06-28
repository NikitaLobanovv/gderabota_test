<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeocodingRequest;
use App\Models\Search;
use App\Services\GeocodingService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class GeocodingController extends Controller
{
    public function __construct(private readonly GeocodingService $geocodingService) {}

    public function index(): View
    {
        return view('geocoding.index', [
            'results'  => [],
            'searches' => $this->recentSearches(),
            'query'    => '',
            'error'    => null,
        ]);
    }

    public function search(GeocodingRequest $request): View
    {
        $query = $request->address();

        Search::firstOrCreate(['query' => $query]);

        return view('geocoding.index', [
            'results'  => $this->geocodingService->geocode($query),
            'searches' => $this->recentSearches(),
            'query'    => $query,
            'error'    => null,
        ]);
    }

    private function recentSearches(): Collection
    {
        return Search::orderByDesc('created_at')->limit(10)->get();
    }
}
