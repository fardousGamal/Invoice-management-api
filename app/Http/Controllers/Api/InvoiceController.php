<?php


namespace App\Http\Controllers\Api;

use App\DTOs\CreateInvoiceDTO;
use App\DTOs\RecordPaymentDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\ContractSummaryResource;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\PaymentResource;
use App\Models\Contract;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService
    )
    {
    }




    public function index(Contract $contract)
    {
        $this->authorize('viewAny', [Invoice::class, $contract]);

        $filters = request()->only(['status', 'from', 'to']);

        $invoices = $this->invoiceService
            ->getInvoicesByContract($contract->id, $filters);

        return InvoiceResource::collection($invoices);
    }


    public function store(
        StoreInvoiceRequest $request,
        Contract            $contract
    ): JsonResponse
    {

        $this->authorize('create', [Invoice::class, $contract]);

        $dto = CreateInvoiceDTO::fromRequest($request, $contract);

        $invoice = $this->invoiceService->createInvoice($dto);

        return InvoiceResource::make($invoice)
            ->response()
            ->setStatusCode(201);
    }
    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        $invoice->load(['contract', 'payments']);

        return InvoiceResource::make($invoice);
    }


    public function recordPayment(
        StorePaymentRequest $request,
        Invoice             $invoice
    ): JsonResponse
    {

        $this->authorize('recordPayment', $invoice);

        $dto = RecordPaymentDTO::fromRequest($request, $invoice);

        $payment = $this->invoiceService->recordPayment($dto);

        return PaymentResource::make($payment)
            ->response()
            ->setStatusCode(201);
    }


    public function summary(Contract $contract)
    {
        $this->authorize('viewSummary', $contract);

        $summary = $this->invoiceService
            ->getContractSummary($contract->id);

        return new ContractSummaryResource($summary);
    }
}
