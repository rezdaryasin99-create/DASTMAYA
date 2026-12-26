<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'properties' => Property::query()
                ->with('area', 'images')
                ->where('status', 'available')
                ->latest('id')
                ->take(5)
                ->get(),
        ]);
    }
}
