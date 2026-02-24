<?php
namespace App\Contracts\Repositories;

use App\Models\Payment;

interface PaymentRepositoryInterface
{
    public function findById(int $id): ?Payment;
    public function create(array $data): Payment;
}
