<?php
namespace App\Contracts\Repositories;


use App\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
    public function findById(int $id): ?Invoice;

    public function create(array $data): Invoice;
    public function getByContractId(int $contractId, array $filters = []): LengthAwarePaginator;
    public function update(Invoice $invoice, array $data): Invoice;

}
