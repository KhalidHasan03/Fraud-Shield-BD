<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Modules\Identity\Services\DashboardMetrics;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardMetrics $metrics): View
    {
        $user = $request->user();

        abort_unless($user !== null, 403);

        return view('dashboard', [
            'user' => $user,
            'metrics' => $metrics->for($user),
        ]);
    }
}
