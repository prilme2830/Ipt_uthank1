<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">&larr; Back to loans</a>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
        </div>

        <section aria-labelledby="loan-details" class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 id="loan-details" class="text-xl font-semibold">Loan Details</h2>
            <hr class="my-3 border-stone-200 dark:border-stone-800">

            <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Debtor</dt>
                    <dd class="font-semibold">
                        <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-teal-800 hover:underline dark:text-teal-300">
                            {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Type</dt>
                    <dd class="font-semibold">{{ Str::title($loan->type) }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Status</dt>
                    <dd class="font-semibold">{{ Str::title($loan->status) }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Principal</dt>
                    <dd class="font-semibold tabular-nums">₱{{ number_format($loan->principal, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Balance</dt>
                    <dd class="font-semibold tabular-nums">₱{{ number_format($loan->balance, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Terms</dt>
                    <dd class="font-semibold">{{ $loan->terms }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Interest rate</dt>
                    <dd class="font-semibold">{{ rtrim(rtrim(number_format($loan->interest_rate, 2), '0'), '.') }}%</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Release date</dt>
                    <dd class="font-semibold">{{ $loan->release_date->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Start date</dt>
                    <dd class="font-semibold">{{ $loan->start_date->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">End date</dt>
                    <dd class="font-semibold">{{ $loan->end_date->format('M d, Y') }}</dd>
                </div>
                @if ($loan->remarks)
                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="text-stone-600 dark:text-stone-400">Remarks</dt>
                        <dd class="font-semibold">{{ $loan->remarks }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section aria-labelledby="loan-payments">
            <h2 id="loan-payments" class="text-xl font-semibold">Payments</h2>
            <hr class="my-3 border-stone-200 dark:border-stone-800">

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Recorded payments for loan {{ $loan->id }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-5 py-3 font-semibold">OR No</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payee</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <td class="px-5 py-4">{{ $payment->paid_at->format('M d, Y') }}</td>
                                <td class="px-5 py-4">{{ $payment->receipt_no }}</td>
                                <td class="px-5 py-4">{{ $payment->payor }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>