<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\View\View;

class AboutController extends Controller
{
    /** The areas come from the database, so a new area is on this page without a code change. */
    public function __invoke(): View
    {
        return view('about', ['areas' => Area::query()->orderBy('id')->get()]);
    }
}
