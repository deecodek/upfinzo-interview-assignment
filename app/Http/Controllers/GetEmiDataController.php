<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GetEmiDataRequest;
use App\Services\EmiProcessService;

class GetEmiDataController extends Controller
{
    protected $emiProcessService;

    public function __construct(EmiProcessService $emiProcessService)
    {
        $this->emiProcessService = $emiProcessService;
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(GetEmiDataRequest $request)
    {
        $emiDetails = $this->emiProcessService->getEmiDetails();

        return response()->json($emiDetails);
    }
}
