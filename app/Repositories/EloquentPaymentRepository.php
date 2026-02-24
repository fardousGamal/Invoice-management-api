<?php
namespace App\Repositories;

use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\Models\Payment;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{

    public function findById(int $id): ?Payment
    {
        return Payment::findOrFail($id);
    }

    public function create(array $data): Payment
    {
        return Payment::create($data);
    }


}
