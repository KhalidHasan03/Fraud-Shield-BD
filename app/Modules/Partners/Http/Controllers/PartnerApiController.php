<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Partners\Models\PartnerClient;
use Illuminate\Http\Request;

abstract class PartnerApiController extends Controller
{
    protected function partner(Request $request): PartnerClient
    {
        $client = $request->user();

        abort_unless($client instanceof PartnerClient, 401);

        return $client;
    }
}
