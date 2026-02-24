<?php
namespace  App\Repositories;
use App\Contracts\Repositories\ContractRepositoryInterface;
use App\Models\Contract;

class EloquentContractRepository implements ContractRepositoryInterface
{

    public function findById(int $id): ?Contract
    {
        return  Contract::findOrFail($id);
    }

    public function create(array $data): Contract
    {
        return Contract::create($data);
    }

    public function update(Contract $contract, array $data): Contract
    {
        // TODO: Implement update() method.
    }

    public function delete(Contract $contract): void
    {
        // TODO: Implement delete() method.
    }
    public function getSummaryData(int $contractId): Contract
    {
        return Contract::query()
            ->with('invoices.payments')
            ->findOrFail($contractId);
    }
}
