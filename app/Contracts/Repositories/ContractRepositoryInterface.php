<?php
namespace App\Contracts\Repositories;

use App\Models\Contract;

interface ContractRepositoryInterface
{
    public function findById(int $id): ?Contract;
    public function create(array $data): Contract;

    public function update(Contract $contract, array $data): Contract;

    public function delete(Contract $contract): void;
    public function getSummaryData(int $contractId): Contract;

}
