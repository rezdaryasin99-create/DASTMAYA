<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /** Remember the language in the session and stay on the same page. */
    public function __invoke(Request $request, string $language): RedirectResponse
    {
        $request->session()->put('language', $language);

        return back();
    }
}
