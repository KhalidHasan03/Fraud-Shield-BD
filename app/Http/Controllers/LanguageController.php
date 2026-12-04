<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class LanguageController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        $supported = array_keys((array) config('localization.locales', []));

        abort_unless(in_array($locale, $supported, true), 404);

        $request->session()->put('locale', $locale);

        return redirect()->back();
    }
}
