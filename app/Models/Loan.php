<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'release_date' => 'date',
        ];
    }

    public function debtor(): BelongsTo
    {
        return $this->belongsTo(Debtor::class);
    }

    public function paymentSchedules(): HasMany
    {
        return $this->hasMany(PaymentSchedule::class);
    }

    /**
     * Receipts that paid any installment of this loan, oldest first.
     * A receipt covering several installments is listed once.
     *
     * @return Collection<int, Payment>
     */
    public function recordedPayments(): Collection
    {
        return Payment::query()
            ->whereHas('paidPaymentSchedules.paymentSchedule', function (Builder $query): void {
                $query->where('loan_id', $this->id);
            })
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();
    }

    public function getBalanceAttribute() { //balance
        return $this->paymentSchedules->sum('balance');
    }
}
