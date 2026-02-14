<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProcessEmiRequest;
use App\Services\EmiProcessService;

class EmiProcessController extends Controller
{
    protected $emiProcessService;

    public function __construct(EmiProcessService $emiProcessService)
    {
        $this->emiProcessService = $emiProcessService;
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(ProcessEmiRequest $request)
    {
        try {
            $this->emiProcessService->process();

            return response()->json(['message' => 'EMI processing completed successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'EMI processing failed: '.$e->getMessage()], 500);
        }
    }
}
