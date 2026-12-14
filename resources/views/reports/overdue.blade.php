<x-layouts.app title="Reports">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Reports</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                Daily collections and unpaid installments due before {{ $today->format('F j, Y') }}.
            </p>
        </div>

        <section class="flex flex-col gap-4" aria-labelledby="daily-collection-heading">
            <div>
                <h2 id="daily-collection-heading" class="text-2xl font-semibold tracking-tight">Daily Collection</h2>
                <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">Payments received on the selected date.</p>
            </div>

            <form method="GET" action="{{ route('reports.overdue') }}" class="flex flex-wrap items-end gap-3">
                <div class="flex flex-col gap-1">
                    <label for="date" class="text-sm font-medium">Report date</label>
                    <input
                        id="date"
                        name="date"
                        type="date"
                        value="{{ $selectedDate }}"
                        required
                        class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100"
                    >
                    @error('date')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="rounded-lg bg-teal-800 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                    Generate
                </button>
            </form>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Payments received on {{ \Carbon\Carbon::parse($selectedDate)->format('F j, Y') }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th class="px-5 py-3">TIME</th>
                            <th class="px-5 py-3">DEBTOR NAME</th>
                            <th class="px-5 py-3 text-right">AMOUNT</th>
                            <th class="px-5 py-3">PAYMENT ALLOCATION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            @php
                                $allocations = $payment->paidPaymentSchedules->sortBy(fn ($allocation) => $allocation->paymentSchedule?->date);
                                $debtor = $allocations->first()?->paymentSchedule?->loan?->debtor;
                            @endphp
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-5 py-4">{{ $payment->paid_at->format('g:i A') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 font-medium">
                                    {{ $debtor ? strtoupper($debtor->fname.' '.$debtor->lname) : strtoupper($payment->payor) }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums">{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-5 py-4">
                                    @forelse ($allocations as $allocation)
                                        @php
                                            $scheduleDate = \Carbon\Carbon::parse($allocation->paymentSchedule->date);
                                        @endphp
                                        <div class="whitespace-nowrap">
                                            {{ $scheduleDate->format('M Y') }} {{ number_format($allocation->amount, 2) }} Bal: {{ number_format($allocation->paymentSchedule->balance ?? 0, 2) }}
                                        </div>
                                    @empty
                                        <span class="text-stone-500">No installment allocation recorded.</span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                    No payments were received on this date.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="flex flex-col gap-4" aria-labelledby="overdue-heading">
            <div>
                <h2 id="overdue-heading" class="text-2xl font-semibold tracking-tight">Overdue Payments</h2>
                <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">Unpaid installments due before {{ $today->format('F j, Y') }}.</p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Overdue payment schedule</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th class="px-5 py-3">DEBTOR</th>
                            <th class="px-5 py-3">LOAN</th>
                            <th class="px-5 py-3">DUE DATE</th>
                            <th class="px-5 py-3 text-right">AMOUNT DUE</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($overdue as $schedule)
                            <tr>
                                <td class="px-5 py-4 font-medium">
                                    {{ $schedule->loan->debtor->fname }} {{ $schedule->loan->debtor->lname }}
                                </td>
                                <td class="px-5 py-4">{{ ucfirst($schedule->loan->type) }}</td>
                                <td class="px-5 py-4">{{ \Carbon\Carbon::parse($schedule->date)->format('M j, Y') }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">{{ number_format($schedule->balance, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                    No overdue installments to display.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
