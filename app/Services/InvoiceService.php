<?php
namespace App\Services;
use App\Contracts\Repositories\ContractRepositoryInterface;
use App\Contracts\Repositories\InvoiceRepositoryInterface;
use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\DTOs\CreateInvoiceDTO;
use App\DTOs\RecordPaymentDTO;
use App\Enums\ContractStatus;
use App\Enums\InvoiceStatus;
use App\Exceptions\ContractNotActiveException;
use App\Exceptions\InsufficientBalanceException;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class InvoiceService {
    public function __construct(
        private ContractRepositoryInterface $contractRepo,
        private InvoiceRepositoryInterface $invoiceRepo,
        private PaymentRepositoryInterface $paymentRepo,
        private TaxService $taxService,
    ) {}

    public function createInvoice(CreateInvoiceDTO $dto): Invoice {
        return DB::transaction(function () use ($dto) {
            $contract = $this->contractRepo->findById($dto->contract_id);

            if ($contract->status !== ContractStatus::Active) {
                throw new \Exception("contract is inactive.");
            }

            $subtotal = $contract->rent_amount;
            $taxAmount = $this->taxService->calculateTotalTax($subtotal);
            $total = $subtotal + $taxAmount;

            return $this->invoiceRepo->create([
                'contract_id' => $dto->contract_id,
                'invoice_number' => $this->generateNumber($dto->tenant_id),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'status' => InvoiceStatus::Pending,
                'due_date' => $dto->due_date,
            ]);
        });
    }

    public function recordPayment(RecordPaymentDTO $dto): Payment {
        return DB::transaction(function () use ($dto) {
            $invoice = $this->invoiceRepo->findById($dto->invoice_id);
            $currentPaid = $invoice->payments()->sum('amount');
            $remaining = $invoice->total - $currentPaid;

            if ($dto->amount > $remaining) {
                throw new InsufficientBalanceException();
            }

            $payment = $this->paymentRepo->create([
                'tenant_id' => $invoice->tenant_id,
                'invoice_id' => $invoice->id,
                'amount' => $dto->amount,
                'payment_method' => $dto->payment_method,
                'reference_number' => $dto->reference_number,
                'paid_at' => now(),
            ]);

            $newTotalPaid = $currentPaid + $dto->amount;
            $newStatus = ($newTotalPaid >= $invoice->total) ? InvoiceStatus::Paid : InvoiceStatus::PartiallyPaid;

            $this->invoiceRepo->update($invoice, ['status' => $newStatus]);

            return $payment;
        });
    }
    /**
     * Contract Financial Summary
     */
    public function getContractSummary(int $contractId): Contract
    {
        return $this->contractRepo->getSummaryData($contractId);

    }

    private function generateNumber(int $tenantId): string {
        $date = now()->format('Ym');
        $seq = str_pad(Invoice::count() + 1, 4, '0', STR_PAD_LEFT); // 0001
        return "INV-{$tenantId}-{$date}-{$seq}";
    }
    public function getInvoicesByContract(int $contractId, array $filters = [])
    {
        $contract = $this->contractRepo->findById($contractId);
        if (!$contract) {
            throw new ContractNotActiveException();
        }

        return $this->invoiceRepo->getByContractId($contractId, $filters);
    }
}
