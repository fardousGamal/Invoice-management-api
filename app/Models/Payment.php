<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'invoice_id',
        'amount',
        'payment_method',
        'reference_number',
        'paid_at',
    ];

    protected $casts = [
        'payment_method' => PaymentMethod::class,
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\TenantScope);

    }
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
