<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
            </p>
        </div>

         <div class="row mb-3">
        <div class="col-md-4 ms-auto">
            <div class="d-flex align-items-center gap-2">
                <label for="type" class="form-label mb-0">
                    Filter Type:
                </label>

                <select class="form-select" id="type" name="type">
                    <option value="">All</option>
                    <option value="Personal">Personal</option>
                    <option value="Business">Business</option>
                    <option value="Emergency">Emergency</option>
                </select>
            </div>
        </div>
    </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loan directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th>ID</th>
                        <th>Debtor</th>
                        <th>Type</th>
                        <th>Terms</th>
                        <th>Principal</th>
                        <th>Balance</th>
                        <th>Occupation</th>
                        
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <th>{{ $loan->id }}</th>
                            <td>{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                            <td>{{ $loan->type }}</td>
                            <td>{{ $loan->terms }}</td>
                            <td>₱{{ number_format($loan->principal, 2) }}</td>
                            <td>₱{{ number_format($loan->balance, 2) }}</td>
                            <td>{{ $loan->debtor->occupation }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('loans.show', $loan) }}"
                                    aria-label="View {{ $loan->fname }} {{ $loan->lname }}"
                                    class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                    View
                                </a>
                    
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No debtors to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>