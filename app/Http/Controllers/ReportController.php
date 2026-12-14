<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function overdue(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['sometimes', 'required', 'date'],
        ]);

        $today = Carbon::today('Asia/Manila');
        $latestPaymentDate = Payment::query()->max('paid_at');
        $selectedDate = $validated['date']
            ?? ($latestPaymentDate === null
                ? $today->toDateString()
                : Carbon::parse($latestPaymentDate)->toDateString());

        $payments = Payment::query()
            ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
            ->whereDate('paid_at', Carbon::parse($selectedDate)->toDateString())
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        $overdue = PaymentSchedule::query()
            ->with('loan.debtor')
            ->where('balance', '>', 0)
            ->where('date', '<', $today)
            ->orderBy('date', 'asc')
            ->limit(100)
            ->get();

        return view('reports.overdue', [
            'overdue' => $overdue,
            'payments' => $payments,
            'selectedDate' => $selectedDate,
            'today' => $today,
        ]);
    }
}
