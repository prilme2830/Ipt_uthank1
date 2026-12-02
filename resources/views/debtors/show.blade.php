<x-layouts.app title="View Debtor">
    <div>
        <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">&larr; Back to debtors</a>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Debtor Details</h1>
    </div>

    <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section aria-labelledby="debtor-info" class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900 lg:col-span-1">
            <h2 id="debtor-info" class="text-xl font-semibold">Debtor Info</h2>
            <hr class="my-3 border-stone-200 dark:border-stone-800">

            <dl class="flex flex-col gap-4 text-sm">
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Name</dt>
                    <dd class="font-semibold">{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Address</dt>
                    <dd class="font-semibold">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Email</dt>
                    <dd class="font-semibold">{{ $debtor->email }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Cell no.</dt>
                    <dd class="font-semibold">{{ $debtor->cell_no }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Occupation</dt>
                    <dd class="font-semibold">{{ $debtor->occupation }}</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Reference</dt>
                    <dd class="font-semibold">{{ $debtor->reference }} ({{ $debtor->reference_no }})</dd>
                </div>
                <div>
                    <dt class="text-stone-600 dark:text-stone-400">Credit limit</dt>
                    <dd class="font-semibold tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section aria-labelledby="debtor-loans" class="lg:col-span-2">
            <h2 id="debtor-loans" class="text-xl font-semibold">Loans</h2>
            <hr class="my-3 border-stone-200 dark:border-stone-800">

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Loans of {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Balance</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($debtor->loans as $loan)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <th scope="row" class="px-5 py-4 font-semibold">{{ $loan->id }}</th>
                                <td class="px-5 py-4">{{ Str::title($loan->type) }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->balance, 2) }}</td>
                                <td class="px-5 py-4">{{ Str::title($loan->status) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('loans.show', $loan) }}"
                                        aria-label="View loan {{ $loan->id }}"
                                        class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans for this debtor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
