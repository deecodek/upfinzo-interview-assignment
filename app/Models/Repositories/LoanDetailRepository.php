<?php

declare(strict_types=1);

namespace App\Models\Repositories;

use App\Models\Interfaces\LoanDetailRepositoryInterface;
use App\Models\LoanDetail;
use Illuminate\Database\Eloquent\Collection;

class LoanDetailRepository implements LoanDetailRepositoryInterface
{
    public function __construct(
        protected LoanDetail $loanDetailModel
    ) {}

    public function allData(): Collection
    {
        return $this->loanDetailModel->all();
    }

    public function findById(int $id): ?LoanDetail
    {
        return $this->loanDetailModel->find($id);
    }

    public function create(array $data): LoanDetail
    {
        return $this->loanDetailModel->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $loanDetail = $this->loanDetailModel->find($id);
        if ($loanDetail) {
            return $loanDetail->update($data);
        }

        return false;
    }

    public function delete(int $id): bool
    {
        $loanDetail = $this->loanDetailModel->find($id);
        if ($loanDetail) {
            return $loanDetail->delete();
        }

        return false;
    }
}
