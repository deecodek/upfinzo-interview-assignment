<?php

declare(strict_types=1);

namespace App\Models\Interfaces;

use App\Models\LoanDetail;
use Illuminate\Database\Eloquent\Collection;

interface LoanDetailRepositoryInterface
{
    public function allData(): Collection;

    public function findById(int $id): ?LoanDetail;

    public function create(array $data): LoanDetail;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
