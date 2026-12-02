<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->orderBy('id')
            ->paginate(25);

        $terms = [
            'Daily',
            'Weekly',
            'Monthly',
        ];

    

        return view('loans.index', [
            'loans' => $loans,
            'terms' => $terms,
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor');
        return view('loans.show', [
            'loan' => $loan,
            'payments' => $loan->recordedPayments(),
        ]);
    }
}