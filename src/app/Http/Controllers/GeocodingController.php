<?php

namespace app\Http\Controllers;

use App\Models\Search;
use App\Services\GeocodingService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GeocodingController extends Controller
{
    public function __construct(private readonly GeocodingService $geocodingService) {}

    /** Show the search form (GET /geocoding) */
    public function index()
    {
        $searches = Search::orderByDesc('created_at')->limit(10)->get();

        return view('geocoding.index', [
            'results'  => [],
            'searches' => $searches,
            'query'    => '',
            'error'    => null,
        ]);
    }

    /** Handle search form submission (POST /geocoding) */
    public function search(Request $request)
    {
        $request->validate([
            'address' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        $query = trim($request->input('address'));
        Search::firstOrCreate(['query' => $query]);
        $results = $this->geocodingService->geocode($query);
        $searches = Search::orderByDesc('created_at')->limit(10)->get();

        return view('geocoding.index', compact('results', 'searches', 'query'));
    }
}
