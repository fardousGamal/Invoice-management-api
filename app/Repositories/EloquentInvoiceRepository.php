<?php
namespace App\Repositories;

use App\Contracts\Repositories\InvoiceRepositoryInterface;
use App\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{

    public function findById(int $id): ?Invoice
    {
        return Invoice::with(['contract', 'payments'])->find($id);
    }

    public function create(array $data): Invoice
    {
        return Invoice::create($data);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        $invoice->update($data);
        return $invoice;
    }
    public function getByContractId(int $contractId, array $filters = []): LengthAwarePaginator
    {
        $query = Invoice::where('contract_id', $contractId)->filter($filters);

        return $query->paginate(15);
    }
}
