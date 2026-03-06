<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Municipality;

class CepDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Municipality::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $municipalities = $query->orderBy('population', 'desc')->paginate(10)->withQueryString();

        $totalPopulation = Municipality::sum('population');
        $totalMunicipalities = Municipality::count();
        $topMunicipalities = Municipality::orderBy('population', 'desc')->take(6)->get();
        $avgPopulation = Municipality::avg('population');

        // For the chart: Top 10 cities
        $chartData = Municipality::orderBy('population', 'desc')->take(10)->get();

        return view('cep-dashboard', compact(
            'municipalities',
            'topMunicipalities',
            'totalPopulation',
            'totalMunicipalities',
            'avgPopulation',
            'chartData'
        ));
    }
}
