<?php

namespace App\DTOs;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Invoice;

final readonly class RecordPaymentDTO
{
    public function __construct(
        public  int $invoice_id,
        public  float $amount,
        public  string $payment_method,
        public  ?string $reference_number,
    ) {}

    public static function fromRequest(
        StorePaymentRequest $request,
        Invoice $invoice
    ): self {
        return new self(
            invoice_id: $invoice->id,
            amount: $request->validated('amount'),
            payment_method: $request->validated('payment_method'),
            reference_number: $request->validated('reference_number'),
        );
    }

}
