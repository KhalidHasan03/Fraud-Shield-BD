<?php

declare(strict_types=1);

namespace App\Modules\Evidence\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Evidence\Models\EvidenceFile;
use App\Modules\Evidence\Services\EvidenceService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class EvidenceDownloadController extends Controller
{
    public function __invoke(EvidenceFile $evidence, EvidenceService $service): BinaryFileResponse
    {
        return $service->download($evidence);
    }
}
