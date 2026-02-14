<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Interfaces\LoanDetailRepositoryInterface;

class LoanDetailService
{
    protected $loanDetailRepository;

    public function __construct(LoanDetailRepositoryInterface $loanDetailRepository)
    {
        $this->loanDetailRepository = $loanDetailRepository;
    }

    public function getAllLoanDetails()
    {
        return $this->loanDetailRepository->allData();
    }

    public function getLoanDetailById($id)
    {
        return $this->loanDetailRepository->findById($id);
    }

    public function createLoanDetail(array $data)
    {
        return $this->loanDetailRepository->create($data);
    }

    public function updateLoanDetail($id, array $data)
    {
        return $this->loanDetailRepository->update($id, $data);
    }

    public function deleteLoanDetail($id)
    {
        return $this->loanDetailRepository->delete($id);
    }
}
