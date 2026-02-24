<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContractSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $totalInvoiced = $this->whenLoaded('invoices', function () {
            return $this->invoices->sum('total');
        }, 0);

        $totalPaid = $this->whenLoaded('invoices', function () {
            return $this->invoices
                ->flatMap(fn ($invoice) => $invoice->payments)
                ->sum('amount');
        }, 0);


        return [
            'contract_id' => $this->id,

            'total_invoiced' => (float) $totalInvoiced,

            'total_paid' => (float) $totalPaid,

            'outstanding_balance' => (float) ($totalInvoiced - $totalPaid),

            'invoices_count' => $this->whenCounted('invoices'),

        ];
    }
}
