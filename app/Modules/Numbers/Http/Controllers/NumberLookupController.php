<?php

declare(strict_types=1);

namespace App\Modules\Numbers\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Numbers\Services\NumberLookupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

final class NumberLookupController extends Controller
{
    public function create(): View
    {
        return view('numbers.check');
    }

    public function store(Request $request, NumberLookupService $lookup): View
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:32'],
        ]);

        $result = $lookup->lookup($validated['number']);

        if ($result === null) {
            throw ValidationException::withMessages([
                'number' => __('numbers.invalid'),
            ]);
        }

        return view('numbers.result', [
            'result' => $result,
        ]);
    }
}
