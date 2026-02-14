<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CreateLoanDetailRequest;
use App\Http\Requests\DestroyLoanDetailRequest;
use App\Http\Requests\EditLoanDetailRequest;
use App\Http\Requests\IndexLoanDetailRequest;
use App\Http\Requests\ShowLoanDetailRequest;
use App\Http\Requests\StoreLoanDetailRequest;
use App\Http\Requests\UpdateLoanDetailRequest;
use App\Models\LoanDetail;
use App\Services\LoanDetailService;
use Illuminate\Support\Facades\Log;

class LoanDetailController extends Controller
{
    protected $loanDetailService;

    public function __construct(LoanDetailService $loanDetailService)
    {
        $this->loanDetailService = $loanDetailService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexLoanDetailRequest $request)
    {
        try {
            $loanDetails = $this->loanDetailService->getAllLoanDetails();

            return view('loan-details.index', compact('loanDetails'));
        } catch (\Exception $e) {
            Log::error('Error fetching loan details', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to fetch loan details. Please try again.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CreateLoanDetailRequest $request)
    {
        return view('loan-details.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanDetailRequest $request)
    {
        try {
            $data = $request->validated();
            $this->loanDetailService->createLoanDetail($data);

            return redirect()->route('loan-details.index')->with('success', 'Loan detail created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating loan detail', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to create loan detail. Please try again.')->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ShowLoanDetailRequest $request, LoanDetail $loanDetail)
    {
        return view('loan-details.show', compact('loanDetail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EditLoanDetailRequest $request, LoanDetail $loanDetail)
    {
        return view('loan-details.edit', compact('loanDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoanDetailRequest $request, LoanDetail $loanDetail)
    {
        try {
            $data = $request->validated();
            $this->loanDetailService->updateLoanDetail($loanDetail->id, $data);

            return redirect()->route('loan-details.index')->with('success', 'Loan detail updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating loan detail', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to update loan detail. Please try again.')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroyLoanDetailRequest $request, LoanDetail $loanDetail)
    {
        try {
            $this->loanDetailService->deleteLoanDetail($loanDetail->id);

            return redirect()->route('loan-details.index')->with('success', 'Loan detail deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting loan detail', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to delete loan detail. Please try again.');
        }
    }
}
