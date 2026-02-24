<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'contract_id',
        'invoice_number',
        'subtotal',
        'tax_amount',
        'total',
        'status',
        'due_date',
        'paid_at',
    ];

    protected $casts = [
        'status' => InvoiceStatus::class,
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\TenantScope);

        //  Automatically assign tenant_id when creating a record
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->tenant_id = Auth::user()->tenant_id;
            }
        });
    }
    public function scopeFilter(Builder $query, ?array $filters): Builder
    {
        return $query->when($filters, function (Builder $query) use ($filters) {

            if (isset($filters['status']) ) {
                $query->where('status',$filters['status']);
            }
            if (isset($filters['from'])) {
                $query->whereDate('due_date', '>=', $filters['from']);
            }

            if (isset($filters['to'])) {
                $query->whereDate('due_date', '<=', $filters['to']);
            }

        });
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class );
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

}

