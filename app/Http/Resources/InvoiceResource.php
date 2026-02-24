<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $totalPaid = $this->whenLoaded('payments', function () {
            return $this->payments->sum('amount');
        }, 0);

        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,

            'subtotal' => (float) $this->subtotal,
            'tax_amount' => (float) $this->tax_amount,
            'total' => (float) $this->total,

            'status' => $this->status?->value,
            'due_date' => Carbon::parse( $this->due_date)->format('Y-m-d'),
            'paid_at' => $this->paid_at,
            'remaining_balance' => (float) ($this->total - $totalPaid),

            'contract' => ContractResource::make(
                $this->whenLoaded('contract')
            ),
            'payments' => PaymentResource::collection(
                $this->whenLoaded('payments')
            ),
        ];
    }
}
